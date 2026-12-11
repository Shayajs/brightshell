<?php

namespace App\Http\Middleware;

use App\Support\BrightshellDomain;
use App\Support\PortalRegistry;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Redirige un hôte historique (courses.*) vers l’hôte canonique (cours.*), chemin conservé.
 */
class RedirectLegacyPortalHost
{
    public function handle(Request $request, Closure $next): Response
    {
        $host = strtolower($request->getHost());
        $target = PortalRegistry::legacyHostRedirects()[$host] ?? null;

        if (! is_string($target) || $target === '' || strtolower($target) === $host) {
            return $next($request);
        }

        $url = BrightshellDomain::urlScheme().'://'.$target.$request->getRequestUri();

        return redirect()->away($url, 301);
    }
}
