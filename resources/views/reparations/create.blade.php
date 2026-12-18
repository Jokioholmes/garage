@extends('layouts.app')

@section('title', 'Nouvelle intervention')
@section('meta_description', 'Enregistrer une intervention dans le registre de l’atelier.')

@section('content')
    <div class="container-page max-w-4xl">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <a href="{{ route('home') }}">Vue d’ensemble</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('reparations.index') }}">Interventions</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Nouvelle</span>
        </nav>

        <h1 class="page-title">Nouvelle intervention</h1>
        <p class="page-lede">Assignez un technicien à un véhicule et consignez le rapport technique.</p>

        <div class="mt-6">
            @include('reparations._form')
        </div>
    </div>
@endsection
