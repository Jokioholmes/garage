@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <nav class="flex mb-5 text-sm" aria-label="Breadcrumb">
        <ol class="flex items-center space-x-2 text-gray-500">
            <li><a href="{{ route('reparations.index') }}" class="hover:text-blue-600">Réparations</a></li>
            <li><i class="fas fa-chevron-right text-[10px]"></i></li>
            <li class="text-gray-900 font-medium">Modifier l'intervention #{{ $reparation->id }}</li>
        </ol>
    </nav>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="bg-amber-50 border-b border-amber-100 px-8 py-4 flex items-center justify-between">
            <div class="flex items-center">
                <span class="flex h-3 w-3 relative mr-3">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-amber-500"></span>
                </span>
                <h1 class="text-lg font-bold text-amber-900">Mode Édition</h1>
            </div>
            <span class="text-xs font-mono text-amber-700 bg-white px-2 py-1 rounded border border-amber-200">
                ID: {{ $reparation->id }}
            </span>
        </div>

        <form action="{{ route('reparations.update', $reparation) }}" method="POST" class="p-8 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label for="vehicule_id" class="block text-sm font-semibold text-gray-700">Véhicule <span class="text-red-500">*</span></label>
                    <select id="vehicule_id" name="vehicule_id" 
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all @error('vehicule_id') border-red-500 @enderror">
                        @foreach($vehicules as $vehicule)
                            <option value="{{ $vehicule->id }}" {{ old('vehicule_id', $reparation->vehicule_id) == $vehicule->id ? 'selected' : '' }}>
                                {{ $vehicule->immatriculation }} — {{ $vehicule->marque }}
                            </option>
                        @endforeach
                    </select>
                    @error('vehicule_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label for="technicien_id" class="block text-sm font-semibold text-gray-700">Technicien assigné</label>
                    <select id="technicien_id" name="technicien_id" 
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all">
                        <option value="">Non assigné</option>
                        @foreach($techniciens as $tech)
                            <option value="{{ $tech->id }}" {{ old('technicien_id', $reparation->technicien_id) == $tech->id ? 'selected' : '' }}>
                                {{ $tech->prenom }} {{ $tech->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-2">
                    <label for="date" class="block text-sm font-semibold text-gray-700">Date <span class="text-red-500">*</span></label>
                    <input type="date" id="date" name="date" 
                        value="{{ old('date', $reparation->date->format('Y-m-d')) }}"
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all">
                </div>

                <div class="space-y-2">
                    <label for="duree_main_oeuvre" class="block text-sm font-semibold text-gray-700">Main d'œuvre (min)</label>
                    <div class="relative">
                        <input type="number" id="duree_main_oeuvre" name="duree_main_oeuvre" 
                            value="{{ old('duree_main_oeuvre', $reparation->duree_main_oeuvre) }}"
                            class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all">
                        <span class="absolute right-4 top-3 text-gray-400">min</span>
                    </div>
                </div>
            </div>

            <div class="space-y-2">
                <label for="objet_reparation" class="block text-sm font-semibold text-gray-700">Rapport d'intervention <span class="text-red-500">*</span></label>
                <textarea id="objet_reparation" name="objet_reparation" rows="6" 
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all">{{ old('objet_reparation', $reparation->objet_reparation) }}</textarea>
                @error('objet_reparation') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-8 flex items-center justify-between border-t border-gray-50">
                <p class="text-xs text-gray-400">Dernière modification : {{ $reparation->updated_at->diffForHumans() }}</p>
                <div class="flex space-x-4">
                    <a href="{{ route('reparations.index') }}" class="px-6 py-2.5 text-sm font-medium text-gray-500 hover:text-gray-700 transition-colors">
                        Annuler
                    </a>
                    <button type="submit" class="px-8 py-2.5 bg-amber-500 text-white font-bold rounded-xl shadow-lg shadow-amber-100 hover:bg-amber-600 hover:-translate-y-0.5 transition-all active:scale-95">
                        Mettre à jour l'archive
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection