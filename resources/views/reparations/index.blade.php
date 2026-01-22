@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Registre des Interventions</h1>
            <p class="text-gray-500 mt-1">Historique complet des réparations et maintenance du garage.</p>
        </div>
        <a href="{{ route('reparations.create') }}" 
           class="inline-flex items-center justify-center px-6 py-3 bg-blue-600 text-white font-bold rounded-xl shadow-lg shadow-blue-100 hover:bg-blue-700 hover:-translate-y-0.5 transition-all">
            <i class="fas fa-plus-circle mr-2"></i> Nouvelle Intervention
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100">
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Date & Timing</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Véhicule</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Technicien</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Détails des travaux</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-400 uppercase tracking-widest">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($reparations as $reparation)
                    <tr class="hover:bg-blue-50/30 transition-colors group">
                        <td class="px-6 py-5">
                            <div class="text-sm font-bold text-gray-900">{{ $reparation->date->format('d M Y') }}</div>
                            @if($reparation->duree_main_oeuvre)
                                <div class="inline-flex items-center mt-1 px-2 py-0.5 rounded text-[10px] font-bold bg-blue-100 text-blue-700 uppercase">
                                    <i class="far fa-clock mr-1"></i>
                                    {{ floor($reparation->duree_main_oeuvre / 60) }}h {{ $reparation->duree_main_oeuvre % 60 }}m
                                </div>
                            @endif
                        </td>

                        <td class="px-6 py-5">
                            <div class="flex flex-col">
                                <span class="text-sm font-mono font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded w-fit mb-1">
                                    {{ $reparation->vehicule->immatriculation }} 
                                </span>
                                <span class="text-xs text-gray-500 font-medium">
                                    {{ $reparation->vehicule->marque }} {{ $reparation->vehicule->modele }}
                                </span>
                            </div>
                        </td>

                        <td class="px-6 py-5">
                            @if($reparation->technicien)
                                <div class="flex items-center">
                                    <div class="h-8 w-8 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 mr-3 text-xs font-bold">
                                        {{ substr($reparation->technicien->prenom, 0, 1) }}{{ substr($reparation->technicien->nom, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-semibold text-gray-800">{{ $reparation->technicien->prenom }} {{ $reparation->technicien->nom }} </div>
                                        <div class="text-[10px] text-gray-400 uppercase tracking-tight">{{ $reparation->technicien->specialite ?? 'Généraliste' }}</div>
                                    </div>
                                </div>
                            @else
                                <span class="text-xs italic text-gray-400">Non assigné</span>
                            @endif
                        </td>

                        <td class="px-6 py-5">
                            <p class="text-sm text-gray-600 leading-relaxed max-w-xs truncate group-hover:whitespace-normal transition-all">
                                {{ $reparation->objet_reparation }} 
                            </p>
                        </td>

                        <td class="px-6 py-5 text-right">
                            <div class="flex justify-end items-center space-x-2">
                                <a href="{{ route('reparations.edit', $reparation) }}" 
                                   class="p-2 text-gray-400 hover:text-amber-500 hover:bg-amber-50 rounded-lg transition-all"
                                   title="Modifier">
                                    <i class="fas fa-edit text-sm"></i>
                                </a>
                                <form action="{{ route('reparations.destroy', $reparation) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" 
                                            onclick="return confirm('Confirmer la suppression définitive ?');"
                                            class="p-2 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-all"
                                            title="Supprimer">
                                        <i class="fas fa-trash-alt text-sm"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-20 text-center">
                            <div class="flex flex-col items-center">
                                <div class="h-16 w-16 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                                    <i class="fas fa-tools text-gray-300 text-2xl"></i>
                                </div>
                                <h3 class="text-gray-900 font-bold">Aucune archive disponible</h3>
                                <p class="text-gray-500 text-sm mt-1">Commencez par enregistrer une nouvelle réparation.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($reparations->hasPages())
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
            {{ $reparations->links() }}
        </div>
        @endif
    </div>
</div>
@endsection