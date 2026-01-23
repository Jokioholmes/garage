@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#F8FAFC] -mt-8 pt-8 pb-12">
    <div class="max-w-4xl mx-auto px-4">
        
        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('reparations.index') }}" 
               class="w-10 h-10 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-slate-400 hover:text-blue-600 transition-all shadow-sm">
                <i class="fas fa-chevron-left text-xs"></i>
            </a>
            <div>
                <nav class="flex text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-1">
                    <a href="{{ route('reparations.index') }}" class="hover:text-blue-600">Registre</a>
                    <span class="mx-2 text-slate-300">/</span>
                    <span class="text-slate-900 uppercase">Mise à jour Dossier</span>
                </nav>
                <h1 class="text-2xl font-black text-slate-900 tracking-tight uppercase">Édition de l'intervention</h1>
            </div>
        </div>

        <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/50 overflow-hidden">
            
            {{-- Affichage des erreurs de validation --}}
            @if ($errors->any())
                <div class="bg-red-50 p-6 border-b border-red-100">
                    <ul class="list-disc list-inside text-sm text-red-600 font-bold">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('reparations.update', $reparation->id) }}" method="POST" class="p-8 md:p-12">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Véhicule</label>
                        <select name="vehicule_id" required 
                                class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 transition-all">
                            @foreach($vehicules as $vehicule)
                                <option value="{{ $vehicule->id }}" {{ (old('vehicule_id', $reparation->vehicule_id) == $vehicule->id) ? 'selected' : '' }}>
                                    {{ $vehicule->immatriculation }} — {{ $vehicule->marque }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Expert technique</label>
                        <select name="technicien_id" required 
                                class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 transition-all">
                            @foreach($techniciens as $technicien)
                                <option value="{{ $technicien->id }}" {{ (old('technicien_id', $reparation->technicien_id) == $technicien->id) ? 'selected' : '' }}>
                                    {{ $technicien->prenom }} {{ $technicien->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Date enregistrée</label>
                        {{-- Utilisation de Carbon pour s'assurer que le format est correct pour l'input date --}}
                        <input type="date" name="date" value="{{ old('date', is_string($reparation->date) ? date('Y-m-d', strtotime($reparation->date)) : $reparation->date->format('Y-m-d')) }}" required
                               class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="space-y-2">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Temps de main d'œuvre</label>
                        <div class="relative">
                            <input type="number" name="duree_main_oeuvre" value="{{ old('duree_main_oeuvre', $reparation->duree_main_oeuvre) }}" required
                                   class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500">
                            <span class="absolute right-5 top-1/2 -translate-y-1/2 text-[10px] font-black text-slate-300 uppercase">min</span>
                        </div>
                    </div>
                </div>

                <div class="space-y-2 mb-10">
                    <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Compte-rendu d'intervention</label>
                    <textarea name="objet_reparation" rows="5" required 
                              class="w-full bg-slate-50 border-none rounded-[2rem] py-6 px-7 font-medium text-slate-600 focus:ring-2 focus:ring-blue-500 leading-relaxed">{{ old('objet_reparation', $reparation->objet_reparation) }}</textarea>
                </div>

                <div class="flex items-center justify-end gap-6 border-t border-slate-50 pt-8">
                    <a href="{{ route('reparations.index') }}" class="text-sm font-bold text-slate-400 hover:text-slate-600 transition-colors uppercase tracking-widest">Abandonner</a>
                    <button type="submit" 
                            class="px-10 py-4 bg-blue-600 text-white font-black rounded-2xl shadow-xl shadow-blue-100 hover:bg-slate-900 transition-all uppercase text-[10px] tracking-[0.2em]">
                        Appliquer les modifications
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection