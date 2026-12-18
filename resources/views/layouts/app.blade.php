@php
    $nomApp = 'GARAGE EXPERT';
    $titrePage = trim($__env->yieldContent('title', 'Gestion du parc automobile'));
    $descriptionPage = trim($__env->yieldContent('meta_description', "Registre de gestion du parc automobile : véhicules, techniciens et interventions, suivis au même endroit."));
    $canonique = url()->current();
    $navItems = [
        ['route' => 'home', 'label' => 'Vue d’ensemble', 'actif' => 'home'],
        ['route' => 'vehicules.index', 'label' => 'Véhicules', 'actif' => 'vehicules.*'],
        ['route' => 'reparations.index', 'label' => 'Interventions', 'actif' => 'reparations.*'],
        ['route' => 'techniciens.index', 'label' => 'Techniciens', 'actif' => 'techniciens.*'],
    ];
@endphp
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $titrePage }} — {{ $nomApp }}</title>
    <meta name="description" content="{{ $descriptionPage }}">
    <link rel="canonical" href="{{ $canonique }}">
    <meta name="robots" content="@yield('robots', 'noindex,nofollow')">
    <meta name="theme-color" content="#f3efe6">

    <meta property="og:type" content="website">
    <meta property="og:locale" content="fr_FR">
    <meta property="og:site_name" content="{{ $nomApp }}">
    <meta property="og:title" content="{{ $titrePage }} — {{ $nomApp }}">
    <meta property="og:description" content="{{ $descriptionPage }}">
    <meta property="og:url" content="{{ $canonique }}">
    <meta property="og:image" content="{{ asset('social-card.png') }}">
    <meta property="og:image:alt" content="GARAGE EXPERT. Le parc, à jour. Véhicules, interventions et équipe technique.">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $titrePage }} — {{ $nomApp }}">
    <meta name="twitter:description" content="{{ $descriptionPage }}">
    <meta name="twitter:image" content="{{ asset('social-card.png') }}">
    <meta name="twitter:image:alt" content="GARAGE EXPERT. Le parc, à jour. Véhicules, interventions et équipe technique.">

    <link rel="alternate" hreflang="fr" href="{{ $canonique }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script type="application/ld+json">
        {!! json_encode([
            '@'.'context' => 'https://schema.org',
            '@type' => 'AutoRepair',
            'name' => $nomApp,
            'url' => route('home'),
            'description' => $descriptionPage,
            'areaServed' => 'Lomé, Togo',
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
    </script>
    @stack('head')
</head>

<body>
    <a href="#contenu" class="skip-link">Aller au contenu</a>

    <header class="masthead no-print">
        <div class="container-page flex h-16 items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="brand" aria-label="{{ $nomApp }}, retour à la vue d’ensemble">
                <span>
                    <span class="brand-name">GARAGE EXPERT</span>
                    <span class="brand-sub">Gestion du parc</span>
                </span>
            </a>

            <nav class="hidden items-center gap-1 md:flex" aria-label="Navigation principale">
                @foreach ($navItems as $item)
                    <a href="{{ route($item['route']) }}" class="nav-link"
                        @if (request()->routeIs($item['actif'])) aria-current="page" @endif>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="flex items-center gap-2">
                <a href="{{ route('reparations.create') }}" class="btn btn-primary btn-sm hidden sm:inline-flex">Nouvelle intervention</a>
                <button type="button" class="nav-toggle md:hidden" data-nav-toggle aria-expanded="false"
                    aria-controls="menu-mobile">
                    <span class="sr-only">Ouvrir le menu</span>
                    <svg width="18" height="14" viewBox="0 0 18 14" fill="none" aria-hidden="true">
                        <path d="M1 1h16M1 7h16M1 13h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                    </svg>
                </button>
            </div>
        </div>

        <nav id="menu-mobile" class="border-t border-[color:var(--rule)] md:hidden" data-nav-menu aria-label="Navigation mobile">
            <div class="container-page flex flex-col py-2">
                @foreach ($navItems as $item)
                    <a href="{{ route($item['route']) }}" class="nav-link"
                        @if (request()->routeIs($item['actif'])) aria-current="page" @endif>
                        {{ $item['label'] }}
                    </a>
                @endforeach
                <a href="{{ route('reparations.create') }}" class="btn btn-primary my-2">Nouvelle intervention</a>
            </div>
        </nav>
    </header>

    @if (session('success') || session('error'))
        <div class="container-page pt-5 no-print">
            <div class="toast">
                <x-alert :type="session('error') ? 'error' : 'success'">
                    {{ session('error') ?? session('success') }}
                </x-alert>
            </div>
        </div>
    @endif

    <main id="contenu" class="py-8">
        @yield('content')
    </main>

    <footer class="border-t border-[color:var(--rule-strong)] mt-12 no-print">
        <div class="container-page grid gap-6 py-10 md:grid-cols-3">
            <div>
                <p class="brand-name">GARAGE EXPERT</p>
                <p class="mt-2 max-w-xs text-sm text-[color:var(--ink-soft)]">
                    Registre de gestion du parc : état des véhicules, équipe technique et historique complet des interventions.
                </p>
            </div>
            <div>
                <h2 class="label">Sections</h2>
                <ul class="mt-3 space-y-1 text-sm">
                    <li><a class="text-[color:var(--ink-soft)] hover:text-[color:var(--ink)]" href="{{ route('vehicules.index') }}">Véhicules</a></li>
                    <li><a class="text-[color:var(--ink-soft)] hover:text-[color:var(--ink)]" href="{{ route('reparations.index') }}">Interventions</a></li>
                    <li><a class="text-[color:var(--ink-soft)] hover:text-[color:var(--ink)]" href="{{ route('techniciens.index') }}">Techniciens</a></li>
                </ul>
            </div>
            <div>
                <h2 class="label">Contact</h2>
                <ul class="mt-3 space-y-1 text-sm text-[color:var(--ink-soft)]">
                    <li>Lomé, Togo</li>
                    <li><a class="hover:text-[color:var(--ink)]" href="tel:+22899209529">(+228) 99209529</a></li>
                    <li><a class="hover:text-[color:var(--ink)]" href="mailto:support@Garageexpertauto.tg">support@Garageexpertauto.tg</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-[color:var(--rule)]">
            <div class="container-page flex flex-col gap-2 py-4 text-xs text-[color:var(--ink-muted)] sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ date('Y') }} GARAGE EXPERT</p>
                <p>Projet D-CLIC / OIF</p>
            </div>
        </div>
    </footer>
</body>

</html>
