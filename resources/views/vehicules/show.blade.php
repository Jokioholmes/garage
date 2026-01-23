@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#F8FAFC] -mt-8 pt-8 pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-6">
            <div class="flex items-center gap-5">
                <a href="{{ route('vehicules.index') }}" 
                   class="w-12 h-12 bg-white shadow-sm border border-slate-100 rounded-2xl flex items-center justify-center text-slate-400 hover:text-blue-600 hover:border-blue-100 transition-all group">
                    <i class="fas fa-chevron-left text-xs group-hover:-translate-x-1 transition-transform"></i>
                </a>

                <div>
                    <nav class="flex text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-1">
                        <a href="{{ route('vehicules.index') }}" class="hover:text-blue-600 transition-colors">Parc Automobile</a>
                        <span class="mx-2 text-slate-300">/</span>
                        <span class="text-slate-900">Dossier Technique</span>
                    </nav>
                    <h1 class="text-3xl font-black text-slate-900 tracking-tight uppercase">{{ $vehicule->immatriculation }}</h1>
                </div>
            </div>
            
            <div class="flex gap-3 w-full md:w-auto">
                <a href="{{ route('vehicules.edit', $vehicule->id) }}" 
                   class="flex-1 md:flex-none px-8 py-4 bg-white text-slate-900 font-black rounded-2xl border border-slate-200 hover:bg-slate-50 transition-all text-center text-[10px] uppercase tracking-widest shadow-sm">
                    <i class="fas fa-sliders-h mr-2 text-blue-500"></i> Configurer l'unité
                </a>
                <button onclick="window.print()" 
                   class="px-6 py-4 bg-slate-900 text-white font-black rounded-2xl hover:bg-blue-600 transition-all shadow-xl shadow-slate-200">
                    <i class="fas fa-print"></i>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            
            <div class="lg:col-span-4 space-y-8">
                
                <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
                    <div class="aspect-[4/3] w-full bg-slate-900 relative flex items-center justify-center overflow-hidden">
                        {{-- Effet de grille technique en arrière-plan --}}
                        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 20px 20px;"></div>
                        
                        <i class="fas {{ $vehicule->type_vehicule ?? 'fa-car' }} text-8xl text-white z-10"></i>
                        
                        <div class="absolute bottom-6 left-6 right-6 flex justify-between items-end z-10">
                            <span class="text-[10px] font-black text-white/40 uppercase tracking-[0.3em]">Unité de parc</span>
                            <span class="text-white font-mono text-xs opacity-50">REF-{{ str_pad($vehicule->id, 5, '0', STR_PAD_LEFT) }}</span>
                        </div>
                    </div>

                    <div class="p-6 {{ $vehicule->status === 'reparation' ? 'bg-amber-500' : 'bg-blue-600' }} transition-colors">
                        <div class="flex justify-between items-center text-white">
                            <span class="text-[10px] font-black uppercase tracking-widest opacity-80">Statut Système</span>
                            <span class="px-3 py-1 bg-white/20 text-[10px] font-black rounded-full uppercase flex items-center gap-2">
                                @if($vehicule->status === 'reparation')
                                    <span class="w-1.5 h-1.5 bg-white rounded-full animate-pulse"></span> Maintenance en cours
                                @else
                                    <i class="fas fa-check-circle"></i> Opérationnel
                                @endif
                            </span>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100">
                    <h3 class="text-[10px] font-black text-slate-900 uppercase tracking-[0.2em] mb-8 flex items-center">
                        <span class="w-8 h-[2px] bg-blue-600 mr-3"></span> Données Constructeur
                    </h3>
                    <div class="space-y-5">
                        @php
                            $specs = [
                                ['Marque', $vehicule->marque, 'tag'],
                                ['Modèle', $vehicule->modele, 'car'],
                                ['Énergie', $vehicule->energie, 'gas-pump'],
                                ['Kilométrage', number_format($vehicule->kilometrage, 0, ',', ' ') . ' km', 'tachometer-alt'],
                                ['Année', $vehicule->annee ?? 'N/A', 'calendar-alt']
                            ];
                        @endphp

                        @foreach($specs as $spec)
                        <div class="flex justify-between items-center border-b border-slate-50 pb-4 last:border-0">
                            <div class="flex items-center text-slate-400">
                                <i class="fas fa-{{ $spec[2] }} w-5 text-[11px]"></i>
                                <span class="text-[10px] font-black uppercase ml-2 tracking-tight">{{ $spec[0] }}</span>
                            </div>
                            <span class="text-slate-900 font-black text-sm uppercase tracking-tighter">{{ $spec[1] }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="lg:col-span-8">
                <div class="bg-white p-10 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 min-h-full">
                    <div class="flex flex-col md:flex-row md:items-center justify-between mb-12 gap-4">
                        <div>
                            <h3 class="text-2xl font-black text-slate-900 uppercase tracking-tighter">Journal d'interventions</h3>
                            <p class="text-slate-400 text-xs font-bold uppercase tracking-widest mt-1">Historique complet de l'unité</p>
                        </div>
                        <div class="flex items-center bg-slate-50 px-5 py-3 rounded-2xl border border-slate-100">
                             <span class="text-blue-600 text-xl font-black mr-3">{{ $vehicule->reparations->count() }}</span>
                             <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest leading-none">Actes<br>Enregistrés</span>
                        </div>
                    </div>

                    <div class="relative">
                        @forelse($vehicule->reparations->sortByDesc('date') as $reparation)
                        <div class="relative pl-12 pb-12 last:pb-0 group">
                            {{-- Ligne verticale --}}
                            @if(!$loop->last)
                                <div class="absolute left-4 top-8 bottom-0 w-[2px] bg-slate-100 group-hover:bg-blue-100 transition-colors"></div>
                            @endif
                            
                            {{-- Indicateur --}}
                            <div class="absolute left-1 top-1 w-6 h-6 bg-white border-4 border-slate-200 rounded-xl z-10 group-hover:border-blue-600 group-hover:rotate-45 transition-all duration-300"></div>
                            
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4">
                                <time class="text-[10px] font-black text-blue-600 uppercase tracking-widest bg-blue-50 px-3 py-1.5 rounded-lg border border-blue-100">
                                    {{ $reparation->date->translatedFormat('d F Y') }}
                                </time>
                                @if($reparation->cout)
                                <span class="text-[10px] font-black text-emerald-600 bg-emerald-50 px-3 py-1.5 rounded-lg border border-emerald-100">
                                    {{ number_format($reparation->cout, 2, ',', ' ') }} €
                                </span>
                                @endif
                            </div>

                            <div class="bg-slate-50/50 p-8 rounded-[2rem] border border-transparent group-hover:border-blue-100 group-hover:bg-white group-hover:shadow-2xl group-hover:shadow-slate-200/50 transition-all duration-500">
                                <h4 class="font-black text-slate-900 mb-3 text-xl uppercase tracking-tight">{{ $reparation->objet_reparation }}</h4>
                                <p class="text-slate-500 text-sm font-medium leading-relaxed">{{ $reparation->description ?? 'Aucun détail complémentaire spécifié.' }}</p>
                                
                                <div class="flex items-center justify-between mt-8 pt-6 border-t border-slate-100">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 rounded-xl bg-slate-900 flex items-center justify-center mr-4 shadow-lg shadow-slate-200 text-white">
                                            <i class="fas fa-user-wrench text-[10px]"></i>
                                        </div>
                                        <div class="flex flex-col">
                                            <span class="text-[9px] font-black uppercase text-slate-400 tracking-widest">Technicien</span>
                                            <span class="text-xs font-black text-slate-900 uppercase">
                                                {{ $reparation->technicien ? $reparation->technicien->prenom . ' ' . $reparation->technicien->nom : 'Intervenant Externe' }}
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <a href="{{ route('reparations.show', $reparation->id) }}" 
                                       class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-slate-400 hover:text-blue-600 hover:shadow-md transition-all border border-slate-100">
                                        <i class="fas fa-arrow-right text-xs"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="flex flex-col items-center justify-center py-20 bg-slate-50/50 rounded-[3rem] border-2 border-dashed border-slate-100 text-center">
                            <div class="w-20 h-20 bg-white rounded-[2rem] shadow-xl shadow-slate-200/50 flex items-center justify-center mb-6 text-emerald-500">
                                <i class="fas fa-shield-alt text-3xl"></i>
                            </div>
                            <h4 class="font-black text-slate-900 uppercase tracking-tighter text-xl">Dossier technique vierge</h4>
                            <p class="text-sm text-slate-400 mt-2 max-w-xs mx-auto font-medium">Aucun incident ou maintenance préventive n'a été enregistré.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection