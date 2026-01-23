@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#F8FAFC] -mt-8 pt-8 pb-12">
    <div class="max-w-7xl mx-auto px-4">
        
        <div class="flex justify-between items-end mb-10">
            <div>
                <nav class="flex text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-1">
                    <span class="text-slate-900">Ressources Humaines</span>
                </nav>
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Équipe Technique</h1>
            </div>
            <a href="{{ route('techniciens.create') }}" 
               class="px-8 py-4 bg-slate-900 text-white font-black rounded-2xl shadow-xl shadow-slate-200 hover:bg-blue-600 transition-all uppercase text-[10px] tracking-widest">
                <i class="fas fa-plus mr-2"></i> Ajouter un expert
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($techniciens as $technicien)
            <div class="bg-white rounded-[2.5rem] p-8 border border-slate-100 shadow-xl shadow-slate-200/50 group hover:scale-[1.02] transition-all duration-300">
                <div class="flex items-start justify-between mb-6">
                    <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center text-blue-600 border border-slate-100 group-hover:bg-blue-600 group-hover:text-white transition-colors shadow-inner">
                        <i class="fas fa-user-gear text-2xl"></i>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('techniciens.edit', $technicien) }}" class="text-slate-300 hover:text-amber-500 transition-colors">
                            <i class="fas fa-pen text-xs"></i>
                        </a>
                    </div>
                </div>

                <h3 class="text-xl font-black text-slate-900 uppercase tracking-tight mb-1">{{ $technicien->prenom }} {{ $technicien->nom }}</h3>
                <p class="text-[10px] font-black text-blue-600 uppercase tracking-[0.2em] mb-6">Expertise Technique</p>

                <div class="space-y-3 border-t border-slate-50 pt-6">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-black text-slate-400 uppercase">Interventions</span>
                        <span class="px-3 py-1 bg-slate-50 text-slate-900 text-xs font-black rounded-lg border border-slate-100">
                            {{ $technicien->reparations_count ?? 0 }}
                        </span>
                    </div>
                </div>

                <a href="{{ route('techniciens.show', $technicien) }}" 
                   class="mt-8 w-full py-4 bg-slate-50 text-slate-900 font-black rounded-xl text-[10px] uppercase tracking-widest flex items-center justify-center group-hover:bg-slate-900 group-hover:text-white transition-all">
                    Voir le profil technique
                </a>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection