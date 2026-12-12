@php
    $stories = [
        'allotata' => [
            'kicker' => 'Micro-entreprise',
            'situation' => 'Agenda, clientèle et finances éparpillés. Il fallait un seul outil, ouvert tous les jours.',
            'runs' => 'Une plateforme de gestion qui tient l’activité, pas une page de présentation.',
        ],
        'mymgd' => [
            'kicker' => 'Organisation multi-sites',
            'situation' => 'Des membres sur plusieurs lieux, des directs, de l’audio, des documents. Un site ne suffisait plus.',
            'runs' => 'Un portail unique, une TV en direct et des applications installées sur Windows, Linux et Android.',
        ],
        'lekairos' => [
            'kicker' => 'Académie & communauté',
            'situation' => 'Former, rassembler, encaisser, diffuser : chaque besoin réclamait son outil.',
            'runs' => 'Une vingtaine de services — académie, forum, TV, boutique, visio — derrière une seule connexion.',
        ],
        'caesura' => [
            'kicker' => 'Photographe & vidéaste',
            'situation' => 'Montrer le travail, mais aussi suivre les clients, les devis et les livrables.',
            'runs' => 'Un portfolio public et un espace client où chaque projet avance jusqu’à la livraison.',
        ],
        'harkenvox' => [
            'kicker' => 'En construction',
            'situation' => 'Travailler sur la route sans jamais regarder un écran.',
            'runs' => 'Une application PC et mobile pilotée à la voix : documents, mails, idées.',
        ],
        'takeoff' => [
            'kicker' => 'Aéroclub',
            'situation' => 'Une flotte, des rendez-vous, des cours, des ressources. Trop de pièces pour un tableur.',
            'runs' => 'Le système qui fait tourner le club : avions, plannings, disponibilités, formations, messagerie.',
        ],
        'lotixam' => [
            'kicker' => 'Immobilier',
            'situation' => 'La relation avec les clients ne tenait pas dans une vitrine.',
            'runs' => 'Une plateforme de gestion de biens, utilisée des deux côtés.',
        ],
        'clipped' => [
            'kicker' => 'Atelier',
            'situation' => 'Montrer qu’une interface peut avoir de la matière, sans rester un dessin.',
            'runs' => 'Une démo vivante : profondeur, mouvement, performance.',
        ],
    ];

    $systems = collect($websites ?? [])->map(function ($project) use ($stories) {
        $id = $project['id'] ?? '';
        $story = $stories[$id] ?? null;

        return [
            'title' => $project['title'] ?? '',
            'url' => $project['url'] ?? null,
            'kicker' => $story['kicker'] ?? 'Système livré',
            'situation' => $story['situation'] ?? ($project['description'] ?? ''),
            'runs' => $story['runs'] ?? ($project['description'] ?? ''),
            'tags' => $project['tags'] ?? [],
            'image' => ! empty($project['image']) ? asset(ltrim($project['image'], '/')) : null,
        ];
    });

    foreach ($personal ?? [] as $project) {
        $id = $project['id'] ?? '';
        $story = $stories[$id] ?? null;
        $demo = ! empty($project['demo_url']) ? asset(ltrim($project['demo_url'], '/')) : null;
        $systems->push([
            'title' => $project['title'] ?? '',
            'url' => $demo,
            'kicker' => $story['kicker'] ?? 'Atelier',
            'situation' => $story['situation'] ?? ($project['description'] ?? ''),
            'runs' => $story['runs'] ?? ($project['description'] ?? ''),
            'tags' => $project['tags'] ?? [],
            'image' => ! empty($project['image']) ? asset(ltrim($project['image'], '/')) : null,
        ]);
    }
@endphp

