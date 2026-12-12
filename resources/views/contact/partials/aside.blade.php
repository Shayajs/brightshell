@use('App\Support\BrightshellBrand')

<aside class="contact-aside" aria-label="BrightShell">
    <div
        class="main-logo-stack contact-aside__logo"
        style="--logo-url: url('{{ BrightshellBrand::siteLogoUrl() }}')"
        aria-hidden="true"
    >
        <span class="main-logo-bloom"></span>
        <span class="main-logo-depth"></span>
        <span class="main-logo-lit"></span>
        <span class="main-logo-sheen"></span>
    </div>

    <p class="contact-aside__mark">BrightShell</p>
    <p class="contact-aside__title">Parlons de l’outil dont votre activité a besoin.</p>

    <ul class="contact-aside__list">
        <li>
            @include('pages.partials.homesite-icon', ['name' => 'user', 'class' => 'contact-aside__icon'])
            <span>Vous écrivez directement à Lucas Espinar, fondateur.</span>
        </li>
        <li>
            @include('pages.partials.homesite-icon', ['name' => 'phone', 'class' => 'contact-aside__icon'])
            <span>Apps mobiles, sites, serveurs : un seul interlocuteur.</span>
        </li>
        <li>
            @include('pages.partials.homesite-icon', ['name' => 'map', 'class' => 'contact-aside__icon'])
            <span>Vous préférez en parler de vive voix ? <a href="{{ route('agenda.index') }}">Prendre rendez-vous</a></span>
        </li>
    </ul>
</aside>
