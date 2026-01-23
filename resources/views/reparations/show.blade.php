@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#F8FAFC] -mt-8 pt-8 pb-12">
    <div class="max-w-4xl mx-auto px-4">
        
        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('reparations.index') }}" 
               class="w-10 h-10 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-slate-400 hover:text-blue-600 transition-all shadow-sm">
                <i class="fas fa-chevron-left text-xs"></i>
            </a>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight uppercase">Détails de l'intervention</h1>
        </div>

        <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-xl overflow-hidden">
            <div class="p-8 md:p-12">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    {{-- Colonne Infos --}}
                    <div class="space-y-6">
                        <div>
                            <span class="text-[10px] font-black text-blue-600 uppercase tracking-widest">Véhicule concerné</span>
                            <p class="text-xl font-bold text-slate-900 mt-1">
                                {{ $reparation->vehicule->marque }} — {{ $reparation->vehicule->immatriculation }}
                            </p>
                        </div>
                        <div>
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Expert assigné</span>
                            <p class="text-lg font-bold text-slate-700 mt-1">
                                {{ $reparation->technicien->prenom }} {{ $reparation->technicien->nom }}
                            </p>
                        </div>
                    </div>

                    {{-- Colonne Temps --}}
                    <div class="bg-slate-50 p-6 rounded-3xl space-y-4">
                        <div class="flex justify-between">
                            <span class="text-[10px] font-black text-slate-400 uppercase">Date</span>
                            <span class="font-bold text-slate-900">{{ is_string($reparation->date) ? $reparation->date : $reparation->date->format('d/m/Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-[10px] font-black text-slate-400 uppercase">Main d'œuvre</span>
                            <span class="font-bold text-slate-900">{{ $reparation->duree_main_oeuvre }} min</span>
                        </div>
                    </div>
                </div>

                <div class="mt-10 pt-10 border-t border-slate-100">
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-4">Rapport d'intervention</span>
                    <div class="text-slate-600 leading-relaxed font-medium">
                        {{ $reparation->objet_reparation }}
                    </div>
                </div>

                <div class="flex justify-end gap-4 mt-12">
                    <a href="{{ route('reparations.edit', $reparation->id) }}" class="px-8 py-4 bg-amber-500 text-white font-black rounded-2xl text-[10px] uppercase tracking-widest hover:bg-amber-600 transition-all">
                        Modifier le rapport
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection