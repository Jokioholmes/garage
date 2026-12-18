@extends('layouts.app')

@section('title', 'Page introuvable')
@section('robots', 'noindex,follow')

@section('content')
    <div class="container-page max-w-2xl">
        <p class="label">Erreur 404</p>
        <h1 class="page-title mt-2">Cette page n’existe pas.</h1>
        <p class="page-lede">Le lien est peut-être ancien, ou l’adresse mal recopiée.</p>
        <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ route('home') }}" class="btn btn-primary">Retour à la vue d’ensemble</a>
            <a href="{{ route('vehicules.index') }}" class="btn btn-secondary">Parc automobile</a>
        </div>
    </div>
@endsection
