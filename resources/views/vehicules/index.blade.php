@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-4">
        <div>
            <h1 class="text-4xl font-black text-gray-900 tracking-tight">Parc Automobile</h1>
            <p class="text-gray-500 mt-1 font-medium">Gestion et suivi des {{ $vehicules->total() }} véhicules en inventaire.</p>
        </div>
        <a href="{{ route('vehicules.create') }}" 
           class="inline-flex items-center justify-center px-6 py-3.5 bg-blue-600 text-white font-bold rounded-2xl shadow-lg shadow-blue-100 hover:bg-blue-700 hover:-translate-y-1 transition-all">
            <i class="fas fa-plus-circle mr-2"></i> Nouveau Véhicule
        </a>
    </div>

    <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm mb-8 flex flex-wrap gap-4 items-center">
        <div class="relative flex-1 min-w-[300px]">
            <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
            <input type="text" placeholder="Rechercher une plaque, une marque..." 
                   class="w-full pl-11 pr-4 py-2.5 bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-blue-500 transition-all">
        </div>
        <div class="flex gap-2">
            <span class="px-4 py-2 bg-blue-50 text-blue-700 rounded-lg text-sm font-bold">Tous</span>
            <span class="px-4 py-2 hover:bg-gray-50 text-gray-500 rounded-lg text-sm font-bold cursor-pointer transition-colors">En réparation</span>
            <span class="px-4 py-2 hover:bg-gray-50 text-gray-500 rounded-lg text-sm font-bold cursor-pointer transition-colors">Disponibles</span>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($vehicules as $vehicule)
            <div class="group bg-white rounded-3xl border border-gray-100 shadow-sm hover:shadow-2xl hover:shadow-blue-100/50 transition-all duration-500 overflow-hidden">
                <div class="relative h-52 overflow-hidden">
                    <img src="{{ $vehicule->photo ? asset('storage/' . $vehicule->photo) : 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&q=80&w=600' }}" 
                         alt="{{ $vehicule->marque }}" 
                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    
                    <div class="absolute top-4 left-4">
                        <span class="px-3 py-1 bg-white/90 backdrop-blur-md text-gray-900 text-[10px] font-black uppercase rounded-lg shadow-sm">
                            {{ $vehicule->energie ?? 'N/A' }}
                        </span>
                    </div>

                    <div class="absolute bottom-4 left-4">
                        <span class="px-3 py-1.5 bg-yellow-400 text-gray-900 font-mono font-bold text-sm rounded border-2 border-gray-900 shadow-lg">
                            {{ $vehicule->immatriculation }}
                        </span>
                    </div>
                </div>

                <div class="p-6">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h2 class="text-xl font-black text-gray-900 uppercase tracking-tighter">{{ $vehicule->marque }}</h2>
                            <p class="text-gray-500 font-medium">{{ $vehicule->modele }} • {{ $vehicule->annee }}</p>
                        </div>
                        <div class="text-right">
                            <span class="block text-xs font-bold text-gray-400 uppercase">Kilométrage</span>
                            <span class="text-gray-900 font-bold">{{ number_format($vehicule->kilometrage, 0, ',', ' ') }} km</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 pt-4 border-t border-gray-50">
                        <a href="{{ route('vehicules.show', $vehicule) }}" 
                           class="flex-1 inline-flex items-center justify-center px-4 py-2.5 bg-gray-900 text-white text-xs font-bold rounded-xl hover:bg-blue-600 transition-colors">
                            <i class="fas fa-eye mr-2"></i> FICHE DÉTAILLÉE
                        </a>
                        
                        <div class="flex gap-1">
                            <a href="{{ route('vehicules.edit', $vehicule) }}" 
                               class="p-2.5 text-amber-500 hover:bg-amber-50 rounded-xl transition-colors" title="Modifier">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('vehicules.destroy', $vehicule) }}" method="POST" onsubmit="return confirm('Supprimer ce véhicule ?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2.5 text-red-500 hover:bg-red-50 rounded-xl transition-colors" title="Supprimer">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-20 text-center bg-gray-50 rounded-3xl border-2 border-dashed border-gray-200">
                <i class="fas fa-car-side text-5xl text-gray-200 mb-4"></i>
                <h3 class="text-xl font-bold text-gray-900">Le garage est vide</h3>
                <p class="text-gray-500">Commencez par enregistrer votre premier véhicule.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-12">
        {{ $vehicules->links() }}
    </div>
</div>
@endsection