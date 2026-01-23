@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#F8FAFC] -mt-8 pt-8 pb-12">
    <div class="max-w-4xl mx-auto px-4">
        
        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('vehicules.index') }}" 
               class="w-10 h-10 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-slate-400 hover:text-blue-600 transition-all shadow-sm">
                <i class="fas fa-chevron-left text-xs"></i>
            </a>
            <div>
                <nav class="flex text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-1">
                    <a href="{{ route('vehicules.index') }}" class="hover:text-blue-600">Parc Automobile</a>
                    <span class="mx-2 text-slate-300">/</span>
                    <span class="text-slate-900">Nouvelle Unité</span>
                </nav>
                <h1 class="text-2xl font-black text-slate-900 tracking-tight">Ajouter un véhicule</h1>
            </div>
        </div>

        <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/50 overflow-hidden">
            
            @if ($errors->any())
                <div class="bg-red-50 p-6 border-b border-red-100 italic font-bold text-red-500 text-sm">
                    ⚠️ Veuillez vérifier les champs du formulaire.
                </div>
            @endif

            <form action="{{ route('vehicules.store') }}" method="POST" class="p-8 md:p-12">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-4 gap-10 mb-10">
                    
                    <div class="md:col-span-1 flex flex-col items-center">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-4 self-start">Identifiant Visuel</label>
                        <div class="w-full aspect-square bg-slate-900 rounded-[2.5rem] flex items-center justify-center text-white shadow-2xl shadow-slate-300">
                            <i id="vehicle-icon" class="fas fa-car text-5xl"></i>
                        </div>
                        <p class="text-[9px] font-black text-slate-400 uppercase mt-4 tracking-widest">Aperçu auto</p>
                    </div>

                    <div class="md:col-span-3 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Catégorie</label>
                            <select name="type_vehicule" id="type_vehicule" onchange="updateIcon(this.value)"
                                    class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500">
                                <option value="fa-car">Berline / Citadine</option>
                                <option value="fa-truck-pickup">Utilitaire / Pickup</option>
                                <option value="fa-shuttle-van">Fourgon / Van</option>
                                <option value="fa-motorcycle">Moto / Scooter</option>
                                <option value="fa-truck">Poids Lourd</option>
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Immatriculation</label>
                            <input type="text" name="immatriculation" value="{{ old('immatriculation') }}" placeholder="Ex: AA-123-BB" required
                                   class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 uppercase">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Marque</label>
                            <input type="text" name="marque" value="{{ old('marque') }}" placeholder="Ex: Toyota" required
                                   class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Modèle</label>
                            <input type="text" name="modele" value="{{ old('modele') }}" placeholder="Ex: Hilux" required
                                   class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10 border-t border-slate-50 pt-10">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Énergie</label>
                        <select name="energie" class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500">
                            <option value="diesel">Diesel</option>
                            <option value="essence">Essence</option>
                            <option value="electrique">Électrique</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Kilométrage</label>
                        <input type="number" name="kilometrage" value="{{ old('kilometrage', 0) }}"
                               class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Année</label>
                        <input type="number" name="annee" value="{{ old('annee', date('Y')) }}"
                               class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-6 border-t border-slate-50 pt-8">
                    <a href="{{ route('vehicules.index') }}" class="text-xs font-black text-slate-400 hover:text-slate-600 transition-colors uppercase tracking-widest">Annuler</a>
                    <button type="submit" 
                            class="px-12 py-4 bg-slate-900 text-white font-black rounded-2xl shadow-xl shadow-slate-200 hover:bg-blue-600 transition-all uppercase text-[10px] tracking-widest">
                        Enregistrer l'unité
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function updateIcon(iconClass) {
        const iconElement = document.getElementById('vehicle-icon');
        iconElement.className = 'fas ' + iconClass + ' text-5xl';
    }
</script>
@endsection