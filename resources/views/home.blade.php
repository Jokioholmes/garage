@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="relative bg-gradient-to-br from-blue-600 to-blue-800 rounded-[2.5rem] p-8 md:p-16 overflow-hidden mb-12 shadow-2xl shadow-blue-200">
        <div class="relative z-10 max-w-2xl">
            <span class="inline-block px-4 py-1.5 bg-white/20 backdrop-blur-md text-white text-[10px] font-black uppercase rounded-full mb-6 tracking-widest">
                Tableau de Bord Officiel
            </span>
            <h1 class="text-4xl md:text-6xl font-black text-white leading-tight mb-6">
                Gérez votre parc <br> avec expertise.
            </h1>
            <p class="text-blue-100 text-lg font-medium mb-8 leading-relaxed">
                Bienvenue sur l'interface Garage . Suivez l'état technique de vos véhicules et coordonnez vos techniciens en temps réel.
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('vehicules.index') }}" class="px-8 py-4 bg-white text-blue-700 font-black rounded-2xl hover:scale-105 transition-transform shadow-lg">
                    Explorer le parc
                </a>
                <a href="{{ route('reparations.create') }}" class="px-8 py-4 bg-blue-900 text-white font-black rounded-2xl border border-blue-400/30 hover:bg-black transition-colors">
                    Nouvelle intervention
                </a>
            </div>
        </div>
        
        <i class="fas fa-car-side absolute -right-10 -bottom-10 text-[20rem] text-white/10 -rotate-12 pointer-events-none"></i>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        
        <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm hover:shadow-xl transition-shadow group">
            <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                <i class="fas fa-truck-pickup text-2xl"></i>
            </div>
            <div class="text-5xl font-black text-gray-900 mb-1 tracking-tighter">{{ $totalVehicules }}</div>
            <div class="text-xs font-black text-gray-400 uppercase tracking-widest">Véhicules en flotte</div>
            <div class="mt-6 pt-6 border-t border-gray-50">
                <a href="{{ route('vehicules.index') }}" class="text-blue-600 font-bold text-sm hover:underline">Voir la liste →</a>
            </div>
        </div>

        <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm hover:shadow-xl transition-shadow group">
            <div class="w-14 h-14 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-amber-600 group-hover:text-white transition-colors">
                <i class="fas fa-user-wrench text-2xl"></i>
            </div>
            <div class="text-5xl font-black text-gray-900 mb-1 tracking-tighter">{{ $totalTechniciens }}</div>
            <div class="text-xs font-black text-gray-400 uppercase tracking-widest">Experts qualifiés</div>
            <div class="mt-6 pt-6 border-t border-gray-50">
                <a href="{{ route('techniciens.index') }}" class="text-amber-600 font-bold text-sm hover:underline">Gérer l'équipe →</a>
            </div>
        </div>

        <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm hover:shadow-xl transition-shadow group">
            <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                <i class="fas fa-tools text-2xl"></i>
            </div>
            <div class="text-5xl font-black text-gray-900 mb-1 tracking-tighter">{{ $totalReparations }}</div>
            <div class="text-xs font-black text-gray-400 uppercase tracking-widest">Interventions totales</div>
            <div class="mt-6 pt-6 border-t border-gray-50">
                <a href="{{ route('reparations.index') }}" class="text-emerald-600 font-bold text-sm hover:underline">Historique complet →</a>
            </div>
        </div>

    </div>
</div>
@endsection