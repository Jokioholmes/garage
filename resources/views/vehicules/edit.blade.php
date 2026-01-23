@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#F8FAFC] -mt-8 pt-8 pb-12">
    <div class="max-w-5xl mx-auto px-4">
        
        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('vehicules.show', $vehicule) }}" 
               class="w-10 h-10 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-slate-400 hover:text-blue-600 transition-all shadow-sm">
                <i class="fas fa-chevron-left text-xs"></i>
            </a>
            <div>
                <nav class="flex text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-1">
                    <a href="{{ route('vehicules.index') }}" class="hover:text-blue-600">Parc</a>
                    <span class="mx-2 text-slate-300">/</span>
                    <span class="text-slate-900 uppercase">Configuration</span>
                </nav>
                <h1 class="text-2xl font-black text-slate-900 tracking-tight">Modifier {{ $vehicule->immatriculation }}</h1>
            </div>
        </div>

        <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/50 overflow-hidden">
            <form action="{{ route('vehicules.update', $vehicule) }}" method="POST" enctype="multipart/form-data" class="p-8 md:p-12">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-3 gap-10 mb-10">
                    <div class="md:col-span-1">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-4 ml-1">Photo Actuelle</label>
                        <div class="relative group h-64 rounded-[2rem] overflow-hidden shadow-inner bg-slate-100 border border-slate-100">
                            @if($vehicule->photo)
                                <img src="{{ asset('storage/' . $vehicule->photo) }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-300">
                                    <i class="fas fa-car text-5xl"></i>
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-slate-900/60 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col items-center justify-center text-white p-4 text-center cursor-pointer">
                                <i class="fas fa-camera text-2xl mb-2"></i>
                                <span class="text-[10px] font-black uppercase">Changer la photo</span>
                                <input type="file" name="photo" class="absolute inset-0 opacity-0 cursor-pointer">
                            </div>
                        </div>
                    </div>

                    <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Immatriculation</label>
                            <input type="text" name="immatriculation" value="{{ $vehicule->immatriculation }}" required
                                   class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 uppercase">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Marque</label>
                            <input type="text" name="marque" value="{{ $vehicule->marque }}" required
                                   class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Modèle</label>
                            <input type="text" name="modele" value="{{ $vehicule->modele }}" required
                                   class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Statut du véhicule</label>
                            <select name="status" class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500">
                                <option value="disponible" {{ $vehicule->status == 'disponible' ? 'selected' : '' }}>Disponible / Opérationnel</option>
                                <option value="reparation" {{ $vehicule->status == 'reparation' ? 'selected' : '' }}>En Maintenance</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-6 border-t border-slate-50 pt-8">
                    <a href="{{ route('vehicules.show', $vehicule) }}" class="text-sm font-bold text-slate-400 hover:text-slate-600 transition-colors uppercase tracking-widest">Abandonner</a>
                    <button type="submit" 
                            class="px-12 py-4 bg-blue-600 text-white font-black rounded-2xl shadow-xl shadow-blue-100 hover:bg-slate-900 transition-all uppercase text-[10px] tracking-[0.2em]">
                        Appliquer les modifications
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection