@php
    $stories = [
        'allotata' => [
            'kicker' => 'Micro-entreprise',
            'situation' => 'Agenda, clientèle et finances éparpillés. Il fallait un seul outil, ouvert tous les jours.',
            'runs' => 'Une plateforme de gestion qui tient l’activité, pas une page de présentation.',
        ],
        'takeoff' => [
            'kicker' => 'Aéroclub',
            'situation' => 'Une flotte, des rendez-vous, des cours, des ressources. Trop de pièces pour un tableur.',
            'runs' => 'Le système qui fait tourner le club : avions, planning, cours.',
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
    <header class="homesite-hero" id="top">
        <p class="homesite-hero__mark">BrightShell</p>
        <h1 class="homesite-hero__title">
            <span class="homesite-hero__title-long">L’application que votre activité ouvre vraiment.</span>
            <span class="homesite-hero__title-short">L’app qui tourne. Pas une maquette.</span>
        </h1>
        <p class="homesite-hero__lead">
            Pour le dirigeant qui a besoin d’un outil utilisé chaque jour.
        </p>
        <p class="homesite-hero__stance">Projets sur mesure. Pas des forfaits vitrine.</p>
        <a href="{{ route('contact') }}" class="homesite-cta homesite-cta--hero">Contact @include('pages.partials.homesite-icon', ['name' => 'arrow'])</a>
        <p class="homesite-hero__sign">Lucas Espinar — fondateur</p>
    </header>

    <section class="homesite-block homesite-refuse" aria-labelledby="homesite-refuse-title">
        <h2 id="homesite-refuse-title" class="homesite-block__label">Pas pour les maquettes</h2>
        <ul class="homesite-lines">
            <li>@include('pages.partials.homesite-icon', ['name' => 'x', 'class' => 'homesite-lines__icon']) On ne s’arrête pas au dessin.</li>
            <li>@include('pages.partials.homesite-icon', ['name' => 'x', 'class' => 'homesite-lines__icon']) Vous repartez avec un outil que vos équipes ouvrent.</li>
            <li>@include('pages.partials.homesite-icon', ['name' => 'x', 'class' => 'homesite-lines__icon']) Si vous cherchez seulement un fichier à regarder, ce n’est pas ici.</li>
        </ul>
    </section>

    <section class="homesite-block" id="apps" aria-labelledby="homesite-apps-title">
        <p class="homesite-block__index">@include('pages.partials.homesite-icon', ['name' => 'phone', 'class' => 'homesite-block__icon']) 01</p>
        <h2 id="homesite-apps-title" class="homesite-display">Apps mobiles</h2>
        <p class="homesite-block__text">
            L’application dans la poche de ceux qui font tourner l’entreprise.
            Même exigence qu’un logiciel de bureau : elle sert, elle tient, elle reste à vous.
        </p>
        <p class="homesite-stack">iOS · Android · le métier dedans</p>
    </section>

    <section class="homesite-split" aria-label="Sites et serveurs">
        <article class="homesite-split__col" id="sites">
            <p class="homesite-block__index">@include('pages.partials.homesite-icon', ['name' => 'globe', 'class' => 'homesite-block__icon']) 02</p>
            <h2 class="homesite-display homesite-display--quiet">Sites</h2>
            <p class="homesite-block__text">
                Quand le produit se vit dans le navigateur. Pas une plaquette : l’endroit où le travail se fait.
            </p>
        </article>
        <article class="homesite-split__col" id="serveurs">
            <p class="homesite-block__index">@include('pages.partials.homesite-icon', ['name' => 'server', 'class' => 'homesite-block__icon']) 03</p>
            <h2 class="homesite-display homesite-display--quiet">Serveurs</h2>
            <p class="homesite-block__text">
                Derrière l’écran, la machine qui garde les données, les accès, la mise en ligne.
            </p>
        </article>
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
