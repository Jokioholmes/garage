@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#F8FAFC] -mt-8 pt-8 pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
            <div class="flex items-center gap-5">
                <a href="{{ route('home') }}" 
                   class="w-12 h-12 bg-white shadow-sm rounded-2xl flex items-center justify-center text-slate-400 hover:text-blue-600 transition-all border border-slate-100 group">
                    <i class="fas fa-home text-sm group-hover:scale-110 transition-transform"></i>
                </a>
                <div>
                    <h1 class="text-3xl font-black text-slate-900 tracking-tight leading-none">Registre des Interventions</h1>
                    <p class="text-slate-500 mt-2 text-sm font-medium flex items-center">
                        <span class="w-6 h-[2px] bg-amber-500 mr-2"></span>
                        Historique complet de maintenance
                    </p>
                </div>
            </div>
            <a href="{{ route('reparations.create') }}" 
               class="inline-flex items-center justify-center px-8 py-4 bg-slate-900 text-white font-bold rounded-2xl shadow-xl shadow-slate-200 hover:bg-blue-600 hover:-translate-y-1 transition-all duration-300">
                <i class="fas fa-plus-circle mr-2 text-xs"></i> Nouvelle Intervention
            </a>
        </div>

        <form action="{{ route('reparations.index') }}" method="GET" 
              class="bg-white/80 backdrop-blur-md p-4 rounded-3xl border border-white shadow-xl shadow-slate-200/60 mb-10 flex flex-wrap gap-4 items-center">
            <div class="relative flex-1 min-w-[300px]">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Rechercher une plaque ou un technicien..." 
                       class="w-full pl-11 pr-4 py-3.5 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 transition-all font-medium text-slate-600">
            </div>
            
            <div class="flex gap-2">
                <button type="submit" class="px-8 py-3.5 bg-blue-600 text-white rounded-2xl text-sm font-black hover:bg-blue-700 transition-all shadow-lg shadow-blue-100 uppercase tracking-widest">
                    Filtrer
                </button>
                @if(request('search'))
                    <a href="{{ route('reparations.index') }}" 
                       class="px-6 py-3.5 bg-slate-100 text-slate-500 rounded-2xl text-sm font-bold hover:bg-slate-200 transition-all uppercase">
                        Effacer
                    </a>
                @endif
            </div>
        </form>

        <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-100">
                            <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Date & Timing</th>
                            <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Véhicule</th>
                            <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Technicien</th>
                            <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Détails des travaux</th>
                            <th class="px-8 py-5 text-right text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($reparations as $reparation)
                        <tr class="hover:bg-blue-50/30 transition-all group">
                            <td class="px-8 py-6">
                                <div class="text-sm font-black text-slate-900">{{ is_string($reparation->date) ? date('d M Y', strtotime($reparation->date)) : $reparation->date->translatedFormat('d M Y') }}</div>
                                @if($reparation->duree_main_oeuvre)
                                    <div class="inline-flex items-center mt-2 px-2.5 py-1 rounded-lg text-[10px] font-black bg-blue-50 text-blue-600 uppercase tracking-tighter border border-blue-100">
                                        <i class="far fa-clock mr-1.5"></i>
                                        {{ floor($reparation->duree_main_oeuvre / 60) }}h {{ str_pad($reparation->duree_main_oeuvre % 60, 2, '0', STR_PAD_LEFT) }}m
                                    </div>
                                @endif
                            </td>

                            <td class="px-8 py-6">
                                <div class="flex flex-col">
                                    <span class="text-sm font-black text-blue-600 bg-blue-50 px-3 py-1 rounded-xl w-fit mb-2 border border-blue-100 uppercase tracking-tight">
                                        {{ $reparation->vehicule->immatriculation ?? 'N/A' }} 
                                    </span>
                                    <span class="text-[11px] text-slate-400 font-bold uppercase tracking-widest">
                                        {{ $reparation->vehicule->marque ?? '' }} {{ $reparation->vehicule->modele ?? '' }}
                                    </span>
                                </div>
                            </td>

                            <td class="px-8 py-6">
                                @if($reparation->technicien)
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 rounded-xl bg-slate-900 flex items-center justify-center text-white mr-4 text-xs font-black shadow-lg shadow-slate-200">
                                            {{ strtoupper(substr($reparation->technicien->prenom, 0, 1)) }}{{ strtoupper(substr($reparation->technicien->nom, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="text-sm font-black text-slate-800">{{ $reparation->technicien->prenom }} {{ $reparation->technicien->nom }} </div>
                                            <div class="text-[10px] text-blue-500 uppercase font-black tracking-widest">Expert Technique</div>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-xs font-bold text-slate-300 italic uppercase">Non assigné</span>
                                @endif
                            </td>

                            <td class="px-8 py-6">
                                <p class="text-sm text-slate-600 font-medium leading-relaxed max-w-xs line-clamp-2 group-hover:line-clamp-none transition-all">
                                    {{ $reparation->objet_reparation }} 
                                </p>
                            </td>

                            <td class="px-8 py-6 text-right">
                                <div class="flex justify-end items-center gap-2 lg:opacity-0 lg:group-hover:opacity-100 transition-all lg:translate-x-4 lg:group-hover:translate-x-0">
                                    <a href="{{ route('reparations.edit', $reparation->id) }}" 
                                       class="w-10 h-10 flex items-center justify-center bg-white text-slate-400 hover:text-amber-600 hover:bg-amber-50 rounded-xl transition-all border border-slate-100 shadow-sm"
                                       title="Modifier">
                                        <i class="fas fa-edit text-xs"></i>
                                    </a>
                                    
                                    <form action="{{ route('reparations.destroy', $reparation->id) }}" method="POST" class="inline">
                                        @csrf 
                                        @method('DELETE')
                                        <button type="submit" 
                                                onclick="return confirm('Supprimer définitivement cette intervention ?');"
                                                class="w-10 h-10 flex items-center justify-center bg-white text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-xl transition-all border border-slate-100 shadow-sm"
                                                title="Supprimer">
                                            <i class="fas fa-trash-alt text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-8 py-32 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="h-24 w-24 bg-slate-50 rounded-full flex items-center justify-center mb-6 text-slate-200">
                                        <i class="fas fa-clipboard-list text-4xl"></i>
                                    </div>
                                    <h3 class="text-xl font-black text-slate-900 uppercase tracking-tighter">Aucune donnée trouvée</h3>
                                    <p class="text-slate-400 text-sm mt-2 font-medium">Affinez vos filtres ou enregistrez une nouvelle intervention.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($reparations->hasPages())
            <div class="px-8 py-6 bg-slate-50/50 border-t border-slate-100">
                {{ $reparations->appends(request()->query())->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection