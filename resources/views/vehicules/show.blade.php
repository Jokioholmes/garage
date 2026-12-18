@extends('layouts.app')

@section('title', $vehicule->immatriculation . ' — ' . $vehicule->marque . ' ' . $vehicule->modele)
@section('meta_description', 'Fiche technique et historique des interventions du véhicule ' . $vehicule->immatriculation . '.')

@section('content')
    <div class="container-page">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <a href="{{ route('home') }}">Vue d’ensemble</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('vehicules.index') }}">Véhicules</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">{{ $vehicule->immatriculation }}</span>
        </nav>

        <header class="mt-2 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <div class="flex flex-wrap items-center gap-3">
                    <h1 class="page-title mt-0">{{ $vehicule->immatriculation }}</h1>
                    @if ($vehicule->estEnAtelier())
                        <span class="badge badge-warn">En atelier</span>
                    @else
                        <span class="badge badge-ok">Disponible</span>
                    @endif
                </div>
                <p class="page-lede">{{ $vehicule->marque }} {{ $vehicule->modele }}{{ $vehicule->annee ? ', ' . $vehicule->annee : '' }}</p>
            </div>

            <div class="flex flex-wrap gap-2 no-print">
                <a href="{{ route('reparations.create', ['vehicule' => $vehicule->id]) }}" class="btn btn-primary">Nouvelle intervention</a>
                <a href="{{ route('vehicules.edit', $vehicule) }}" class="btn btn-secondary">Modifier</a>
                <form action="{{ route('vehicules.destroy', $vehicule) }}" method="POST"
                    data-confirm="Supprimer définitivement {{ $vehicule->immatriculation }} et ses interventions ?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Supprimer</button>
                </form>
            </div>
        </header>

        <div class="mt-8 grid gap-6 lg:grid-cols-[minmax(0,20rem)_minmax(0,1fr)]">
            <div class="flex flex-col gap-6">
                @if ($vehicule->photoUrl())
                    <figure class="panel overflow-hidden">
                        <img src="{{ $vehicule->photoUrl() }}" alt="{{ $vehicule->marque }} {{ $vehicule->modele }}, immatriculation {{ $vehicule->immatriculation }}"
                            width="720" height="405" loading="lazy" decoding="async" class="aspect-video w-full object-cover">
                    </figure>
                @endif
                <section class="panel h-fit p-5" aria-labelledby="fiche-titre">
                <h2 id="fiche-titre" class="text-lg font-bold">Fiche technique</h2>
                <dl class="mt-4 divide-y divide-[color:var(--rule)] text-sm">
                    <div class="flex justify-between gap-3 py-2">
                        <dt class="label">Marque</dt>
                        <dd class="text-right font-medium">{{ $vehicule->marque }}</dd>
                    </div>
                    <div class="flex justify-between gap-3 py-2">
                        <dt class="label">Modèle</dt>
                        <dd class="text-right font-medium">{{ $vehicule->modele }}</dd>
                    </div>
                    <div class="flex justify-between gap-3 py-2">
                        <dt class="label">Énergie</dt>
                        <dd class="text-right font-medium">{{ $vehicule->libelleEnergie() }}</dd>
                    </div>
                    <div class="flex justify-between gap-3 py-2">
                        <dt class="label">Boîte</dt>
                        <dd class="text-right font-medium">{{ $vehicule->libelleBoite() }}</dd>
                    </div>
                    <div class="flex justify-between gap-3 py-2">
                        <dt class="label">Année</dt>
                        <dd class="text-right font-medium">{{ $vehicule->annee ?? 'Non renseignée' }}</dd>
                    </div>
                    <div class="flex justify-between gap-3 py-2">
                        <dt class="label">Kilométrage</dt>
                        <dd class="text-right font-medium tabular-nums">{{ $vehicule->kilometrageFormate() }}</dd>
                    </div>
                    <div class="flex justify-between gap-3 py-2">
                        <dt class="label">Couleur</dt>
                        <dd class="text-right font-medium">{{ $vehicule->couleur ?? 'Non renseignée' }}</dd>
                    </div>
                    <div class="flex justify-between gap-3 py-2">
                        <dt class="label">Carrosserie</dt>
                        <dd class="text-right font-medium">{{ $vehicule->carrosserie ?? 'Non renseignée' }}</dd>
                    </div>
                </dl>
                </section>
            </div>

            <section class="panel p-5" aria-labelledby="historique-titre">
                <div class="flex items-center justify-between gap-3">
                    <h2 id="historique-titre" class="text-lg font-bold">Journal d’interventions</h2>
                    <span class="label">{{ $vehicule->reparations->count() }} {{ $vehicule->reparations->count() > 1 ? 'actes' : 'acte' }}</span>
                </div>

                @if ($vehicule->reparations->isEmpty())
                    <div class="empty-state mt-4">
                        <p class="font-semibold">Aucune intervention enregistrée.</p>
                        <p class="mt-1 text-sm text-[color:var(--ink-soft)]">Le dossier technique de ce véhicule est vierge.</p>
                        <a href="{{ route('reparations.create', ['vehicule' => $vehicule->id]) }}" class="btn btn-primary mt-4">Enregistrer une intervention</a>
                    </div>
                @else
                    <ol class="mt-4 space-y-4">
                        @foreach ($vehicule->reparations as $reparation)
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
                                    Technicien :
                                    @if ($reparation->technicien)
                                        <a href="{{ route('techniciens.show', $reparation->technicien) }}" class="underline decoration-[color:var(--rule-strong)] underline-offset-2 hover:text-[color:var(--ink)]">{{ $reparation->technicien->nom_complet }}</a>
                                    @else
                                        non assigné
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
