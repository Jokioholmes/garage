@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <nav class="flex mb-2 text-xs font-bold uppercase tracking-widest text-gray-400">
                <a href="{{ route('vehicules.index') }}" class="hover:text-amber-600 transition-colors">Parc</a>
                <span class="mx-2">/</span>
                <span class="text-gray-900">Édition dossier</span>
            </nav>
            <h1 class="text-3xl font-black text-gray-900">Modifier le véhicule <span class="text-amber-500">{{ $vehicule->immatriculation }}</span></h1>
        </div>
        
        <div class="flex items-center bg-amber-50 px-4 py-2 rounded-2xl border border-amber-100">
            <i class="fas fa-history text-amber-500 mr-3"></i>
            <div class="text-xs">
                <p class="text-amber-800 font-bold uppercase">Dernière mise à jour</p>
                <p class="text-amber-600">{{ $vehicule->updated_at->diffForHumans() }}</p>
            </div>
        </div>
    </div>

    <form action="{{ route('vehicules.update', $vehicule) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <div class="lg:col-span-4 space-y-6">
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                    <label class="block text-sm font-bold text-gray-700 mb-4 uppercase">Visuel Actuel</label>
                    
                    <div class="relative rounded-2xl overflow-hidden group">
                        <img src="{{ $vehicule->photo ? asset('storage/' . $vehicule->photo) : asset('images/default-car.png') }}" 
                             class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-110" 
                             id="preview-img">
                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                            <i class="fas fa-sync-alt text-white text-3xl"></i>
                        </div>
                    </div>

                    <div class="mt-4">
                        <input type="file" name="photo" id="photo-input" class="hidden" accept="image/*">
                        <button type="button" onclick="document.getElementById('photo-input').click()" 
                                class="w-full py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl transition-all text-sm">
                            Remplacer la photo
                        </button>
                        <p class="text-[10px] text-gray-400 mt-2 text-center uppercase tracking-tighter">JPG, PNG ou GIF (Max 2MB)</p>
                    </div>
                </div>

                <div class="bg-gray-900 p-6 rounded-3xl shadow-xl text-white">
                    <h3 class="text-sm font-bold uppercase text-amber-500 mb-4 tracking-widest">Résumé Technique</h3>
                    <ul class="space-y-4 text-sm font-medium">
                        <li class="flex justify-between border-b border-white/10 pb-2">
                            <span class="text-gray-400">Marque</span>
                            <span>{{ $vehicule->marque }}</span>
                        </li>
                        <li class="flex justify-between border-b border-white/10 pb-2">
                            <span class="text-gray-400">Modèle</span>
                            <span>{{ $vehicule->modele }}</span>
                        </li>
                        <li class="flex justify-between">
                            <span class="text-gray-400">Kilométrage</span>
                            <span class="text-amber-400 font-bold">{{ number_format($vehicule->kilometrage, 0, ',', ' ') }} km</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="lg:col-span-8 space-y-6">
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2 space-y-2">
                            <label class="text-xs font-bold text-gray-400 uppercase tracking-widest">Immatriculation *</label>
                            <input type="text" name="immatriculation" value="{{ old('immatriculation', $vehicule->immatriculation) }}" 
                                   class="w-full px-5 py-4 bg-gray-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-amber-500 transition-all font-mono font-bold text-xl uppercase shadow-inner" required>
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-400 uppercase">Marque</label>
                            <input type="text" name="marque" value="{{ old('marque', $vehicule->marque) }}" class="w-full px-5 py-3 bg-gray-50 border-transparent rounded-xl focus:bg-white focus:ring-2 focus:ring-amber-500 transition-all">
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-400 uppercase">Modèle</label>
                            <input type="text" name="modele" value="{{ old('modele', $vehicule->modele) }}" class="w-full px-5 py-3 bg-gray-50 border-transparent rounded-xl focus:bg-white focus:ring-2 focus:ring-amber-500 transition-all">
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-400 uppercase">Couleur</label>
                            <input type="text" name="couleur" value="{{ old('couleur', $vehicule->couleur) }}" class="w-full px-5 py-3 bg-gray-50 border-transparent rounded-xl focus:bg-white focus:ring-2 focus:ring-amber-500 transition-all">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-gray-400 uppercase">Année</label>
                                <input type="number" name="annee" value="{{ old('annee', $vehicule->annee) }}" class="w-full px-5 py-3 bg-gray-50 border-transparent rounded-xl focus:bg-white focus:ring-2 focus:ring-amber-500 transition-all">
                            </div>
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-gray-400 uppercase">Km</label>
                                <input type="number" name="kilometrage" value="{{ old('kilometrage', $vehicule->kilometrage) }}" class="w-full px-5 py-3 bg-gray-50 border-transparent rounded-xl focus:bg-white focus:ring-2 focus:ring-amber-500 transition-all">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 p-8 rounded-3xl border border-gray-200 grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-gray-500 uppercase tracking-tighter">Carrosserie</label>
                        <select name="carrosserie" class="w-full bg-white border-gray-200 rounded-xl px-4 py-3 focus:ring-amber-500">
                            @foreach(['berline', 'suv', 'break', 'coupé', 'citadine'] as $opt)
                                <option value="{{ $opt }}" {{ old('carrosserie', $vehicule->carrosserie) == $opt ? 'selected' : '' }}>{{ ucfirst($opt) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-gray-500 uppercase tracking-tighter">Énergie</label>
                        <select name="energie" class="w-full bg-white border-gray-200 rounded-xl px-4 py-3 focus:ring-amber-500">
                            @foreach(['essence', 'diesel', 'hybride', 'électrique'] as $opt)
                                <option value="{{ $opt }}" {{ old('energie', $vehicule->energie) == $opt ? 'selected' : '' }}>{{ ucfirst($opt) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-gray-500 uppercase tracking-tighter">Transmission</label>
                        <select name="boite" class="w-full bg-white border-gray-200 rounded-xl px-4 py-3 focus:ring-amber-500">
                            <option value="manuelle" {{ old('boite', $vehicule->boite) == 'manuelle' ? 'selected' : '' }}>Manuelle</option>
                            <option value="automatique" {{ old('boite', $vehicule->boite) == 'automatique' ? 'selected' : '' }}>Automatique</option>
                        </select>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-6">
                    <a href="{{ route('vehicules.index') }}" class="text-sm font-bold text-gray-400 hover:text-gray-600 transition-all">
                        <i class="fas fa-times mr-2"></i> Annuler les changements
                    </a>
                    <button type="submit" class="px-10 py-4 bg-amber-500 text-white font-black rounded-2xl shadow-xl shadow-amber-100 hover:bg-amber-600 hover:-translate-y-1 transition-all">
                        METTRE À JOUR LA FICHE
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    // Petit script de preview d'image (Simple & Efficace)
    document.getElementById('photo-input').onchange = evt => {
        const [file] = document.getElementById('photo-input').files
        if (file) {
            document.getElementById('preview-img').src = URL.createObjectURL(file)
        }
    }
</script>
@endsection