@extends('layouts.app')

@section('title', 'Parc automobile')
@section('meta_description', 'Liste des véhicules du parc : immatriculation, statut, énergie et nombre d’interventions.')

@section('content')
    <div class="container-page">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <nav class="breadcrumb" aria-label="Fil d’Ariane">
                    <a href="{{ route('home') }}">Vue d’ensemble</a>
                    <span aria-hidden="true">/</span>
                    <span aria-current="page">Véhicules</span>
                </nav>
                <h1 class="page-title">Parc automobile</h1>
                <p class="page-lede">
                    {{ $totalParc }} {{ $totalParc > 1 ? 'véhicules inscrits' : 'véhicule inscrit' }},
                    dont {{ $totalAtelier }} {{ $totalAtelier > 1 ? 'immobilisés' : 'immobilisé' }} en atelier.
                </p>
            </div>
            <a href="{{ route('vehicules.create') }}" class="btn btn-primary">Nouveau véhicule</a>
        </header>

        <form action="{{ route('vehicules.index') }}" method="GET" class="mt-6 flex flex-col gap-3 md:flex-row md:items-end" role="search">
            <div class="flex-1">
                <label for="search" class="field-label">Recherche</label>
                <input type="search" id="search" name="search" class="input" value="{{ $recherche }}" placeholder="Plaque, marque ou modèle">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn btn-secondary">Rechercher</button>
                @if ($recherche !== '' || $filtre !== '')
                    <a href="{{ route('vehicules.index') }}" class="btn btn-ghost">Réinitialiser</a>
                @endif
            </div>
        </form>

        <div class="mt-4 flex flex-wrap items-center gap-2" role="group" aria-label="Filtrer par statut">
            <a href="{{ route('vehicules.index', array_filter(['search' => $recherche])) }}" class="btn btn-sm {{ $filtre === '' ? 'btn-primary' : 'btn-secondary' }}" @if ($filtre === '') aria-current="true" @endif>
                Tous ({{ $totalParc }})
            </a>
            <a href="{{ route('vehicules.index', array_filter(['search' => $recherche, 'statut' => 'reparation'])) }}" class="btn btn-sm {{ $filtre === 'reparation' ? 'btn-primary' : 'btn-secondary' }}" @if ($filtre === 'reparation') aria-current="true" @endif>
                En atelier ({{ $totalAtelier }})
            </a>
        </div>

        @if ($vehicules->isEmpty())
            <div class="empty-state mt-8">
                <p class="font-semibold">Aucun véhicule trouvé.</p>
                <p class="mt-1 text-sm text-[color:var(--ink-soft)]">
                    @if ($recherche !== '' || $filtre !== '')
                        Modifiez la recherche ou les filtres pour élargir les résultats.
                    @else
                        Le parc est vide. Ajoutez un premier véhicule pour commencer le suivi.
                    @endif
                </p>
                @if ($recherche === '' && $filtre === '')
                    <a href="{{ route('vehicules.create') }}" class="btn btn-primary mt-4">Ajouter un véhicule</a>
                @endif
            </div>
        @else
            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($vehicules as $vehicule)
                    <article class="panel flex flex-col p-5" aria-label="{{ $vehicule->marque }} {{ $vehicule->modele }}, {{ $vehicule->immatriculation }}">
                        @if ($vehicule->photoUrl())
                            <img src="{{ $vehicule->photoUrl() }}" alt="{{ $vehicule->marque }} {{ $vehicule->modele }}, immatriculation {{ $vehicule->immatriculation }}"
                                width="640" height="360" loading="lazy" decoding="async" class="mb-4 aspect-video w-full rounded-[4px] border border-[color:var(--rule)] object-cover">
                        @endif
                        <div class="flex items-start justify-between gap-3">
                            <span class="plate badge badge-accent">{{ $vehicule->immatriculation }}</span>
                            @if ($vehicule->estEnAtelier())
                                <span class="badge badge-warn">En atelier</span>
                            @else
                                <span class="badge badge-ok">Disponible</span>
                            @endif
                        </div>

                        <h2 class="mt-3 text-lg font-bold leading-tight">{{ $vehicule->marque }} {{ $vehicule->modele }}</h2>
                        <p class="text-sm text-[color:var(--ink-soft)]">
                            {{ $vehicule->annee ?? 'Année non renseignée' }}
                        </p>

                        <dl class="mt-4 grid grid-cols-2 gap-3 border-t border-[color:var(--rule)] pt-4 text-sm">
                            <div>
                                <dt class="label">Énergie</dt>
                                <dd class="mt-0.5">{{ $vehicule->libelleEnergie() }}</dd>
                            </div>
                            <div>
                                <dt class="label">Kilométrage</dt>
                                <dd class="mt-0.5 tabular-nums">{{ $vehicule->kilometrageFormate() }}</dd>
                            </div>
                        </dl>

                        <div class="mt-4 flex items-center justify-between gap-2 border-t border-[color:var(--rule)] pt-4">
                            <span class="label">
                                {{ $vehicule->reparations_count }} {{ $vehicule->reparations_count > 1 ? 'interventions' : 'intervention' }}
                            </span>
                            <a href="{{ route('vehicules.show', $vehicule) }}" class="btn btn-secondary btn-sm">Dossier</a>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $vehicules->links() }}
            </div>
        @endif
    </div>
@endsection
