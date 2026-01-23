@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
        <div class="flex items-center gap-4">
            <a href="{{ route('home') }}" class="w-12 h-12 bg-white shadow-sm border border-gray-100 rounded-2xl flex items-center justify-center text-gray-400 hover:text-blue-600 hover:shadow-md transition-all group">
                <i class="fas fa-home transition-transform group-hover:scale-110"></i>
            </a>
            <div>
                <h1 class="text-3xl font-black text-gray-900 uppercase tracking-tighter leading-none">Techniciens</h1>
                <p class="text-gray-500 font-medium italic text-sm mt-1">Gestion de l'équipe technique de l'atelier.</p>
            </div>
        </div>
        
        <a href="{{ route('techniciens.create') }}" class="px-8 py-4 bg-gray-900 text-white font-black rounded-2xl hover:bg-blue-600 hover:-translate-y-1 transition-all shadow-xl shadow-gray-200 text-sm uppercase tracking-widest">
            <i class="fas fa-plus-circle mr-2"></i> Nouveau Technicien
        </a>
    </div>

    @if($techniciens->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($techniciens as $technicien)
        <div class="bg-white rounded-[2rem] border border-gray-100 shadow-sm p-6 hover:shadow-xl transition-all group">
            <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mb-6 font-black text-xl group-hover:bg-blue-600 group-hover:text-white transition-colors">
                {{ strtoupper(substr($technicien->prenom, 0, 1)) }}{{ strtoupper(substr($technicien->nom, 0, 1)) }}
            </div>

            <div class="mb-6">
                <h3 class="text-lg font-black text-gray-900 leading-tight uppercase">{{ $technicien->prenom }} {{ $technicien->nom }}</h3>
                <p class="text-[10px] font-black text-blue-600 uppercase tracking-widest mt-1">{{ $technicien->specialite ?? 'Mécanicien Général' }}</p>
            </div>

            <div class="space-y-3 mb-8">
                <div class="flex items-center gap-3 text-gray-500">
                    <i class="fas fa-phone text-[10px]"></i>
                    <span class="text-xs font-bold">{{ $technicien->telephone }}</span>
                </div>
                <div class="flex items-center gap-3 text-gray-500">
                    <i class="fas fa-tools text-[10px]"></i>
                    <span class="text-xs font-bold">{{ $technicien->reparations_count ?? 0 }} interventions</span>
                </div>
            </div>

            <div class="flex items-center gap-2 pt-6 border-t border-gray-50">
                <a href="{{ route('techniciens.edit', $technicien) }}" class="flex-1 py-2.5 bg-gray-50 text-gray-400 text-center rounded-xl font-black text-[10px] uppercase hover:bg-amber-50 hover:text-amber-600 transition-all">
                    Modifier
                </a>
                <form action="{{ route('techniciens.destroy', $technicien) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer ce technicien ?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="px-4 py-2.5 bg-gray-50 text-gray-400 rounded-xl hover:bg-red-50 hover:text-red-600 transition-all">
                        <i class="fas fa-trash-alt text-[10px]"></i>
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-12">
        {{ $techniciens->links() }}
    </div>

    @else
    <div class="bg-white rounded-[2.5rem] p-20 text-center border-2 border-dashed border-gray-100">
        <div class="w-20 h-20 bg-gray-50 text-gray-300 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-user-gear text-3xl"></i>
        </div>
        <h3 class="text-xl font-black text-gray-900 mb-2 uppercase tracking-tighter">Aucun technicien</h3>
        <p class="text-gray-400 font-medium mb-8">Votre équipe technique n'est pas encore enregistrée.</p>
        <a href="{{ route('techniciens.create') }}" class="px-8 py-4 bg-blue-600 text-white font-black rounded-2xl hover:bg-gray-900 transition-colors inline-block text-sm uppercase tracking-widest">
            Ajouter un membre
        </a>
    </div>
    @endif
</div>
@endsection