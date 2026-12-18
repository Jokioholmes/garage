@extends('layouts.app')

@section('title', $technicien->nom_complet . ' — Dossier technicien')
@section('meta_description', 'Historique des interventions du technicien ' . $technicien->nom_complet . '.')

@section('content')
    <div class="container-page">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <a href="{{ route('home') }}">Vue d’ensemble</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('techniciens.index') }}">Techniciens</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">{{ $technicien->nom_complet }}</span>
        </nav>

        <header class="mt-2 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="page-title">{{ $technicien->nom_complet }}</h1>
                <p class="page-lede">{{ $technicien->specialite ?? 'Expert technique' }}</p>
            </div>

            <div class="flex flex-wrap gap-2 no-print">
                <a href="{{ route('techniciens.edit', $technicien) }}" class="btn btn-primary">Modifier le profil</a>
                <form action="{{ route('techniciens.destroy', $technicien) }}" method="POST"
                    data-confirm="Supprimer définitivement {{ $technicien->nom_complet }} ?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Supprimer</button>
                </form>
            </div>
        </header>

        <div class="mt-8 grid gap-6 lg:grid-cols-[minmax(0,20rem)_minmax(0,1fr)]">
            <section class="panel h-fit p-5" aria-labelledby="stats-titre">
                <h2 id="stats-titre" class="label">Activité</h2>
                <p class="hero-figure mt-3">{{ $technicien->reparations->count() }}</p>
                <p class="mt-1 text-sm text-[color:var(--ink-soft)]">
                    {{ $technicien->reparations->count() > 1 ? 'interventions enregistrées' : 'intervention enregistrée' }}
                </p>

                <dl class="mt-4 divide-y divide-[color:var(--rule)] text-sm">
                    <div class="flex justify-between gap-3 py-2">
                        <dt class="label">Prénom</dt>
                        <dd class="text-right font-medium">{{ $technicien->prenom }}</dd>
                    </div>
                    <div class="flex justify-between gap-3 py-2">
                        <dt class="label">Nom</dt>
                        <dd class="text-right font-medium">{{ $technicien->nom }}</dd>
                    </div>
                    <div class="flex justify-between gap-3 py-2">
                        <dt class="label">Spécialité</dt>
                        <dd class="text-right font-medium">{{ $technicien->specialite ?? 'Non renseignée' }}</dd>
                    </div>
                </dl>
            </section>

            <section class="panel p-5" aria-labelledby="service-titre">
                <h2 id="service-titre" class="text-lg font-bold">Historique de service</h2>

                @if ($technicien->reparations->isEmpty())
                    <div class="empty-state mt-4">
                        <p class="font-semibold">Aucune intervention pour ce technicien.</p>
                        <p class="mt-1 text-sm text-[color:var(--ink-soft)]">Les interventions qui lui seront assignées apparaîtront ici.</p>
                    </div>
                @else
                    <ol class="mt-4 space-y-4">
                        @foreach ($technicien->reparations as $reparation)
                            <li class="panel-sunk p-4">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <time datetime="{{ $reparation->date->toDateString() }}" class="plate text-sm font-medium">
                                        {{ $reparation->date->translatedFormat('d F Y') }}
                                    </time>
                                    <span class="label">{{ $reparation->dureeFormatee() }}</span>
                                </div>
                                <h3 class="mt-2 font-semibold">
                                    <a href="{{ route('reparations.show', $reparation) }}" class="hover:underline">{{ $reparation->objet_reparation }}</a>
                                </h3>
                                <p class="mt-1 text-sm text-[color:var(--ink-soft)]">
                                    Véhicule :
                                    @if ($reparation->vehicule)
                                        <a href="{{ route('vehicules.show', $reparation->vehicule) }}" class="plate underline decoration-[color:var(--rule-strong)] underline-offset-2 hover:text-[color:var(--ink)]">{{ $reparation->vehicule->immatriculation }}</a>
                                    @else
                                        supprimé
                                    @endif
                                </p>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </section>
        </div>
    </div>
@endsection
