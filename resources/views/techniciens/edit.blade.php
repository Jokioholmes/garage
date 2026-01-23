@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#F8FAFC] -mt-8 pt-8 pb-12">
    <div class="max-w-6xl mx-auto px-4">
        
        <div class="flex justify-between items-center mb-10">
            <div class="flex items-center gap-5">
                <a href="{{ route('techniciens.index') }}" class="w-12 h-12 bg-white shadow-sm border border-slate-100 rounded-2xl flex items-center justify-center text-slate-400">
                    <i class="fas fa-chevron-left text-xs"></i>
                </a>
                <div>
                    <h1 class="text-3xl font-black text-slate-900 uppercase tracking-tight">{{ $technicien->prenom }} {{ $technicien->nom }}</h1>
                    <span class="text-[10px] font-black text-blue-600 uppercase tracking-widest">Expert en maintenance</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white p-8 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 text-center">
                    <div class="w-24 h-24 bg-slate-900 text-white rounded-[2rem] flex items-center justify-center mx-auto mb-6 text-3xl shadow-2xl">
                        {{ strtoupper(substr($technicien->prenom, 0, 1)) }}{{ strtoupper(substr($technicien->nom, 0, 1)) }}
                    </div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Interventions</p>
                    <div class="text-4xl font-black text-slate-900">{{ $technicien->reparations->count() }}</div>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="bg-white p-10 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 min-h-full">
                    <h3 class="text-xl font-black text-slate-900 uppercase tracking-tighter mb-10">Dernières interventions</h3>
                    
                    <div class="space-y-6">
                        @foreach($technicien->reparations->sortByDesc('date') as $reparation)
                        <div class="flex items-center justify-between p-6 bg-slate-50 rounded-2xl border border-transparent hover:border-blue-100 hover:bg-white hover:shadow-lg transition-all">
                            <div class="flex flex-col">
                                <span class="text-[10px] font-black text-blue-600 uppercase tracking-widest mb-1">{{ $reparation->date->format('d/m/Y') }}</span>
                                <span class="font-bold text-slate-900">{{ $reparation->objet_reparation }}</span>
                                <span class="text-[10px] font-bold text-slate-400 mt-1">Véhicule : {{ $reparation->vehicule->immatriculation }}</span>
                            </div>
                            <i class="fas fa-chevron-right text-slate-200"></i>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection