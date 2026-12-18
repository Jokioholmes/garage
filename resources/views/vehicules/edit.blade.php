@extends('layouts.app')

@section('title', 'Modifier ' . $vehicule->immatriculation)
@section('meta_description', 'Mettre à jour la fiche technique d’un véhicule du parc.')
@section('robots', 'noindex,follow')

@section('content')
    <div class="container-page max-w-4xl">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <a href="{{ route('home') }}">Vue d’ensemble</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('vehicules.index') }}">Véhicules</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('vehicules.show', $vehicule) }}">{{ $vehicule->immatriculation }}</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Modifier</span>
        </nav>

        <h1 class="page-title">Modifier {{ $vehicule->immatriculation }}</h1>
        <p class="page-lede">Toute modification est enregistrée immédiatement dans le registre.</p>

        <div class="mt-6">
            @include('vehicules._form')
        </div>
    </div>
@endsection
