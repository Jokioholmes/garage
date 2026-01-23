@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#F8FAFC] -mt-8 pt-8 pb-12">
    <div class="max-w-6xl mx-auto px-4">
        
        {{-- Header avec navigation --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-6">
            <div class="flex items-center gap-5">
                <a href="{{ route('techniciens.index') }}" 
                   class="w-12 h-12 bg-white shadow-sm border border-slate-100 rounded-2xl flex items-center justify-center text-slate-400 hover:text-blue-600 transition-all">
                    <i class="fas fa-chevron-left text-xs"></i>
                </a>
                <div>
                    <h1 class="text-3xl font-black text-slate-900 uppercase tracking-tight">
                        {{ $technicien->prenom }} {{ $technicien->nom }}
                    </h1>
                    <span class="text-[10px] font-black text-blue-600 uppercase tracking-widest">{{ $technicien->specialite ?? 'Expert technique' }}</span>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('techniciens.edit', $technicien->id) }}" 
                   class="px-6 py-3 bg-white border border-slate-200 text-amber-500 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-amber-50 transition-all shadow-sm">
                    <i class="fas fa-pen mr-2"></i> Modifier le profil
                </a>
                
                <form action="{{ route('techniciens.destroy', $technicien->id) }}" method="POST" onsubmit="return confirm('Supprimer ce collaborateur définitivement ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-6 py-3 bg-white border border-slate-200 text-red-500 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-red-50 transition-all shadow-sm">
                        <i class="fas fa-trash mr-2"></i> Supprimer
                    </button>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Carte Identité (Gauche) --}}
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white p-8 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 text-center">
                    <div class="w-24 h-24 bg-slate-900 text-white rounded-[2rem] flex items-center justify-center mx-auto mb-6 text-3xl shadow-2xl font-black">
                        {{ strtoupper(substr($technicien->prenom, 0, 1)) }}{{ strtoupper(substr($technicien->nom, 0, 1)) }}
                    </div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Interventions</p>
                    <div class="text-4xl font-black text-slate-900">
                        {{ $technicien->reparations->count() }}
                    </div>
                </div>

                <div class="bg-blue-600 p-8 rounded-[2.5rem] text-white shadow-xl shadow-blue-200">
                    <i class="fas fa-certificate text-2xl mb-4 opacity-50"></i>
                    <h4 class="font-black uppercase tracking-widest text-[10px] mb-2 text-blue-200">Disponibilité</h4>
                    <p class="text-sm font-bold italic text-blue-50">Technicien opérationnel affecté au garage principal.</p>
                </div>
            </div>

            {{-- Liste des Interventions (Droite) --}}
            <div class="lg:col-span-2">
                <div class="bg-white p-10 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 min-h-full">
                    <h3 class="text-xl font-black text-slate-900 uppercase tracking-tighter mb-10 flex items-center gap-3">
                        <span class="w-8 h-1 bg-blue-600 rounded-full"></span>
                        Historique de service
                    </h3>
                    
                    <div class="space-y-6">
                        @forelse($technicien->reparations->sortByDesc('date') as $reparation)
                        <div class="flex items-center justify-between p-6 bg-slate-50 rounded-2xl border border-transparent hover:border-blue-100 hover:bg-white hover:shadow-lg transition-all group">
                            <div class="flex flex-col">
                                <span class="text-[10px] font-black text-blue-600 uppercase tracking-widest mb-1">
                                    {{ is_string($reparation->date) ? date('d/m/Y', strtotime($reparation->date)) : $reparation->date->format('d/m/Y') }}
                                </span>
                                <span class="font-bold text-slate-900 group-hover:text-blue-600 transition-colors">{{ $reparation->objet_reparation }}</span>
                                <span class="text-[10px] font-bold text-slate-400 mt-1 uppercase">
                                    Véhicule : <span class="text-slate-600">{{ $reparation->vehicule->immatriculation ?? 'N/A' }}</span>
                                </span>
                            </div>
                            <a href="{{ route('reparations.show', $reparation->id) }}" class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-slate-300 group-hover:text-blue-500 shadow-sm transition-all border border-slate-100">
                                <i class="fas fa-chevron-right text-xs"></i>
                            </a>
                        </div>
                        @empty
                        <div class="py-20 text-center">
                            <i class="fas fa-clipboard-list text-4xl text-slate-100 mb-4"></i>
                            <p class="text-slate-400 font-bold italic">Aucun dossier enregistré pour ce technicien.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection