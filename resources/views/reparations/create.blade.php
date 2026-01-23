@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    
    <div class="flex items-center justify-between mb-8">
        <a href="{{ route('reparations.index') }}" class="flex items-center text-gray-400 hover:text-blue-600 transition-colors group">
            <div class="w-10 h-10 bg-white shadow-sm rounded-xl flex items-center justify-center mr-3 group-hover:bg-blue-50">
                <i class="fas fa-chevron-left text-xs"></i>
            </div>
            <span class="text-xs font-black uppercase tracking-widest text-gray-500">Retour Historique</span>
        </a>
        <div class="text-right">
            <h1 class="text-2xl font-black text-gray-900 uppercase tracking-tighter">Nouvelle Intervention</h1>
            <p class="text-xs font-bold text-blue-600 uppercase">Ouverture d'un dossier technique</p>
        </div>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 p-8 md:p-12">
        <form action="{{ route('reparations.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Véhicule Concerné</label>
                    <div class="relative">
                        <select name="vehicule_id" class="w-full px-5 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 font-bold text-gray-700 appearance-none">
                            <option value="">-- Sélectionner la plaque --</option>
                            @foreach($vehicules as $vehicule)
                                <option value="{{ $vehicule->id }}" {{ old('vehicule_id') == $vehicule->id ? 'selected' : '' }}>
                                    {{ $vehicule->immatriculation }} ({{ $vehicule->marque }})
                                </option>
                            @endforeach
                        </select>
                        <i class="fas fa-chevron-down absolute right-5 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none text-xs"></i>
                    </div>
                    @error('vehicule_id') <p class="text-red-500 text-[10px] font-bold mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Expert Assigné</label>
                    <div class="relative">
                        <select name="technicien_id" class="w-full px-5 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 font-bold text-gray-700 appearance-none">
                            <option value="">-- Choisir un technicien --</option>
                            @foreach($techniciens as $technicien)
                                <option value="{{ $technicien->id }}" {{ old('technicien_id') == $technicien->id ? 'selected' : '' }}>
                                    {{ $technicien->prenom }} {{ $technicien->nom }}
                                </option>
                            @endforeach
                        </select>
                        <i class="fas fa-chevron-down absolute right-5 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none text-xs"></i>
                    </div>
                    @error('technicien_id') <p class="text-red-500 text-[10px] font-bold mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Date du jour</label>
                    <input type="date" name="date" value="{{ old('date', date('Y-m-d')) }}" 
                           class="w-full px-5 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 font-bold text-gray-700">
                    @error('date') <p class="text-red-500 text-[10px] font-bold mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Temps estimé</label>
                    <div class="relative">
                        <input type="number" name="duree_main_oeuvre" value="{{ old('duree_main_oeuvre') }}" placeholder="ex: 60"
                               class="w-full px-5 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 font-bold text-gray-700">
                        <span class="absolute right-5 top-1/2 -translate-y-1/2 text-[10px] font-black text-gray-400 uppercase">Min</span>
                    </div>
                </div>

                <div class="md:col-span-2 space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Détails de l'intervention</label>
                    <textarea name="objet_reparation" rows="4" placeholder="Décrivez les travaux effectués..."
                              class="w-full px-5 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 font-bold text-gray-700">{{ old('objet_reparation') }}</textarea>
                    @error('objet_reparation') <p class="text-red-500 text-[10px] font-bold mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-4 mt-12 pt-8 border-t border-gray-50">
                <a href="{{ route('reparations.index') }}" 
                   class="px-8 py-4 bg-gray-50 text-gray-400 text-xs font-black uppercase tracking-widest rounded-2xl hover:bg-gray-100 transition-colors">
                    Annuler
                </a>
                <button type="submit" 
                        class="px-10 py-4 bg-gray-900 text-white text-xs font-black uppercase tracking-widest rounded-2xl hover:bg-blue-600 shadow-xl shadow-gray-200 transition-all hover:-translate-y-1">
                    Valider le dossier
                </button>
            </div>
        </form>
    </div>
</div>
@endsection