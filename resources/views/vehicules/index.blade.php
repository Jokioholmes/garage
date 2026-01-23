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

    <form action="{{ route('vehicules.index') }}" method="GET" class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm mb-8 flex flex-wrap gap-4 items-center">
        <div class="relative flex-1 min-w-[300px]">
            <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
            <input type="text" name="search" value="{{ request('search') }}" 
                   placeholder="Rechercher une plaque, une marque..." 
                   class="w-full pl-11 pr-4 py-2.5 bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-blue-500 transition-all font-medium text-sm">
        </div>
        
        <div class="flex gap-2">
            <button type="submit" class="px-6 py-2.5 bg-gray-900 text-white rounded-xl text-sm font-bold hover:bg-blue-600 transition-colors">
                Filtrer
            </button>

            @if(request('search') || request('status'))
                <a href="{{ route('vehicules.index') }}" class="px-4 py-2.5 bg-gray-100 text-gray-500 rounded-xl text-sm font-bold hover:bg-gray-200 transition-colors">
                    Effacer
                </a>
            @endif
        </div>

        <div class="flex gap-2 ml-auto">
            <a href="{{ route('vehicules.index', ['search' => request('search')]) }}" 
               class="px-4 py-2 rounded-lg text-sm font-bold transition-all {{ !request('status') ? 'bg-blue-50 text-blue-700' : 'text-gray-500 hover:bg-gray-50' }}">
                Tous
            </a>
            
            <a href="{{ route('vehicules.index', ['status' => 'reparation', 'search' => request('search')]) }}" 
               class="px-4 py-2 rounded-lg text-sm font-bold transition-all {{ request('status') === 'reparation' ? 'bg-amber-50 text-amber-700' : 'text-gray-500 hover:bg-gray-50' }}">
                En réparation
            </a>
            
            <a href="{{ route('vehicules.index', ['status' => 'disponible', 'search' => request('search')]) }}" 
               class="px-4 py-2 rounded-lg text-sm font-bold transition-all {{ request('status') === 'disponible' ? 'bg-green-50 text-green-700' : 'text-gray-500 hover:bg-gray-50' }}">
                Disponibles
            </a>
        </div>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($vehicules as $vehicule)
            <div class="group bg-white rounded-3xl border border-gray-100 shadow-sm hover:shadow-2xl hover:shadow-blue-100/50 transition-all duration-500 overflow-hidden">
                <div class="relative h-52 overflow-hidden bg-gray-100">
                    @if($vehicule->photo)
                        <img src="{{ asset('storage/' . $vehicule->photo) }}" 
                             alt="{{ $vehicule->marque }}" 
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-gray-50 text-gray-200">
                             <i class="fas fa-car text-6xl"></i>
                        </div>
                    @endif
                    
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
                            <p class="text-gray-500 font-medium">{{ $vehicule->modele }}</p>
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
                <i class="fas fa-search text-5xl text-gray-200 mb-4"></i>
                <h3 class="text-xl font-bold text-gray-900">Aucun véhicule trouvé</h3>
                <p class="text-gray-500">Essayez d'élargir votre recherche ou vos filtres.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-12">
        {{ $vehicules->appends(request()->query())->links() }}
    </div>
</div>
@endsection