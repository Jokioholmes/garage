@extends('layouts.app')

@section('title', 'Registre des interventions')
@section('meta_description', 'Historique complet des interventions : date, véhicule, technicien et objet des travaux.')

@section('content')
    <div class="container-page">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <nav class="breadcrumb" aria-label="Fil d’Ariane">
                    <a href="{{ route('home') }}">Vue d’ensemble</a>
                    <span aria-hidden="true">/</span>
                    <span aria-current="page">Interventions</span>
                </nav>
                <h1 class="page-title">Registre des interventions</h1>
                <p class="page-lede">{{ $totalInterventions }} {{ $totalInterventions > 1 ? 'interventions enregistrées' : 'intervention enregistrée' }} dans le registre.</p>
            </div>
            <a href="{{ route('reparations.create') }}" class="btn btn-primary">Nouvelle intervention</a>
        </header>

        <form action="{{ route('reparations.index') }}" method="GET" class="mt-6 flex flex-col gap-3 md:flex-row md:items-end" role="search">
            <div class="flex-1">
                <label for="search" class="field-label">Recherche</label>
                <input type="search" id="search" name="search" class="input" value="{{ $recherche }}"
                    placeholder="Plaque, technicien ou objet de l’intervention">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn btn-secondary">Rechercher</button>
                @if ($recherche !== '')
                    <a href="{{ route('reparations.index') }}" class="btn btn-ghost">Réinitialiser</a>
                @endif
            </div>
        </form>

        @if ($reparations->isEmpty())
            <div class="empty-state mt-8">
                <p class="font-semibold">Aucune intervention trouvée.</p>
                <p class="mt-1 text-sm text-[color:var(--ink-soft)]">
                    @if ($recherche !== '')
                        Aucun résultat pour « {{ $recherche }} ». Essayez une autre recherche.
                    @else
                        Le registre est vide. Enregistrez une première intervention.
                    @endif
                </p>
                @if ($recherche === '')
                    <a href="{{ route('reparations.create') }}" class="btn btn-primary mt-4">Nouvelle intervention</a>
                @endif
            </div>
        @else
            <div class="panel mt-8 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th scope="col">Date</th>
                                <th scope="col">Véhicule</th>
                                <th scope="col">Technicien</th>
                                <th scope="col">Objet des travaux</th>
                                <th scope="col">Durée</th>
                                <th scope="col"><span class="sr-only">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($reparations as $reparation)
                                <tr>
                                    <td class="whitespace-nowrap tabular-nums">
                                        <time datetime="{{ $reparation->date->toDateString() }}">{{ $reparation->date->translatedFormat('d M Y') }}</time>
                                    </td>
                                    <td>
                                        @if ($reparation->vehicule)
                                            <a href="{{ route('vehicules.show', $reparation->vehicule) }}" class="plate font-medium underline decoration-[color:var(--rule-strong)] underline-offset-2 hover:text-[color:var(--accent-strong)]">
                                                {{ $reparation->vehicule->immatriculation }}
                                            </a>
                                            <span class="block text-sm text-[color:var(--ink-soft)]">{{ $reparation->vehicule->marque }} {{ $reparation->vehicule->modele }}</span>
                                        @else
                                            <span class="text-[color:var(--ink-muted)]">Véhicule supprimé</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap">
                                        @if ($reparation->technicien)
                                            <a href="{{ route('techniciens.show', $reparation->technicien) }}" class="hover:underline">{{ $reparation->technicien->nom_complet }}</a>
                                        @else
                                            <span class="text-[color:var(--ink-muted)]">Non assigné</span>
                                        @endif
                                    </td>
                                    <td class="max-w-sm">
                                        <a href="{{ route('reparations.show', $reparation) }}" class="line-clamp-2 hover:underline">{{ $reparation->objet_reparation }}</a>
                                    </td>
                                    <td class="whitespace-nowrap tabular-nums">{{ $reparation->dureeFormatee() }}</td>
                                    <td class="whitespace-nowrap text-right no-print">
                                        <div class="inline-flex items-center gap-1">
                                            <a href="{{ route('reparations.edit', $reparation) }}" class="btn btn-ghost btn-sm">Modifier</a>
                                            <form action="{{ route('reparations.destroy', $reparation) }}" method="POST"
                                                data-confirm="Supprimer définitivement cette intervention ?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-8">
                {{ $reparations->links() }}
            </div>
        @endif
    </div>
@endsection
