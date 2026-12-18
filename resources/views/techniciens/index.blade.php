@extends('layouts.app')

@section('title', 'Équipe technique')
@section('meta_description', 'Répertoire des techniciens de l’atelier et volume d’interventions par collaborateur.')

@section('content')
    <div class="container-page">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <nav class="breadcrumb" aria-label="Fil d’Ariane">
                    <a href="{{ route('home') }}">Vue d’ensemble</a>
                    <span aria-hidden="true">/</span>
                    <span aria-current="page">Techniciens</span>
                </nav>
                <h1 class="page-title">Équipe technique</h1>
                <p class="page-lede">{{ $totalTechniciens }} {{ $totalTechniciens > 1 ? 'techniciens enregistrés' : 'technicien enregistré' }} au registre du garage.</p>
            </div>
            <a href="{{ route('techniciens.create') }}" class="btn btn-primary">Ajouter un technicien</a>
        </header>

        <form action="{{ route('techniciens.index') }}" method="GET" class="mt-6 flex flex-col gap-3 md:flex-row md:items-end" role="search">
            <div class="flex-1">
                <label for="search" class="field-label">Recherche</label>
                <input type="search" id="search" name="search" class="input" value="{{ $recherche }}" placeholder="Nom, prénom ou spécialité">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn btn-secondary">Rechercher</button>
                @if ($recherche !== '')
                    <a href="{{ route('techniciens.index') }}" class="btn btn-ghost">Réinitialiser</a>
                @endif
            </div>
        </form>

        @if ($techniciens->isEmpty())
            <div class="empty-state mt-8">
                <p class="font-semibold">Aucun technicien trouvé.</p>
                <p class="mt-1 text-sm text-[color:var(--ink-soft)]">
                    @if ($recherche !== '')
                        Essayez un autre nom ou une autre spécialité.
                    @else
                        L’équipe est vide. Ajoutez un premier technicien pour assigner les interventions.
                    @endif
                </p>
                @if ($recherche === '')
                    <a href="{{ route('techniciens.create') }}" class="btn btn-primary mt-4">Ajouter un technicien</a>
                @endif
            </div>
        @else
            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($techniciens as $technicien)
                    <article class="panel flex flex-col p-5">
                        <div class="flex items-center gap-3">
                            <span class="plate flex h-12 w-12 shrink-0 items-center justify-center rounded-[4px] bg-[color:var(--ink)] text-sm text-[color:var(--paper)]" aria-hidden="true">
                                {{ $technicien->initiales }}
                            </span>
                            <div class="min-w-0">
                                <h2 class="truncate text-lg font-bold leading-tight">{{ $technicien->nom_complet }}</h2>
                                <p class="truncate text-sm text-[color:var(--ink-soft)]">{{ $technicien->specialite ?? 'Expert technique' }}</p>
                            </div>
                        </div>

                        <dl class="mt-4 flex items-center justify-between border-t border-[color:var(--rule)] pt-4">
                            <dt class="label">Interventions</dt>
                            <dd class="text-xl font-bold tabular-nums">{{ $technicien->reparations_count }}</dd>
                        </dl>

                        <div class="mt-4 flex items-center justify-between gap-2 border-t border-[color:var(--rule)] pt-4">
                            <a href="{{ route('techniciens.show', $technicien) }}" class="btn btn-secondary btn-sm">Dossier</a>
                            <a href="{{ route('techniciens.edit', $technicien) }}" class="btn btn-ghost btn-sm">Modifier</a>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $techniciens->links() }}
            </div>
        @endif
    </div>
@endsection
