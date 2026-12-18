@extends('layouts.app')

@section('title', 'Nouveau véhicule')
@section('meta_description', 'Ajouter un véhicule au registre du parc automobile.')

@section('content')
    <div class="container-page max-w-4xl">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <a href="{{ route('home') }}">Vue d’ensemble</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('vehicules.index') }}">Véhicules</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Nouveau</span>
        </nav>

        <h1 class="page-title">Ajouter un véhicule</h1>
        <p class="page-lede">Renseignez la fiche technique. L’immatriculation sert de clé unique dans le registre.</p>

        <div class="mt-6">
            @include('vehicules._form')
        </div>
    </div>
@endsection
