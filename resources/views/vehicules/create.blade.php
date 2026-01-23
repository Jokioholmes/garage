@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#F8FAFC] -mt-8 pt-8 pb-12">
    <div class="max-w-5xl mx-auto px-4">
        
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
            <form action="{{ route('vehicules.store') }}" method="POST" enctype="multipart/form-data" class="p-8 md:p-12">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
                    <div class="md:col-span-1">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-4 ml-1">Photo du véhicule</label>
                        <div class="relative group h-64 bg-slate-50 rounded-[2rem] border-2 border-dashed border-slate-200 flex flex-col items-center justify-center overflow-hidden transition-all hover:border-blue-400">
                            <i class="fas fa-cloud-upload-alt text-3xl text-slate-300 group-hover:text-blue-500 transition-colors"></i>
                            <p class="text-[10px] font-bold text-slate-400 mt-2 uppercase">Cliquez pour uploader</p>
                            <input type="file" name="photo" class="absolute inset-0 opacity-0 cursor-pointer">
                        </div>
                    </div>

                    <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Immatriculation</label>
                            <input type="text" name="immatriculation" placeholder="Ex: AA-123-BB" required
                                   class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 uppercase">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Marque</label>
                            <input type="text" name="marque" placeholder="Ex: Toyota" required
                                   class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Modèle</label>
                            <input type="text" name="modele" placeholder="Ex: Hilux" required
                                   class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Kilométrage actuel</label>
                            <input type="number" name="kilometrage" placeholder="0" required
                                   class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10 border-t border-slate-50 pt-10">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Énergie</label>
                        <select name="energie" class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500">
                            <option value="diesel">Diesel</option>
                            <option value="essence">Essence</option>
                            <option value="electrique">Électrique</option>
                            <option value="hybride">Hybride</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Type de boîte</label>
                        <select name="boite" class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500">
                            <option value="manuelle">Manuelle</option>
                            <option value="automatique">Automatique</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Année</label>
                        <input type="number" name="annee" placeholder="2024"
                               class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-6 border-t border-slate-50 pt-8">
                    <a href="{{ route('vehicules.index') }}" class="text-sm font-bold text-slate-400 hover:text-slate-600 transition-colors uppercase tracking-widest">Annuler</a>
                    <button type="submit" 
                            class="px-12 py-4 bg-slate-900 text-white font-black rounded-2xl shadow-xl shadow-slate-200 hover:bg-blue-600 transition-all uppercase text-[10px] tracking-[0.2em]">
                        Enregistrer le véhicule
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection