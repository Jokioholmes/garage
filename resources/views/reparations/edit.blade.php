@extends('layouts.app')

@section('title', 'Modifier l’intervention #' . $reparation->id)
@section('meta_description', 'Mettre à jour une intervention du registre de l’atelier.')
@section('robots', 'noindex,follow')

@section('content')
    <div class="container-page max-w-4xl">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <a href="{{ route('home') }}">Vue d’ensemble</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('reparations.index') }}">Interventions</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('reparations.show', $reparation) }}">Intervention #{{ $reparation->id }}</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Modifier</span>
        </nav>

        <h1 class="page-title">Modifier l’intervention</h1>
        <p class="page-lede">
            {{ $reparation->vehicule?->immatriculation ?? 'Véhicule supprimé' }} —
            {{ $reparation->date?->translatedFormat('d F Y') ?? 'date non renseignée' }}
        </p>

        <div class="mt-6">
            @include('reparations._form')
        </div>
    </div>
@endsection
