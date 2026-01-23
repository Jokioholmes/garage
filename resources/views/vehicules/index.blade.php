@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-[#F8FAFC] -mt-8 pt-8 pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-6">
                <div>
                    <h1 class="text-4xl font-black text-gray-900 tracking-tight uppercase">Parc Automobile</h1>
                    <p class="text-slate-500 mt-2 font-medium flex items-center">
                        <span class="w-8 h-[2px] bg-blue-600 mr-3"></span>
                        Suivi opérationnel des unités techniques
                    </p>
                </div>
                <a href="{{ route('vehicules.create') }}"
                    class="inline-flex items-center justify-center px-8 py-4 bg-slate-900 text-white font-black rounded-2xl shadow-xl shadow-slate-200 hover:bg-blue-600 hover:-translate-y-1 transition-all duration-300 uppercase text-[10px] tracking-widest">
                    <i class="fas fa-plus mr-2"></i> Nouveau Véhicule
                </a>
            </div>

            {{-- Filtres --}}
            <form action="{{ route('vehicules.index') }}" method="GET"
                class="bg-white p-4 rounded-[2rem] border border-slate-100 shadow-xl shadow-slate-200/50 mb-10 flex flex-wrap gap-4 items-center">
                <div class="relative flex-1 min-w-[300px] flex gap-3">
                    <div class="relative flex-1">
                        <i class="fas fa-search absolute left-5 top-1/2 -translate-y-1/2 text-slate-300"></i>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Plaque, marque ou modèle..."
                            class="w-full pl-12 pr-4 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 transition-all font-bold text-slate-600 placeholder:text-slate-300">
                    </div>
                    {{-- Bouton Rechercher ajouté --}}
                    <button type="submit"
                        class="px-6 py-4 bg-blue-600 text-white font-black rounded-2xl hover:bg-slate-900 transition-all uppercase text-[10px] tracking-widest shadow-lg shadow-blue-100">
                        Rechercher
                    </button>
                </div>

                <div class="flex gap-2 p-1.5 bg-slate-50 rounded-2xl border border-slate-100">
                    {{-- ... Tes filtres de statut (Tous / En Maintenance) restent ici ... --}}
                </div>
            </form>

            {{-- Grille des Véhicules --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($vehicules as $vehicule)
                    <div
                        class="group bg-white rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-2xl hover:shadow-blue-900/5 transition-all duration-500 overflow-hidden">

                        {{-- Badge Status & Image Icon --}}
                        <div class="relative h-48 bg-slate-900 flex items-center justify-center overflow-hidden">
                            <div class="absolute inset-0 opacity-10 flex items-center justify-center pointer-events-none">
                                <i class="fas {{ $vehicule->type_vehicule ?? 'fa-car' }} text-[12rem] rotate-12"></i>
                            </div>

                            <i
                                class="fas {{ $vehicule->type_vehicule ?? 'fa-car' }} text-6xl text-white group-hover:scale-110 transition-transform duration-500 z-10"></i>

                            <div class="absolute top-6 right-6">
                                @if($vehicule->status === 'reparation')
                                    <span
                                        class="flex items-center gap-2 px-4 py-2 bg-amber-500 text-white text-[9px] font-black rounded-full shadow-xl">
                                        <span class="w-1.5 h-1.5 bg-white rounded-full animate-pulse"></span>
                                        MAINTENANCE
                                    </span>
                                @else
                                    <span class="px-4 py-2 bg-emerald-500 text-white text-[9px] font-black rounded-full shadow-xl">
                                        OPÉRATIONNEL
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="p-8">
                            <div class="flex justify-between items-start mb-6">
                                <div>
                                    <h2 class="text-2xl font-black text-slate-900 uppercase tracking-tighter leading-none">
                                        {{ $vehicule->marque }}</h2>
                                    <p class="text-slate-400 font-bold mt-1 uppercase text-[10px] tracking-widest">
                                        {{ $vehicule->modele }}</p>
                                </div>
                                <div class="text-right">
                                    <span
                                        class="text-blue-600 font-mono font-black text-sm bg-blue-50 border border-blue-100 px-3 py-1.5 rounded-xl uppercase shadow-sm">
                                        {{ $vehicule->immatriculation }}
                                    </span>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4 py-5 border-y border-slate-50">
                                <div class="flex flex-col">
                                    <span
                                        class="text-[9px] font-black text-slate-300 uppercase tracking-widest">Kilométrage</span>
                                    <span
                                        class="font-black text-slate-700 text-sm">{{ number_format($vehicule->kilometrage, 0, ',', ' ') }}
                                        <span class="text-slate-400 font-medium">KM</span></span>
                                </div>
                                <div class="flex flex-col text-right">
                                    <span class="text-[9px] font-black text-slate-300 uppercase tracking-widest">Énergie</span>
                                    <span class="font-black text-slate-700 text-sm uppercase">{{ $vehicule->energie }}</span>
                                </div>
                            </div>

                            {{-- BOUTONS D'ACTION --}}
                            <div class="flex items-center gap-2 mt-8">
                                {{-- Bouton Détails (Principal) --}}
                                <a href="{{ route('vehicules.show', $vehicule->id) }}"
                                    class="flex-1 bg-slate-900 text-white text-center py-4 rounded-2xl font-black text-[10px] uppercase tracking-[0.2em] hover:bg-blue-600 transition-all shadow-lg shadow-slate-200">
                                    <i class="fas fa-eye mr-2"></i> Détails
                                </a>

                                {{-- Bouton Modifier --}}
                                <a href="{{ route('vehicules.edit', $vehicule->id) }}"
                                    class="w-14 h-14 flex items-center justify-center bg-white text-slate-400 rounded-2xl hover:text-amber-500 hover:bg-amber-50 transition-all border border-slate-100 shadow-sm"
                                    title="Modifier">
                                    <i class="fas fa-pen-nib text-sm"></i>
                                </a>

                                {{-- Bouton Supprimer --}}
                                <form action="{{ route('vehicules.destroy', $vehicule->id) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Confirmer la suppression définitive de ce véhicule ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="w-14 h-14 flex items-center justify-center bg-white text-slate-400 rounded-2xl hover:text-red-500 hover:bg-red-50 transition-all border border-slate-100 shadow-sm"
                                        title="Supprimer">
                                        <i class="fas fa-trash-alt text-sm"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-24 bg-white rounded-[3rem] border border-dashed border-slate-200 text-center">
                        <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-car-side text-slate-200 text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-black text-slate-900 uppercase tracking-tight">Le parc est vide</h3>
                        <p class="text-slate-400 mt-2 font-medium">Aucun véhicule ne correspond à votre recherche.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-12 flex justify-center">
                {{ $vehicules->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
@endsection