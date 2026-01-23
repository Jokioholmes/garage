@extends('layouts.app')

@section('content')
{{-- On enveloppe tout dans un conteneur avec un fond légèrement grisé pour faire ressortir les cartes --}}
<div class="min-h-screen bg-[#F8FAFC] -mt-8 pt-8 pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-6">
            <div>
                <h1 class="text-4xl font-black text-gray-900 tracking-tight">Parc Automobile</h1>
                <p class="text-slate-500 mt-2 font-medium flex items-center">
                    <span class="w-8 h-[2px] bg-blue-600 mr-3"></span>
                    Gestion et suivi en temps réel des unités
                </p>
            </div>
            <a href="{{ route('vehicules.create') }}" 
               class="inline-flex items-center justify-center px-6 py-4 bg-blue-600 text-white font-bold rounded-2xl shadow-xl shadow-blue-200 hover:bg-blue-700 hover:-translate-y-1 transition-all duration-300">
                <i class="fas fa-plus-circle mr-2"></i> Nouveau Véhicule
            </a>
        </div>

        <form action="{{ route('vehicules.index') }}" method="GET" class="bg-white/80 backdrop-blur-md p-4 rounded-3xl border border-white shadow-xl shadow-slate-200/60 mb-10 flex flex-wrap gap-4 items-center">
            <div class="relative flex-1 min-w-[300px]">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Rechercher une plaque ou marque..." 
                       class="w-full pl-11 pr-4 py-3 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 transition-all font-medium text-slate-600">
            </div>
            
            <div class="flex gap-2 p-1 bg-slate-100 rounded-2xl">
                <a href="{{ route('vehicules.index', ['search' => request('search')]) }}" 
                   class="px-6 py-2 rounded-xl text-sm font-bold transition-all {{ !request('status') ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                    Tous
                </a>
                
                <a href="{{ route('vehicules.index', ['status' => 'reparation', 'search' => request('search')]) }}" 
                   class="px-6 py-2 rounded-xl text-sm font-bold transition-all {{ request('status') === 'reparation' ? 'bg-amber-500 text-white shadow-md' : 'text-slate-500 hover:text-slate-700' }}">
                    <i class="fas fa-tools mr-1 text-xs"></i> En réparation
                </a>
            </div>
        </form>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($vehicules as $vehicule)
                <div class="group bg-white rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-2xl hover:shadow-blue-900/5 transition-all duration-500 overflow-hidden">
                    
                    <div class="relative h-56 bg-slate-200 overflow-hidden">
                        @if($vehicule->photo)
                            <img src="{{ asset('storage/' . $vehicule->photo) }}" 
                                 class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-slate-100 text-slate-300">
                                <i class="fas fa-car-side text-6xl"></i>
                            </div>
                        @endif
                        
                        <div class="absolute top-5 right-5">
                            @if($vehicule->status === 'reparation')
                                <span class="flex items-center gap-1.5 px-4 py-2 bg-amber-500/90 backdrop-blur-sm text-white text-[10px] font-black rounded-full shadow-lg">
                                    <span class="w-1.5 h-1.5 bg-white rounded-full animate-pulse"></span>
                                    MAINTENANCE
                                </span>
                            @else
                                <span class="px-4 py-2 bg-emerald-500/90 backdrop-blur-sm text-white text-[10px] font-black rounded-full shadow-lg">
                                    OPÉRATIONNEL
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="p-8">
                        <div class="flex justify-between items-start mb-6">
                            <div>
                                <h2 class="text-2xl font-black text-slate-900 uppercase tracking-tighter leading-none">{{ $vehicule->marque }}</h2>
                                <p class="text-slate-400 font-bold mt-1 uppercase text-xs tracking-widest">{{ $vehicule->modele }}</p>
                            </div>
                            <div class="text-right">
                                <span class="text-blue-600 font-mono font-black text-lg bg-blue-50 px-3 py-1 rounded-xl">
                                    {{ $vehicule->immatriculation }}
                                </span>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4 py-4 border-t border-slate-50">
                            <div class="flex flex-col">
                                <span class="text-[10px] font-black text-slate-300 uppercase">Kilométrage</span>
                                <span class="font-bold text-slate-700">{{ number_format($vehicule->kilometrage, 0, ',', ' ') }} km</span>
                            </div>
                            <div class="flex flex-col text-right">
                                <span class="text-[10px] font-black text-slate-300 uppercase">Énergie</span>
                                <span class="font-bold text-slate-700 uppercase">{{ $vehicule->energie }}</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 mt-6">
                            <a href="{{ route('vehicules.show', $vehicule) }}" 
                               class="flex-1 bg-slate-900 text-white text-center py-4 rounded-2xl font-bold text-xs uppercase tracking-widest hover:bg-blue-600 transition-colors shadow-lg shadow-slate-200">
                                Consulter Fiche
                            </a>
                            <a href="{{ route('vehicules.edit', $vehicule) }}" 
                               class="w-14 h-14 flex items-center justify-center bg-slate-50 text-slate-400 rounded-2xl hover:text-amber-500 hover:bg-amber-50 transition-all border border-slate-100">
                                <i class="fas fa-edit"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-24 bg-white rounded-[3rem] border border-slate-100 text-center shadow-sm">
                    <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-search text-slate-200 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-black text-slate-900">Aucun véhicule trouvé</h3>
                    <p class="text-slate-400 mt-2 font-medium">Réessayez avec d'autres critères de recherche.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-12">
            {{ $vehicules->appends(request()->query())->links() }}
        </div>
    </div>
</div>
@endsection