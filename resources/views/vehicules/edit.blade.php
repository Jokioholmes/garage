@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    
    <div class="flex items-center justify-between mb-8">
        <a href="{{ route('vehicules.index') }}" class="flex items-center text-gray-400 hover:text-blue-600 transition-colors group">
            <div class="w-10 h-10 bg-white shadow-sm rounded-xl flex items-center justify-center mr-3 group-hover:bg-blue-50">
                <i class="fas fa-chevron-left text-xs"></i>
            </div>
            <span class="text-xs font-black uppercase tracking-widest">Retour au parc</span>
        </a>
        <div class="text-right">
            <h1 class="text-2xl font-black text-gray-900 uppercase tracking-tighter">Modifier le véhicule</h1>
            <p class="text-xs font-bold text-blue-600 uppercase">{{ $vehicule->immatriculation }}</p>
        </div>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 p-8 md:p-12">
        <form action="{{ route('vehicules.update', $vehicule) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Plaque d'immatriculation</label>
                    <input type="text" name="immatriculation" value="{{ old('immatriculation', $vehicule->immatriculation) }}" 
                           class="w-full px-5 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 font-bold text-gray-700">
                    @error('immatriculation') <p class="text-red-500 text-[10px] font-bold mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Marque</label>
                    <input type="text" name="marque" value="{{ old('marque', $vehicule->marque) }}" 
                           class="w-full px-5 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 font-bold text-gray-700">
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Modèle</label>
                    <input type="text" name="modele" value="{{ old('modele', $vehicule->modele) }}" 
                           class="w-full px-5 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 font-bold text-gray-700">
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Kilométrage actuel</label>
                    <div class="relative">
                        <input type="number" name="kilometrage" value="{{ old('kilometrage', $vehicule->kilometrage) }}" 
                               class="w-full px-5 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 font-bold text-gray-700">
                        <span class="absolute right-5 top-1/2 -translate-y-1/2 text-[10px] font-black text-gray-400 uppercase">KM</span>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Type d'énergie</label>
                    <select name="energie" class="w-full px-5 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 font-bold text-gray-700 appearance-none">
                        <option value="essence" {{ $vehicule->energie == 'essence' ? 'selected' : '' }}>Essence</option>
                        <option value="diesel" {{ $vehicule->energie == 'diesel' ? 'selected' : '' }}>Diesel</option>
                        <option value="électrique" {{ $vehicule->energie == 'électrique' ? 'selected' : '' }}>Électrique</option>
                        <option value="hybride" {{ $vehicule->energie == 'hybride' ? 'selected' : '' }}>Hybride</option>
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Transmission</label>
                    <select name="boite" class="w-full px-5 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 font-bold text-gray-700 appearance-none">
                        <option value="manuelle" {{ $vehicule->boite == 'manuelle' ? 'selected' : '' }}>Manuelle</option>
                        <option value="automatique" {{ $vehicule->boite == 'automatique' ? 'selected' : '' }}>Automatique</option>
                    </select>
                </div>
            </div>

            <div class="flex items-center justify-end gap-4 mt-12 pt-8 border-t border-gray-50">
                <a href="{{ route('vehicules.index') }}" 
                   class="px-8 py-4 bg-gray-50 text-gray-400 text-xs font-black uppercase tracking-widest rounded-2xl hover:bg-gray-100 transition-colors">
                    Annuler
                </a>
                <button type="submit" 
                        class="px-10 py-4 bg-gray-900 text-white text-xs font-black uppercase tracking-widest rounded-2xl hover:bg-blue-600 shadow-xl shadow-gray-200 transition-all hover:-translate-y-1">
                    Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>
</div>
@endsection