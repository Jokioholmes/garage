@extends('layouts.app')

@section('title', 'Nouveau technicien')
@section('meta_description', 'Ajouter un technicien à l’équipe de l’atelier.')

@section('content')
    <div class="container-page max-w-3xl">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <a href="{{ route('home') }}">Vue d’ensemble</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('techniciens.index') }}">Techniciens</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Nouveau</span>
        </nav>

        <h1 class="page-title">Ajouter un technicien</h1>
        <p class="page-lede">Le nom est enregistré en majuscules. La spécialité reste facultative.</p>

        <div class="mt-6">
            @include('techniciens._form')
        </div>
    </div>
@endsection
