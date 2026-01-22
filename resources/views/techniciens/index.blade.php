@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-6">
        <div>
            <h1 class="text-4xl font-black text-gray-900 tracking-tight">L'Équipe Technique</h1>
            <p class="text-gray-500 mt-2 text-lg">Gérez vos experts et suivez leur charge de travail en temps réel.</p>
        </div>
        <a href="{{ route('techniciens.create') }}" 
           class="inline-flex items-center justify-center px-8 py-4 bg-indigo-600 text-white font-bold rounded-2xl shadow-xl shadow-indigo-100 hover:bg-indigo-700 hover:-translate-y-1 transition-all">
            <i class="fas fa-user-plus mr-3"></i> Recruter un expert
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($techniciens as $technicien)
            <div class="group bg-white rounded-3xl border border-gray-100 shadow-sm hover:shadow-2xl hover:shadow-indigo-100/50 transition-all duration-300 overflow-hidden">
                <div class="p-8">
                    <div class="flex justify-between items-start mb-6">
                        <div class="h-16 w-16 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 text-xl font-bold group-hover:scale-110 transition-transform duration-300">
                            {{ strtoupper(substr($technicien->prenom, 0, 1) . substr($technicien->nom, 0, 1)) }}
                        </div>
                        
                        <div class="flex space-x-1 opacity-0 group-hover:opacity-100 transition-opacity">
                            <a href="{{ route('techniciens.edit', $technicien) }}" class="p-2 text-gray-400 hover:text-amber-500 hover:bg-amber-50 rounded-xl transition-colors">
                                <i class="fas fa-edit text-sm"></i>
                            </a>
                            <form action="{{ route('techniciens.destroy', $technicien) }}" method="POST" onsubmit="return confirm('Supprimer ce profil ?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-xl transition-colors">
                                    <i class="fas fa-trash-alt text-sm"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                    <h3 class="text-xl font-bold text-gray-900 group-hover:text-indigo-600 transition-colors">
                        {{ $technicien->prenom }} {{ $technicien->nom }}
                    </h3>
                    
                    <div class="mt-2 mb-6">
                        @if($technicien->specialite)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-50 text-green-700 border border-green-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500 mr-2"></span>
                                {{ $technicien->specialite }}
                            </span>
                        @else
                            <span class="text-xs text-gray-400 italic font-medium">Spécialité non renseignée</span>
                        @endif
                    </div>

                    <div class="pt-6 border-t border-gray-50 flex items-center justify-between text-sm">
                        <div class="flex flex-col">
                            <span class="text-gray-400 text-xs uppercase font-bold tracking-wider">Activité</span>
                            <span class="text-gray-900 font-black text-lg">
                                {{ $technicien->reparations_count ?? $technicien->reparations->count() }}
                                <span class="text-xs font-normal text-gray-500">interventions</span>
                            </span>
                        </div>
                        
                        <div class="h-10 w-10 rounded-full border border-gray-100 flex items-center justify-center text-gray-300 group-hover:border-indigo-500 group-hover:text-indigo-500 transition-all">
                            <i class="fas fa-chevron-right text-xs"></i>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 py-20 bg-gray-50 rounded-3xl border-2 border-dashed border-gray-200 text-center col-span-full">
                <div class="inline-flex items-center justify-center h-20 w-20 rounded-full bg-white shadow-sm mb-4">
                    <i class="fas fa-user-slash text-gray-300 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900">Aucun technicien</h3>
                <p class="text-gray-500 mt-2">Votre garage semble vide. Commencez par ajouter votre premier expert.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-12">
        {{ $techniciens->links() }}
    </div>
</div>
@endsection