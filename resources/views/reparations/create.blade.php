@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <nav class="flex mb-5 text-sm" aria-label="Breadcrumb">
        <ol class="flex items-center space-x-2 text-gray-500">
            <li><a href="{{ route('reparations.index') }}" class="hover:text-blue-600 transition-colors">Réparations</a></li>
            <li><i class="fas fa-chevron-right text-[10px]"></i></li>
            <li class="text-gray-900 font-medium">Nouvelle intervention</li>
        </ol>
    </nav>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-8 border-b border-gray-50">
            <h1 class="text-2xl font-bold text-gray-900">Enregistrer une intervention</h1>
            <p class="text-gray-500 text-sm">Renseignez les détails techniques de la réparation effectuée.</p>
        </div>

        <form action="{{ route('reparations.store') }}" method="POST" class="p-8 space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label for="vehicule_id" class="block text-sm font-semibold text-gray-700">Véhicule concerné <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <select id="vehicule_id" name="vehicule_id" 
                            class="w-full pl-3 pr-10 py-2.5 bg-gray-50 border border-gray-200 rounded-xl appearance-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('vehicule_id') border-red-500 @enderror">
                            <option value="">Choisir un véhicule...</option>
                            @foreach($vehicules as $vehicule)
                                <option value="{{ $vehicule->id }}" {{ old('vehicule_id') == $vehicule->id ? 'selected' : '' }}>
                                    {{ $vehicule->immatriculation }} — {{ $vehicule->marque }} {{ $vehicule->modele }}
                                </option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none text-gray-400">
                            <i class="fas fa-car-side"></i>
                        </div>
                    </div>
                    @error('vehicule_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label for="technicien_id" class="block text-sm font-semibold text-gray-700">Expert assigné</label>
                    <div class="relative">
                        <select id="technicien_id" name="technicien_id" 
                            class="w-full pl-3 pr-10 py-2.5 bg-gray-50 border border-gray-200 rounded-xl appearance-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                            <option value="">Assigner plus tard...</option>
                            @foreach($techniciens as $tech)
                                <option value="{{ $tech->id }}" {{ old('technicien_id') == $tech->id ? 'selected' : '' }}>
                                    {{ $tech->prenom }} {{ $tech->nom }} {{ $tech->specialite ? "({$tech->specialite})" : '' }}
                                </option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none text-gray-400">
                            <i class="fas fa-user-wrench"></i>
                        </div>
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="date" class="block text-sm font-semibold text-gray-700">Date d'intervention <span class="text-red-500">*</span></label>
                    <input type="date" id="date" name="date" value="{{ old('date', date('Y-m-d')) }}"
                        class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('date') border-red-500 @enderror">
                    @error('date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label for="duree_main_oeuvre" class="block text-sm font-semibold text-gray-700">Main d'œuvre (minutes)</label>
                    <div class="relative">
                        <input type="number" id="duree_main_oeuvre" name="duree_main_oeuvre" placeholder="Ex: 90" value="{{ old('duree_main_oeuvre') }}"
                            class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                        <span class="absolute right-3 top-3 text-gray-400 text-xs">min</span>
                    </div>
                </div>
            </div>

            <div class="space-y-2">
                <label for="objet_reparation" class="block text-sm font-semibold text-gray-700">Objet de la réparation <span class="text-red-500">*</span></label>
                <textarea id="objet_reparation" name="objet_reparation" rows="4" 
                    placeholder="Détaillez les travaux (ex: Remplacement plaquettes de frein...)"
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('objet_reparation') border-red-500 @enderror">{{ old('objet_reparation') }}</textarea>
                @error('objet_reparation') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-6 flex items-center justify-end space-x-4 border-t border-gray-50">
                <a href="{{ route('reparations.index') }}" class="px-6 py-2.5 text-sm font-medium text-gray-600 hover:text-gray-800 transition-colors">
                    Annuler
                </a>
                <button type="submit" class="px-8 py-2.5 bg-blue-600 text-white font-semibold rounded-xl shadow-lg shadow-blue-200 hover:bg-blue-700 hover:-translate-y-0.5 transition-all active:scale-95">
                    Enregistrer l'intervention
                </button>
            </div>
        </form>
    </div>
</div>
@endsection