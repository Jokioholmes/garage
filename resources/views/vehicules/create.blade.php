@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="mb-8">
        <nav class="flex mb-2 text-sm text-gray-500 uppercase tracking-wider font-bold">
            <a href="{{ route('vehicules.index') }}" class="hover:text-blue-600 transition-colors">Parc Automobile</a>
            <span class="mx-2 text-gray-300">/</span>
            <span class="text-gray-900">Nouvelle immatriculation</span>
        </nav>
        <h1 class="text-3xl font-black text-gray-900">Enregistrer un véhicule</h1>
    </div>

    <form action="{{ route('vehicules.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm">
                    <label class="block text-sm font-bold text-gray-700 mb-4 uppercase tracking-tight">Visuel du véhicule</label>
                    <div class="relative group">
                        <div class="w-full h-48 bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200 flex flex-col items-center justify-center overflow-hidden transition-all group-hover:border-blue-400">
                            <i class="fas fa-camera text-3xl text-gray-300 mb-2 group-hover:text-blue-400"></i>
                            <span class="text-xs text-gray-400 font-medium">Cliquez pour uploader</span>
                            <input type="file" name="photo" class="absolute inset-0 opacity-0 cursor-pointer" accept="image/*">
                        </div>
                    </div>
                    @error('photo') <p class="text-red-500 text-xs mt-2 font-medium">{{ $message }}</p> @enderror
                </div>

                <div class="bg-blue-600 p-6 rounded-3xl shadow-lg shadow-blue-100 text-white">
                    <label for="immatriculation" class="block text-xs font-bold uppercase mb-2 opacity-80">Plaque d'immatriculation *</label>
                    <input type="text" name="immatriculation" value="{{ old('immatriculation') }}" 
                        class="w-full bg-white/10 border-2 border-white/20 rounded-xl px-4 py-3 text-xl font-mono font-bold placeholder-white/40 focus:bg-white focus:text-blue-900 focus:border-white transition-all outline-none uppercase" 
                        placeholder="AA-123-BB" required>
                    @error('immatriculation') <p class="text-blue-100 text-xs mt-2">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                    <h2 class="text-lg font-bold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-info-circle text-blue-500 mr-2"></i> Informations constructeur
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-500 uppercase">Marque *</label>
                            <input type="text" name="marque" value="{{ old('marque') }}" class="w-full px-4 py-3 bg-gray-50 border-transparent rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all" placeholder="ex: Toyota" required>
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-500 uppercase">Modèle *</label>
                            <input type="text" name="modele" value="{{ old('modele') }}" class="w-full px-4 py-3 bg-gray-50 border-transparent rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all" placeholder="ex: Hilux" required>
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-500 uppercase">Couleur</label>
                            <input type="text" name="couleur" value="{{ old('couleur') }}" class="w-full px-4 py-3 bg-gray-50 border-transparent rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all" placeholder="ex: Gris Anthracite">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-gray-500 uppercase">Année</label>
                                <input type="number" name="annee" value="{{ old('annee') }}" class="w-full px-4 py-3 bg-gray-50 border-transparent rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all" min="1900" max="{{ date('Y')+1 }}">
                            </div>
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-gray-500 uppercase">Kilométrage</label>
                                <input type="number" name="kilometrage" value="{{ old('kilometrage') }}" class="w-full px-4 py-3 bg-gray-50 border-transparent rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all" placeholder="0">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-900 p-8 rounded-3xl text-white shadow-xl shadow-gray-200">
                    <h2 class="text-lg font-bold mb-6 flex items-center text-blue-400">
                        <i class="fas fa-cogs mr-2"></i> Configuration technique
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-gray-900">
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Carrosserie</label>
                            <select name="carrosserie" class="w-full px-4 py-3 bg-white/10 border-transparent rounded-xl text-white focus:bg-white focus:text-gray-900 transition-all">
                                <option value="" class="text-gray-900">-- Style --</option>
                                @foreach(['Berline', 'SUV', 'Break', 'Coupé', 'Citadine'] as $style)
                                    <option value="{{ strtolower($style) }}" class="text-gray-900" {{ old('carrosserie') == strtolower($style) ? 'selected' : '' }}>{{ $style }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Énergie</label>
                            <select name="energie" class="w-full px-4 py-3 bg-white/10 border-transparent rounded-xl text-white focus:bg-white focus:text-gray-900 transition-all">
                                <option value="" class="text-gray-900">-- Type --</option>
                                @foreach(['Essence', 'Diesel', 'Hybride', 'Électrique'] as $fuel)
                                    <option value="{{ strtolower($fuel) }}" class="text-gray-900" {{ old('energie') == strtolower($fuel) ? 'selected' : '' }}>{{ $fuel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Transmission</label>
                            <select name="boite" class="w-full px-4 py-3 bg-white/10 border-transparent rounded-xl text-white focus:bg-white focus:text-gray-900 transition-all">
                                <option value="" class="text-gray-900">-- Boîte --</option>
                                <option value="manuelle" class="text-gray-900" {{ old('boite') == 'manuelle' ? 'selected' : '' }}>Manuelle</option>
                                <option value="automatique" class="text-gray-900" {{ old('boite') == 'automatique' ? 'selected' : '' }}>Automatique</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-4">
                    <a href="{{ route('vehicules.index') }}" class="font-bold text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i> Retour au parc
                    </a>
                    <button type="submit" class="px-12 py-4 bg-blue-600 text-white font-black rounded-2xl shadow-xl shadow-blue-200 hover:bg-blue-700 hover:-translate-y-1 transition-all">
                        VALIDER L'ENREGISTREMENT
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection