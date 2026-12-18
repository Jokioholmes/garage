@extends('layouts.app')

@section('title', 'Modifier ' . $technicien->nom_complet)
@section('meta_description', 'Mettre à jour le profil d’un technicien de l’atelier.')
@section('robots', 'noindex,follow')

@section('content')
    <div class="container-page max-w-3xl">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <a href="{{ route('home') }}">Vue d’ensemble</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('techniciens.index') }}">Techniciens</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('techniciens.show', $technicien) }}">{{ $technicien->nom_complet }}</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Modifier</span>
        </nav>

        <h1 class="page-title">Modifier {{ $technicien->nom_complet }}</h1>
        <p class="page-lede">Les modifications s’appliquent immédiatement au registre et à l’historique.</p>

        <div class="mt-6">
            @include('techniciens._form')
        </div>
    </div>
@endsection
