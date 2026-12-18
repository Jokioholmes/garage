@extends('layouts.app')

@section('title', 'Erreur interne')
@section('robots', 'noindex,follow')

@section('content')
    <div class="container-page max-w-2xl">
        <p class="label">Erreur 500</p>
        <h1 class="page-title mt-2">L’atelier a rencontré un problème.</h1>
        <p class="page-lede">Le registre n’a pas pu afficher cette page. Réessayez dans un instant.</p>
        <div class="mt-6">
            <a href="{{ route('home') }}" class="btn btn-primary">Retour à la vue d’ensemble</a>
        </div>
    </div>
@endsection
