<?php

namespace App\Support;

/**
 * Hôtes, URLs et sous-domaines réservés, lus depuis config('brightshell.registry').
 */
final class PortalRegistry
{
    /**
     * @return array<string, array<string, mixed>>
     */
    public static function definitions(): array
    {
        $registry = config('brightshell.registry', []);

        return is_array($registry) ? $registry : [];
    }

    /**
     * @return array<string, mixed>
     */
    public static function definition(string $key): array
    {
        $def = self::definitions()[$key] ?? null;
        if (! is_array($def)) {
            throw new \InvalidArgumentException('Portail inconnu : '.$key);
        }

        return $def;
    }

    /**
     * Portails montés par routes/web.php, dans l’ordre du registre.
     *
     * @return list<array{key: string, routes: string, middleware: list<string>}>
     */
    public static function webPortals(): array
    {
        $portals = [];
        foreach (self::definitions() as $key => $def) {
            if (! is_array($def) || ($def['mount'] ?? '') !== 'web') {
                continue;
            }
            $routes = $def['routes'] ?? null;
            if (! is_string($routes) || $routes === '') {
                continue;
            }
            $middleware = $def['middleware'] ?? [];
            $portals[] = [
                'key' => (string) $key,
                'routes' => $routes,
                'middleware' => is_array($middleware) ? array_values($middleware) : [],
            ];
        }

        return $portals;
    }

    public static function host(string $key): string
    {
        $def = self::definition($key);
        $domainKey = $def['domain_key'] ?? null;
        $configured = is_string($domainKey)
            ? trim((string) config('brightshell.domains.'.$domainKey, ''))
            : '';

        if ($configured !== '') {
            if (str_contains($configured, '://')) {
                $parsed = parse_url($configured, PHP_URL_HOST);

                return is_string($parsed) ? $parsed : '';
            }

            return $configured;
        }

        $root = BrightshellDomain::effectiveRoot();
        $subdomain = trim((string) ($def['subdomain'] ?? ''));
        if ($root === '' || $subdomain === '') {
            return '';
        }

        return $subdomain.'.'.$root;
    }

    /**
     * URL de base du portail (slash final). Chaîne vide si le portail est optionnel et qu’il n’y a pas de domaine racine.
     */
    public static function url(string $key): string
    {
        $def = self::definition($key);
        if (($def['url_without_root'] ?? 'app') === 'empty' && BrightshellDomain::effectiveRoot() === '') {
            return '';
        }

        $urlKey = $def['url_key'] ?? null;
        if (is_string($urlKey) && $urlKey !== '') {
            $explicit = rtrim((string) config('brightshell.portals.'.$urlKey, ''), '/');
            if ($explicit !== '') {
                return $explicit.'/';
            }
        }

        $host = self::host($key);
        if ($host === '') {
            return rtrim((string) config('app.url'), '/').'/';
        }

        return BrightshellDomain::urlScheme().'://'.$host.'/';
    }

    /**
     * @return array<string, string> hôte legacy => hôte canonique
     */
    public static function legacyHostRedirects(): array
    {
        $root = BrightshellDomain::effectiveRoot();
        if ($root === '') {
            return [];
        }

        $out = [];
        foreach (self::definitions() as $key => $def) {
            if (! is_array($def)) {
                continue;
            }
            $canonical = self::host((string) $key);
            if ($canonical === '') {
                continue;
            }
            foreach ($def['legacy'] ?? [] as $sub) {
                if (! is_string($sub) || $sub === '') {
                    continue;
                }
                $legacyHost = strtolower($sub.'.'.$root);
                if ($legacyHost !== strtolower($canonical)) {
                    $out[$legacyHost] = $canonical;
                }
            }
        }

        return $out;
    }

    /**
     * Sous-domaines qui ne doivent pas retomber sur la vitrine (portails, legacy, www).
     *
     * @return list<string>
     */
    public static function reservedSubdomains(): array
    {
        $subs = [];
        foreach (self::definitions() as $def) {
            if (! is_array($def)) {
                continue;
            }
            $sub = trim((string) ($def['subdomain'] ?? ''));
            if ($sub !== '') {
                $subs[] = $sub;
            }
            foreach ($def['legacy'] ?? [] as $legacy) {
                if (is_string($legacy) && $legacy !== '') {
                    $subs[] = $legacy;
                }
            }
        }

        $vitrine = config('brightshell.domains.vitrine_subdomains', []);
        if (is_array($vitrine)) {
            foreach ($vitrine as $sub) {
                if (is_string($sub) && $sub !== '') {
                    $subs[] = $sub;
                }
            }
        }

        return array_values(array_unique($subs));
    }

    public static function layoutKeyFromHost(string $host): string
    {
        $host = strtolower($host);
        $labels = explode('.', $host);
        $isPortalHost = count($labels) >= 3
            || (count($labels) === 2 && str_ends_with($host, '.localhost'));

        if (! $isPortalHost) {
            return 'admin';
        }

        return self::layoutKeyForSubdomain($labels[0] ?? '') ?? 'admin';
    }

    public static function layoutKeyForSubdomain(string $subdomain): ?string
    {
        foreach (self::definitions() as $def) {
            if (! is_array($def)) {
                continue;
            }
            $canonical = (string) ($def['subdomain'] ?? '');
            $layout = (string) ($def['layout_key'] ?? $canonical);
            if ($canonical === $subdomain) {
                return $layout !== '' ? $layout : null;
            }
            foreach ($def['legacy'] ?? [] as $legacy) {
                if ($legacy === $subdomain) {
                    return $layout !== '' ? $layout : null;
                }
            }
        }

        return null;
    }
}
