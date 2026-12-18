@extends('layouts.app')

@section('title', 'Intervention #' . $reparation->id)
@section('meta_description', 'Détail de l’intervention : véhicule, technicien, durée et rapport technique.')

@section('content')
    <div class="container-page max-w-4xl">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <a href="{{ route('home') }}">Vue d’ensemble</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('reparations.index') }}">Interventions</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Intervention #{{ $reparation->id }}</span>
        </nav>

        <header class="mt-2 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="page-title">Intervention #{{ $reparation->id }}</h1>
                <p class="page-lede">{{ $reparation->date?->translatedFormat('d F Y') ?? 'Date non renseignée' }}</p>
            </div>

            <div class="flex flex-wrap gap-2 no-print">
                @if ($reparation->vehicule && (int) $reparation->vehicule->active_reparation_id === (int) $reparation->id)
                    <form action="{{ route('reparations.complete', $reparation) }}" method="POST"
                        data-confirm="Remettre {{ $reparation->vehicule->immatriculation }} en service ?">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-primary">Remettre le véhicule en service</button>
                    </form>
                @endif
                <a href="{{ route('reparations.edit', $reparation) }}" class="btn btn-secondary">Modifier</a>
                <form action="{{ route('reparations.destroy', $reparation) }}" method="POST"
                    data-confirm="Supprimer définitivement cette intervention ?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Supprimer</button>
                </form>
            </div>
        </header>

        <div class="mt-8 grid gap-6 sm:grid-cols-2">
            <section class="panel p-5" aria-labelledby="vehicule-titre">
                <h2 id="vehicule-titre" class="label">Véhicule concerné</h2>
                @if ($reparation->vehicule)
                    <p class="mt-2 text-xl font-bold">
                        <a href="{{ route('vehicules.show', $reparation->vehicule) }}" class="hover:underline">
                            {{ $reparation->vehicule->immatriculation }}
                        </a>
                    </p>
                    <p class="text-sm text-[color:var(--ink-soft)]">{{ $reparation->vehicule->marque }} {{ $reparation->vehicule->modele }}</p>
                    @if ($reparation->vehicule->estEnAtelier())
                        <span class="badge badge-warn mt-3">En atelier</span>
                    @else
                        <span class="badge badge-ok mt-3">Disponible</span>
                    @endif
                @else
                    <p class="mt-2 text-[color:var(--ink-muted)]">Véhicule supprimé du registre.</p>
                @endif
            </section>

            <section class="panel p-5" aria-labelledby="technicien-titre">
                <h2 id="technicien-titre" class="label">Technicien assigné</h2>
                @if ($reparation->technicien)
                    <p class="mt-2 text-xl font-bold">
                        <a href="{{ route('techniciens.show', $reparation->technicien) }}" class="hover:underline">
                            {{ $reparation->technicien->nom_complet }}
                        </a>
                    </p>
                    <p class="text-sm text-[color:var(--ink-soft)]">{{ $reparation->technicien->specialite ?? 'Expert technique' }}</p>
                @else
                    <p class="mt-2 text-[color:var(--ink-muted)]">Aucun technicien assigné.</p>
                @endif
            </section>
        </div>

        <section class="panel mt-6 p-5" aria-labelledby="rapport-titre">
            <h2 id="rapport-titre" class="label">Rapport technique</h2>
            <p class="mt-3 whitespace-pre-line leading-relaxed">{{ $reparation->objet_reparation }}</p>

            <dl class="mt-6 grid gap-4 border-t border-[color:var(--rule)] pt-4 sm:grid-cols-2">
                <div>
                    <dt class="label">Durée de main-d’œuvre</dt>
                    <dd class="mt-1 font-medium tabular-nums">{{ $reparation->dureeFormatee() }}</dd>
                </div>
                <div>
                    <dt class="label">Date des travaux</dt>
                    <dd class="mt-1 font-medium"><time datetime="{{ $reparation->date?->toDateString() }}">{{ $reparation->date?->translatedFormat('d/m/Y') ?? 'Non renseignée' }}</time></dd>
                </div>
            </dl>
        </section>
    </div>
@endsection