<article class="homesite" id="homesite-root" data-homesite-root>
    @php
        $heroShots = $systems->filter(fn ($s) => ! empty($s['image']))->take(3)->values();
    @endphp
    <header @class(['homesite-hero', 'homesite-hero--visual' => $heroShots->isNotEmpty()]) id="top">
        <div class="homesite-hero__copy">
            <p class="homesite-hero__mark">BrightShell</p>
            <h1 class="homesite-hero__title">
                <span class="homesite-hero__title-long">L’application que votre activité ouvre vraiment.</span>
                <span class="homesite-hero__title-short">L’app qui tourne. Pas une maquette.</span>
            </h1>
            <p class="homesite-hero__lead">
                Pour le dirigeant qui a besoin d’un outil utilisé chaque&nbsp;jour.
            </p>
            <p class="homesite-hero__stance">Projets sur mesure. Pas des forfaits vitrine.</p>
            <p class="homesite-hero__sign">Lucas Espinar — fondateur</p>
            <a href="{{ route('contact') }}" class="homesite-cta homesite-cta--hero">Contact @include('pages.partials.homesite-icon', ['name' => 'arrow'])</a>
        </div>

        @if ($heroShots->isNotEmpty())
            <a href="#realisations" class="homesite-hero__visual" aria-label="Voir les réalisations">
                @foreach ($heroShots as $shot)
                    <figure class="homesite-hero__shot homesite-hero__shot--{{ $loop->iteration }}">
                        <img src="{{ $shot['image'] }}" alt="Capture de {{ $shot['title'] }}" decoding="async" @if (! $loop->first) loading="lazy" @endif>
                        <figcaption>{{ $shot['title'] }}</figcaption>
                    </figure>
                @endforeach
            </a>
        @endif
    </header>

    <section class="homesite-block homesite-refuse" aria-labelledby="homesite-refuse-title">
        <h2 id="homesite-refuse-title" class="homesite-block__label">Pas pour les maquettes</h2>
        <ul class="homesite-lines">
            <li>@include('pages.partials.homesite-icon', ['name' => 'x', 'class' => 'homesite-lines__icon']) On ne s’arrête pas au dessin.</li>
            <li>@include('pages.partials.homesite-icon', ['name' => 'x', 'class' => 'homesite-lines__icon']) Vous repartez avec un outil que vos équipes ouvrent.</li>
            <li>@include('pages.partials.homesite-icon', ['name' => 'x', 'class' => 'homesite-lines__icon']) Si vous cherchez seulement un fichier à regarder, ce n’est pas ici.</li>
        </ul>
    </section>

    <section class="homesite-block homesite-apps-stage" id="apps" aria-labelledby="homesite-apps-title">
        <div class="homesite-apps-stage__fx" aria-hidden="true">
            <span class="homesite-apps-stage__glow homesite-apps-stage__glow--a"></span>
            <span class="homesite-apps-stage__glow homesite-apps-stage__glow--b"></span>
            <span class="homesite-apps-stage__dots"></span>
        </div>
        <p class="homesite-block__index">@include('pages.partials.homesite-icon', ['name' => 'phone', 'class' => 'homesite-block__icon']) 01</p>
        <h2 id="homesite-apps-title" class="homesite-display">Apps mobiles</h2>
        <p class="homesite-block__text">
            L’application dans la poche de ceux qui font tourner l’entreprise.
            Même exigence qu’un logiciel de bureau : elle sert, elle tient, elle reste à vous.
        </p>
        <p class="homesite-stack">iOS · Android · le métier dedans</p>

        <div class="homesite-apps">
            <article class="homesite-app">
                <figure class="homesite-phone">
                    <img src="{{ asset('img/realisations/app-bethel.webp') }}" alt="Béthel : liste des conversations privées (noms floutés)" width="472" height="976" loading="lazy" decoding="async">
                </figure>
                <div class="homesite-app__body">
                    <p class="homesite-system__kicker">Messagerie · MyMGD</p>
                    <h3 class="homesite-system__title">Béthel</h3>
                    <p class="homesite-system__situation">Une communauté sur plusieurs lieux avait besoin de se parler sans passer par des messageries grand public.</p>
                    <p class="homesite-system__runs">Tribus, salons, messages privés, appels vocaux, notifications push. Publiée sur le Play Store, aussi sur Windows et Linux.</p>
                    <p class="homesite-stack">Android · Bureau · Temps réel · Appels</p>
                </div>
            </article>

            <article class="homesite-app">
                <figure class="homesite-phone">
                    <img src="{{ asset('img/realisations/app-brightnet.webp') }}" alt="BrightNet : écran d’accueil de l’application Android" width="472" height="976" loading="lazy" decoding="async">
                </figure>
                <div class="homesite-app__body">
                    <p class="homesite-system__kicker">Infrastructure</p>
                    <h3 class="homesite-system__title">BrightNet</h3>
                    <p class="homesite-system__situation">Voir tout son réseau — machines, systèmes, Docker — sans cloud ni compte externe.</p>
                    <p class="homesite-system__runs">Un jumeau numérique du réseau local : application Android, clients Windows et Linux, serveur auto-hébergé.</p>
                    <p class="homesite-stack">Android · Windows · Linux · Auto-hébergé</p>
                </div>
            </article>
        </div>
    </section>

    <section class="homesite-split" aria-label="Sites et serveurs">
        <article class="homesite-split__col homesite-reveal homesite-reveal--sites" id="sites" tabindex="0">
            @php
                $siteShots = $systems->pluck('image')->filter()->values();
            @endphp
            @if ($siteShots->isNotEmpty())
                <div class="homesite-reveal__fx" aria-hidden="true">
                    <div class="homesite-sitewall">
                        @foreach ([0, 1, 2] as $column)
                            @php
                                $offset = $column % $siteShots->count();
                                $columnShots = $siteShots->slice($offset)->concat($siteShots->take($offset));
                            @endphp
                            <div class="homesite-sitewall__col">
                                @foreach ([...$columnShots, ...$columnShots] as $src)
                                    <img src="{{ $src }}" alt="" loading="lazy" decoding="async">
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
            <p class="homesite-block__index">@include('pages.partials.homesite-icon', ['name' => 'globe', 'class' => 'homesite-block__icon']) 02</p>
            <h2 class="homesite-display homesite-display--quiet">Sites</h2>
            <p class="homesite-block__text">
                Quand le produit se vit dans le navigateur. Pas une plaquette : l’endroit où le travail se fait.
            </p>
        </article>
        <article class="homesite-split__col homesite-reveal homesite-reveal--servers" id="serveurs" tabindex="0">
            @php
                $serverLog = [
                    ['ok', 'deploy', 'release 2.12.4 en ligne · 0 s d’interruption'],
                    ['info', 'GET', '/api/v1/planning 200 · 18 ms'],
                    ['ok', 'backup', 'base chiffrée → stockage distant ✓'],
                    ['info', 'POST', '/reservations 201 · 41 ms'],
                    ['warn', 'auth', '5 essais refusés · IP bloquée 15 min'],
                    ['ok', 'tls', 'certificats renouvelés · 89 jours'],
                    ['info', 'queue', '128 mails envoyés · 0 en échec'],
                    ['ok', 'health', 'cpu 7 % · ram 41 % · disque 38 %'],
                    ['info', 'ws', '214 connexions temps réel'],
                    ['ok', 'cron', 'factures du mois générées'],
                ];
            @endphp
            <div class="homesite-reveal__fx" aria-hidden="true">
                <div class="homesite-rack">
                    @for ($led = 0; $led < 18; $led++)
                        <i style="--d: {{ ($led * 37) % 23 / 10 }}s"></i>
                    @endfor
                </div>
                <div class="homesite-terminal">
                    <div class="homesite-terminal__scroll">
                        @foreach ([...$serverLog, ...$serverLog] as [$level, $tag, $line])
                            <p><span class="homesite-terminal__lvl homesite-terminal__lvl--{{ $level }}">{{ $tag }}</span> {{ $line }}</p>
                        @endforeach
                    </div>
                </div>
                <span class="homesite-terminal__scan"></span>
            </div>
            <p class="homesite-block__index">@include('pages.partials.homesite-icon', ['name' => 'server', 'class' => 'homesite-block__icon']) 03</p>
            <h2 class="homesite-display homesite-display--quiet">Serveurs</h2>
            <p class="homesite-block__text">
                Derrière l’écran, la machine qui garde les données, les accès, la mise en ligne.
            </p>
        </article>
    </section>

    <section class="homesite-block homesite-partner" id="images" aria-labelledby="homesite-partner-title">
        <h2 class="homesite-block__label">En option</h2>
        <div class="homesite-partner__card">
            <div class="homesite-partner__fx" aria-hidden="true">
                <span class="homesite-partner__glow homesite-partner__glow--a"></span>
                <span class="homesite-partner__glow homesite-partner__glow--b"></span>
                <span class="homesite-partner__grain"></span>
                <span class="homesite-partner__corner homesite-partner__corner--tl"></span>
                <span class="homesite-partner__corner homesite-partner__corner--tr"></span>
                <span class="homesite-partner__corner homesite-partner__corner--bl"></span>
                <span class="homesite-partner__corner homesite-partner__corner--br"></span>
                <span class="homesite-partner__rec"><i></i>REC</span>
                <span class="homesite-partner__exif">f/1.8 · 1/250 · ISO 200</span>
            </div>
            <p id="homesite-partner-title" class="homesite-partner__title">Des images à la hauteur du projet.</p>
            <p class="homesite-block__text">
                Pour la communication, la publicité ou le lancement, un outil sérieux mérite de vraies photos et de vraies vidéos.
                Je travaille avec une partenaire de confiance, professionnelle de l’image.
            </p>
            <ul class="homesite-partner__list">
                <li>
                    @include('pages.partials.homesite-icon', ['name' => 'camera', 'class' => 'homesite-partner__icon'])
                    <span>Photos de votre activité, de vos équipes, de vos lieux.</span>
                </li>
                <li>
                    @include('pages.partials.homesite-icon', ['name' => 'video', 'class' => 'homesite-partner__icon'])
                    <span>Vidéos pour présenter l’outil et lancer la communication.</span>
                </li>
                <li>
                    @include('pages.partials.homesite-icon', ['name' => 'tag', 'class' => 'homesite-partner__icon'])
                    <span>Un tarif préférentiel, parce que vous passez par BrightShell.</span>
                </li>
            </ul>
            <a href="{{ route('contact') }}" class="homesite-system__link">En parler @include('pages.partials.homesite-icon', ['name' => 'arrow'])</a>
        </div>
    </section>

    <section class="homesite-block" id="methode" aria-labelledby="homesite-methode-title">
        <h2 id="homesite-methode-title" class="homesite-block__label">Comment ça se passe</h2>
        <ol class="homesite-steps">
            <li>
                <span>@include('pages.partials.homesite-icon', ['name' => 'map', 'class' => 'homesite-steps__icon'])01</span>
                <div>
                    <h3>Cadrage</h3>
                    <p>On pose ce que l’outil doit faire pour votre activité. Le calendrier se fixe là, pas dans une promesse vague.</p>
                </div>
            </li>
            <li>
                <span>@include('pages.partials.homesite-icon', ['name' => 'code', 'class' => 'homesite-steps__icon'])02</span>
                <div>
                    <h3>Construction</h3>
                    <p>L’application, le site ou le serveur prend forme. Vous voyez un produit, pas une série de planches.</p>
                </div>
            </li>
            <li>
                <span>@include('pages.partials.homesite-icon', ['name' => 'rocket', 'class' => 'homesite-steps__icon'])03</span>
                <div>
                    <h3>Mise en ligne</h3>
                    <p>Ça tourne chez vous. Les gens s’en servent.</p>
                </div>
            </li>
            <li>
                <span>@include('pages.partials.homesite-icon', ['name' => 'user', 'class' => 'homesite-steps__icon'])04</span>
                <div>
                    <h3>Un seul interlocuteur</h3>
                    <p>Lucas reste là. Pas une équipe qui change de visage au milieu du projet.</p>
                </div>
            </li>
        </ol>
    </section>

    <section class="homesite-block" id="realisations" aria-labelledby="homesite-realisations-title">
        <h2 id="homesite-realisations-title" class="homesite-block__label">Systèmes déjà en marche</h2>
        <div class="homesite-systems">
            @forelse ($systems as $system)
                <article @class(['homesite-system', 'homesite-system--media' => ! empty($system['image'])])>
                    @if (! empty($system['image']))
                        <figure class="homesite-system__media">
                            <img
                                src="{{ $system['image'] }}"
                                alt="Capture de {{ $system['title'] }}"
                                loading="lazy"
                                decoding="async"
                            >
                        </figure>
                    @endif
                    <div class="homesite-system__body">
                        <p class="homesite-system__kicker">{{ $system['kicker'] }}</p>
                        <h3 class="homesite-system__title">{{ $system['title'] }}</h3>
                        <p class="homesite-system__situation">{{ $system['situation'] }}</p>
                        <p class="homesite-system__runs">{{ $system['runs'] }}</p>
                        @if (! empty($system['tags']))
                            <p class="homesite-stack">{{ implode(' · ', $system['tags']) }}</p>
                        @endif
                        @if (! empty($system['url']))
                            <a class="homesite-system__link" href="{{ $system['url'] }}" target="_blank" rel="noopener noreferrer">Voir le système @include('pages.partials.homesite-icon', ['name' => 'external'])</a>
                        @endif
                    </div>
                </article>
            @empty
                <p class="homesite-block__text">Les systèmes livrés seront affichés ici.</p>
            @endforelse
        </div>
    </section>

    <section class="homesite-close" id="contact-cta" aria-labelledby="homesite-close-title">
        <h2 id="homesite-close-title" class="homesite-display">On en parle.</h2>
        <p class="homesite-block__text">Décrivez l’outil dont votre activité a besoin. Lucas vous répond.</p>
        <a href="{{ route('contact') }}" class="homesite-cta">Contact @include('pages.partials.homesite-icon', ['name' => 'arrow'])</a>
    </section>
</article>

<a href="{{ route('contact') }}" class="homesite-dock">Contact</a>
