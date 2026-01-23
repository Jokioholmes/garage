@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#F8FAFC] -mt-8 pt-8 pb-12">
    <div class="max-w-4xl mx-auto px-4">
        
        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('techniciens.index') }}" 
               class="w-10 h-10 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-slate-400 hover:text-blue-600 transition-all shadow-sm">
                <i class="fas fa-chevron-left text-xs"></i>
            </a>
            <div>
                <nav class="flex text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-1">
                    <a href="{{ route('techniciens.index') }}" class="hover:text-blue-600">Équipe</a>
                    <span class="mx-2 text-slate-300">/</span>
                    <span class="text-slate-900">Mise à jour Profil</span>
                </nav>
                <h1 class="text-2xl font-black text-slate-900 tracking-tight uppercase">Éditer Collaborateur</h1>
            </div>
        </div>

        <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/50 overflow-hidden">
            
            {{-- Affichage des erreurs de validation (Crucial pour le débug sur Render) --}}
            @if ($errors->any())
                <div class="bg-red-50 p-6 border-b border-red-100">
                    <div class="flex items-center gap-3 text-red-600 mb-2">
                        <i class="fas fa-exclamation-circle"></i>
                        <span class="text-xs font-black uppercase tracking-widest">Erreurs de saisie</span>
                    </div>
                    <ul class="list-disc list-inside text-sm text-red-500 font-bold">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('techniciens.update', $technicien->id) }}" method="POST" class="p-8 md:p-12">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Prénom</label>
                        <input type="text" name="prenom" value="{{ old('prenom', $technicien->prenom) }}" required
                               class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 transition-all">
                    </div>

                    <div class="space-y-2">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Nom de famille</label>
                        <input type="text" name="nom" value="{{ old('nom', $technicien->nom) }}" required
                               class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 transition-all">
                    </div>
                </div>

                <div class="space-y-2 mb-10">
                    <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Spécialité / Expertise</label>
                    <input type="text" name="specialite" value="{{ old('specialite', $technicien->specialite) }}" 
                           placeholder="Ex: Diagnostic électronique, Mécanique lourde..."
                           class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 transition-all">
                </div>

                <div class="flex items-center justify-end gap-6 border-t border-slate-50 pt-8">
                    <a href="{{ route('techniciens.index') }}" class="text-sm font-bold text-slate-400 hover:text-slate-600 transition-colors uppercase tracking-widest">Annuler</a>
                    <button type="submit" 
                            class="px-10 py-4 bg-slate-900 text-white font-black rounded-2xl shadow-xl shadow-slate-200 hover:bg-blue-600 transition-all uppercase text-[10px] tracking-[0.2em]">
                        Sauvegarder les modifications
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection