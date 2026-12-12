<?php

use App\Http\Controllers\PortalDoorController;
use App\Support\BrightshellDomain;
use App\Support\PortalDoors;
use App\Support\PortalRegistry;
use Illuminate\Support\Facades\Route;

foreach (PortalRegistry::webPortals() as $portal) {
    $host = PortalRegistry::host($portal['key']);
    if ($host === '') {
        continue;
    }

    if (PortalDoors::has($portal['key'])) {
        Route::domain($host)
            ->get('/', PortalDoorController::class)
            ->defaults('door', $portal['key'])
            ->name(PortalDoors::routeName($portal['key']));
    }

    $group = Route::domain($host);
    if ($portal['middleware'] !== []) {
        $group = $group->middleware($portal['middleware']);
    }
    $group->group(base_path($portal['routes']));
}

$registerVitrine = require base_path('routes/portals/vitrine.php');

$rootDomain = BrightshellDomain::effectiveRoot();
$vitrineSubs = config('brightshell.domains.vitrine_subdomains', []);

if (is_string($rootDomain) && $rootDomain !== '' && is_array($vitrineSubs) && $vitrineSubs !== []) {
    Route::domain('{sub}.'.$rootDomain)
        ->whereIn('sub', $vitrineSubs)
        ->group(function () use ($registerVitrine): void {
            $registerVitrine('.subdomain');
        });
}

// La vitrine n’existe que sur l’apex et les sous-domaines vitrine (www).
// Un portail (contact.*, cv.*, admin.*, …) ne doit pas resservir /homesite.
if (is_string($rootDomain) && $rootDomain !== '') {
    Route::domain($rootDomain)
        ->middleware(['block.web.on.api.host', 'block.web.on.shield.host'])
        ->group(function () use ($registerVitrine): void {
            $registerVitrine('');
        });
} else {
    Route::middleware(['block.web.on.api.host', 'block.web.on.shield.host'])->group(function () use ($registerVitrine): void {
        $registerVitrine('');
    });
}

if (is_string($rootDomain) && $rootDomain !== '') {
    $reservedSubs = PortalRegistry::reservedSubdomains();
    $escapedSubs = array_map(
        static fn (string $sub): string => preg_quote($sub, '/'),
        $reservedSubs
    );
    // Le motif est compilé dans l’hôte complet : pas de ^/$, sinon « contact » passe.
    $subPattern = '(?!(?:'.implode('|', $escapedSubs).')\.)[a-z0-9-]+';

    Route::domain('{sub}.'.$rootDomain)
        ->where(['sub' => $subPattern])
        ->group(function (): void {
            Route::fallback(function () {
                return redirect()->to(rtrim((string) config('app.url'), '/').'/');
            });
        });
}
