<?php

use App\Http\Middleware\EnsureUserCanAccessAdminPortal;

return [

    /*
    |--------------------------------------------------------------------------
    | Inscription publique (/register)
    |--------------------------------------------------------------------------
    |
    | false par défaut : utilise php artisan admin:init pour le premier admin.
    | Mettez BRIGHTSHELL_REGISTRATION_OPEN=true en dev si besoin.
    |
    */
    'registration_open' => filter_var(env('BRIGHTSHELL_REGISTRATION_OPEN', true), FILTER_VALIDATE_BOOLEAN),

    /*
    |--------------------------------------------------------------------------
    | Domaines (sous-domaines réservés vs vitrine)
    |--------------------------------------------------------------------------
    */
    'domains' => [
        /** Vide = déduit de l’hôte de APP_URL (sans www.), jamais .fr par défaut */
        'root' => env('BRIGHTSHELL_ROOT_DOMAIN'),
        /** Host complet du portail compte, ex. account.brightshell.fr — vide = account.{root} */
        'account_host' => env('BRIGHTSHELL_ACCOUNT_HOST'),
        /** Host portail admin — vide = admin.{root} */
        'admin_host' => env('BRIGHTSHELL_ADMIN_HOST'),
        /** Hosts portails dédiés — vide = {sub}.{root} */
        'collabs_host' => env('BRIGHTSHELL_COLLABS_HOST'),
        'users_host' => env('BRIGHTSHELL_USERS_HOST'),
        /** Portail élèves — vide = cours.{root}. L’hôte courses.{root} redirige vers celui-ci. */
        'courses_host' => env('BRIGHTSHELL_COURSES_HOST'),
        'settings_host' => env('BRIGHTSHELL_SETTINGS_HOST'),
        /** Documentation interne — vide = docs.{root} */
        'docs_host' => env('BRIGHTSHELL_DOCS_HOST'),
        /** Hub portail connecté — vide = home.{root} */
        'home_host' => env('BRIGHTSHELL_HOME_HOST'),
        /** Portail projets clients — vide = project.{root} */
        'project_host' => env('BRIGHTSHELL_PROJECT_HOST'),
        /** Portail prospection B2B (admins uniquement) — vide = prospects.{root} */
        'prospects_host' => env('BRIGHTSHELL_PROSPECTS_HOST'),
        /** Portail visioconférence — vide = visio.{root} */
        'visio_host' => env('BRIGHTSHELL_VISIO_HOST'),
        /** Agenda / prise de rendez-vous public — vide = agenda.{root} */
        'agenda_host' => env('BRIGHTSHELL_AGENDA_HOST'),
        /** Formulaire de contact — vide = contact.{root} */
        'contact_host' => env('BRIGHTSHELL_CONTACT_HOST'),
        /** CV public — vide = cv.{root} */
        'cv_host' => env('BRIGHTSHELL_CV_HOST'),
        /** API publique lecture seule — vide = api.{root} */
        'api_host' => env('BRIGHTSHELL_API_HOST'),
        /** BrightShield (OAuth2 / OIDC) — vide = shield.{root} */
        'shield_host' => env('BRIGHTSHELL_SHIELD_HOST'),
        /** Webmail / interface mail — vide = mail.{root} */
        'mail_web_host' => env('BRIGHTSHELL_MAIL_WEB_HOST'),
        /** Sous-domaines qui servent la même vitrine que le site principal (ex. www) */
        'vitrine_subdomains' => array_values(array_filter(array_map('trim', explode(',', env('BRIGHTSHELL_VITRINE_SUBDOMAINS', 'www'))))),
    ],

    /*
    |--------------------------------------------------------------------------
    | Registre des portails (hôte, routes, middlewares)
    |--------------------------------------------------------------------------
    |
    | domain_key : clé de domains.* (surcharge d’hôte). Vide = {subdomain}.{root}.
    | url_key : clé de portals.* (URL absolue optionnelle).
    | mount : web (routes/web.php), bootstrap (api / shield), external (pas de routes ici).
    |
    */
    'registry' => [
        'account' => [
            'subdomain' => 'account',
            'domain_key' => 'account_host',
            'routes' => 'routes/portals/account.php',
            'middleware' => [],
            'mount' => 'web',
        ],
        'home' => [
            'subdomain' => 'home',
            'domain_key' => 'home_host',
            'url_key' => 'home_url',
            'routes' => 'routes/portals/home.php',
            'middleware' => ['auth', 'verified'],
            'mount' => 'web',
            'url_without_root' => 'empty',
        ],
        'admin' => [
            'subdomain' => 'admin',
            'domain_key' => 'admin_host',
            'url_key' => 'admin_url',
            'routes' => 'routes/portals/admin.php',
            'middleware' => ['auth', 'verified', EnsureUserCanAccessAdminPortal::class],
            'mount' => 'web',
        ],
        'agenda' => [
            'subdomain' => 'agenda',
            'domain_key' => 'agenda_host',
            'routes' => 'routes/portals/agenda.php',
            'middleware' => [],
            'mount' => 'web',
        ],
        'contact' => [
            'subdomain' => 'contact',
            'domain_key' => 'contact_host',
            'routes' => 'routes/portals/contact.php',
            'middleware' => [],
            'mount' => 'web',
        ],
        'cv' => [
            'subdomain' => 'cv',
            'domain_key' => 'cv_host',
            'routes' => 'routes/portals/cv.php',
            'middleware' => [],
            'mount' => 'web',
        ],
        'prospects' => [
            'subdomain' => 'prospects',
            'domain_key' => 'prospects_host',
            'url_key' => 'prospects_url',
            'routes' => 'routes/portals/prospects.php',
            'middleware' => ['auth', 'verified', EnsureUserCanAccessAdminPortal::class],
            'mount' => 'web',
            'url_without_root' => 'empty',
        ],
        'collabs' => [
            'subdomain' => 'collabs',
            'domain_key' => 'collabs_host',
            'url_key' => 'collabs_url',
            'routes' => 'routes/portals/collabs.php',
            'middleware' => ['auth', 'verified', 'roles.any:collaborator'],
            'mount' => 'web',
        ],
        'users' => [
            'subdomain' => 'users',
            'domain_key' => 'users_host',
            'url_key' => 'users_url',
            'routes' => 'routes/portals/users.php',
            'middleware' => ['auth', 'verified', 'roles.any:client'],
            'mount' => 'web',
        ],
        'cours' => [
            'subdomain' => 'cours',
            'domain_key' => 'courses_host',
            'url_key' => 'courses_url',
            'routes' => 'routes/portals/cours.php',
            'middleware' => ['auth', 'verified', 'roles.any:student'],
            'legacy' => ['courses'],
            'layout_key' => 'courses',
            'mount' => 'web',
        ],
        'settings' => [
            'subdomain' => 'settings',
            'domain_key' => 'settings_host',
            'url_key' => 'settings_url',
            'routes' => 'routes/portals/settings.php',
            'middleware' => ['auth', 'verified'],
            'mount' => 'web',
        ],
        'project' => [
            'subdomain' => 'project',
            'domain_key' => 'project_host',
            'url_key' => 'project_url',
            'routes' => 'routes/portals/project.php',
            'middleware' => ['auth', 'verified', 'portal.project'],
            'mount' => 'web',
            'url_without_root' => 'empty',
        ],
        'visio' => [
            'subdomain' => 'visio',
            'domain_key' => 'visio_host',
            'url_key' => 'visio_url',
            'routes' => 'routes/portals/visio.php',
            'middleware' => [],
            'mount' => 'web',
            'url_without_root' => 'empty',
        ],
        'docs' => [
            'subdomain' => 'docs',
            'domain_key' => 'docs_host',
            'url_key' => 'docs_url',
            'routes' => 'routes/portals/docs.php',
            'middleware' => ['auth', 'verified'],
            'mount' => 'web',
        ],
        'api' => [
            'subdomain' => 'api',
            'domain_key' => 'api_host',
            'mount' => 'bootstrap',
        ],
        'shield' => [
            'subdomain' => 'shield',
            'domain_key' => 'shield_host',
            'mount' => 'bootstrap',
        ],
        'mail' => [
            'subdomain' => 'mail',
            'domain_key' => 'mail_web_host',
            'mount' => 'external',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | URLs des portails (optionnel : sinon schéma APP_URL + sous-domaine)
    |--------------------------------------------------------------------------
    */
    'portals' => [
        'admin_url' => rtrim((string) env('BRIGHTSHELL_PORTAL_ADMIN_URL', ''), '/'),
        'collabs_url' => rtrim((string) env('BRIGHTSHELL_PORTAL_COLLABS_URL', ''), '/'),
        'users_url' => rtrim((string) env('BRIGHTSHELL_PORTAL_USERS_URL', ''), '/'),
        'courses_url' => rtrim((string) env('BRIGHTSHELL_PORTAL_COURSES_URL', ''), '/'),
        'settings_url' => rtrim((string) env('BRIGHTSHELL_PORTAL_SETTINGS_URL', ''), '/'),
        'docs_url' => rtrim((string) env('BRIGHTSHELL_PORTAL_DOCS_URL', ''), '/'),
        'home_url' => rtrim((string) env('BRIGHTSHELL_PORTAL_HOME_URL', ''), '/'),
        'project_url' => rtrim((string) env('BRIGHTSHELL_PORTAL_PROJECT_URL', ''), '/'),
        'prospects_url' => rtrim((string) env('BRIGHTSHELL_PORTAL_PROSPECTS_URL', ''), '/'),
        'visio_url' => rtrim((string) env('BRIGHTSHELL_PORTAL_VISIO_URL', ''), '/'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Portail compte (connexion / inscription)
    |--------------------------------------------------------------------------
    |
    | Si base_url est vide, les URLs utilisent le host account_host (ou account.{root}).
    | Sinon, base_url + login_path (ex. https://account.brightshell.fr/login).
    |
    */
    'account' => [
        'base_url' => rtrim((string) env('BRIGHTSHELL_ACCOUNT_URL', ''), '/'),
        'login_path' => env('BRIGHTSHELL_ACCOUNT_LOGIN_PATH', '/login'),
        'post_login_path' => env('BRIGHTSHELL_POST_LOGIN_PATH', '/'),
        /** URL absolue après connexion (prioritaire sur post_login_path + base_url) */
        'post_login_url' => env('BRIGHTSHELL_POST_LOGIN_URL'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Support (tickets, contact depuis la page de vérification e-mail)
    |--------------------------------------------------------------------------
    */
    'support_email' => env('BRIGHTSHELL_SUPPORT_EMAIL'),

    /*
    |--------------------------------------------------------------------------
    | Page contact publique (contact.{root})
    |--------------------------------------------------------------------------
    |
    | Adresse e-mail recevant les messages des 4 types de contact.
    | Si vide, fallback sur MAIL_FROM_ADDRESS.
    |
    */
    'contact_recipient' => env('BRIGHTSHELL_CONTACT_RECIPIENT', env('MAIL_FROM_ADDRESS')),

    /*
    | Copies des notifications (contact + demandes de RDV), séparées par des virgules.
    | Ex. adresse perso : BRIGHTSHELL_NOTIFY_COPY=moi@gmail.com
    */
    'notify_copy' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('BRIGHTSHELL_NOTIFY_COPY', ''))
    ))),

    /*
    |--------------------------------------------------------------------------
    | Vitrine : favicon et logo principal (OG, JSON-LD, page d’accueil)
    |--------------------------------------------------------------------------
    |
    | Chemins relatifs à public/ (ex. img/mon-favicon.png).
    | Par défaut : les fichiers déjà présents dans public/img — rien à copier au déploiement.
    |
    */
    'brand' => [
        'favicon' => env('BRIGHTSHELL_BRAND_FAVICON', 'img/etoile_sans_fond_contours_fin.png'),
        'site_logo' => env('BRIGHTSHELL_BRAND_SITE_LOGO', 'img/logo_sans_fond_contours_epais.webp'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Templates e-mail (layout par défaut, fusionné avec base.layout.json)
    |--------------------------------------------------------------------------
    |
    | Couleurs alignées sur resources/css/app.css (:root vitrine).
    | logoUrl est injecté automatiquement depuis brand.site_logo (BrightshellBrand).
    |
    */
    'mail_layout' => [
        'brand' => [
            'name' => env('APP_NAME', 'BrightShell'),
            'tagline' => 'Développement web full stack',
        ],
        'theme' => [
            'primaryColor' => '#4a6fa5',
            'backgroundColor' => '#050810',
            'cardColor' => '#0a0e1a',
            'textColor' => '#e8f0f8',
            'mutedTextColor' => '#a8b8d8',
            'buttonTextColor' => '#ffffff',
            'dividerColor' => '#2a3550',
        ],
        'footer' => [
            'signature' => 'L’équipe BrightShell',
            'legal' => 'Ce message est envoyé automatiquement.',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Visioconférence (LiveKit)
    |--------------------------------------------------------------------------
    */
    'livekit' => [
        /** Si true : les routes visio sont activées. Requiert LIVEKIT_WS_URL, LIVEKIT_API_KEY, LIVEKIT_API_SECRET. */
        'enabled' => filter_var(env('LIVEKIT_ENABLED', false), FILTER_VALIDATE_BOOLEAN),
        'ws_url' => env('LIVEKIT_WS_URL', ''),
        'api_key' => env('LIVEKIT_API_KEY', ''),
        'api_secret' => env('LIVEKIT_API_SECRET', ''),
    ],

];
