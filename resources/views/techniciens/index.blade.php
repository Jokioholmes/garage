@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#F8FAFC] -mt-8 pt-8 pb-12">
    <div class="max-w-7xl mx-auto px-4">
        
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-10 gap-6">
            <div>
                <nav class="flex text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-1">
                    <span class="text-slate-900">Ressources Humaines</span>
                </nav>
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Équipe Technique</h1>
            </div>
            <a href="{{ route('techniciens.create') }}" 
               class="px-8 py-4 bg-slate-900 text-white font-black rounded-2xl shadow-xl shadow-slate-200 hover:bg-blue-600 hover:-translate-y-1 transition-all uppercase text-[10px] tracking-widest">
                <i class="fas fa-plus mr-2 text-[8px]"></i> Ajouter un expert
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($techniciens as $technicien)
            <div class="bg-white rounded-[2.5rem] p-8 border border-slate-100 shadow-xl shadow-slate-200/50 group hover:scale-[1.02] transition-all duration-300 relative overflow-hidden">
                
                <div class="flex items-start justify-between mb-6">
                    <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center text-blue-600 border border-slate-100 group-hover:bg-blue-600 group-hover:text-white transition-all duration-500 shadow-inner font-black text-xl">
                        {{ strtoupper(substr($technicien->prenom, 0, 1)) }}{{ strtoupper(substr($technicien->nom, 0, 1)) }}
                    </div>
                    
                    <div class="flex gap-2">
                        <a href="{{ route('techniciens.edit', $technicien->id) }}" 
                           class="w-8 h-8 flex items-center justify-center rounded-lg bg-slate-50 text-slate-400 hover:text-amber-500 hover:bg-amber-50 transition-all border border-slate-100"
                           title="Modifier">
                            <i class="fas fa-pen text-[10px]"></i>
                        </a>
                        <form action="{{ route('techniciens.destroy', $technicien->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    onclick="return confirm('Supprimer ce technicien et son historique ?');"
                                    class="w-8 h-8 flex items-center justify-center rounded-lg bg-slate-50 text-slate-400 hover:text-red-500 hover:bg-red-50 transition-all border border-slate-100"
                                    title="Supprimer">
                                <i class="fas fa-trash text-[10px]"></i>
                            </button>
                        </form>
                    </div>
                </div>

                <h3 class="text-xl font-black text-slate-900 uppercase tracking-tight mb-1 truncate">
                    {{ $technicien->prenom }} {{ $technicien->nom }}
                </h3>
                <p class="text-[10px] font-black text-blue-600 uppercase tracking-[0.2em] mb-6 flex items-center">
                    <span class="w-2 h-2 bg-blue-600 rounded-full animate-pulse mr-2"></span>
                    Expertise Technique
                </p>

                <div class="space-y-3 border-t border-slate-50 pt-6">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-tighter">Volume Interventions</span>
                        <span class="px-3 py-1 bg-slate-50 text-slate-900 text-xs font-black rounded-lg border border-slate-100">
                            {{ $technicien->reparations_count ?? $technicien->reparations->count() }}
                        </span>
                    </div>
                </div>

                <a href="{{ route('techniciens.show', $technicien->id) }}" 
                   class="mt-8 w-full py-4 bg-slate-50 text-slate-900 font-black rounded-xl text-[10px] uppercase tracking-widest flex items-center justify-center group-hover:bg-slate-900 group-hover:text-white transition-all shadow-sm">
                    Voir le dossier complet
                </a>
            </div>
            @empty
            <div class="col-span-full py-20 bg-white rounded-[2.5rem] border border-dashed border-slate-200 flex flex-col items-center justify-center text-center">
                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center text-slate-200 mb-4">
                    <i class="fas fa-users-slash text-3xl"></i>
                </div>
                <h3 class="text-lg font-black text-slate-900 uppercase">Aucun expert enregistré</h3>
                <p class="text-slate-400 text-sm mt-1">Commencez par ajouter votre premier technicien.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection