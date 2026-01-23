@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#F8FAFC] -mt-8 pt-8 pb-12">
    <div class="max-w-3xl mx-auto px-4">
        
        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('techniciens.index') }}" 
               class="w-10 h-10 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-slate-400 hover:text-blue-600 transition-all shadow-sm">
                <i class="fas fa-chevron-left text-xs"></i>
            </a>
            <div>
                <nav class="flex text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-1">
                    <a href="{{ route('techniciens.index') }}" class="hover:text-blue-600">Équipe</a>
                    <span class="mx-2 text-slate-300">/</span>
                    <span class="text-slate-900">Nouvelle Recrue</span>
                </nav>
                <h1 class="text-2xl font-black text-slate-900 tracking-tight">Enregistrer un technicien</h1>
            </div>
        </div>

        <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/50 overflow-hidden">
            
            {{-- Feedback en cas d'erreur de validation --}}
            @if ($errors->any())
                <div class="bg-red-50 p-6 border-b border-red-100">
                    <div class="flex items-center gap-3 text-red-600 mb-2">
                        <i class="fas fa-exclamation-circle text-sm"></i>
                        <span class="text-[10px] font-black uppercase tracking-widest">Erreurs détectées</span>
                    </div>
                    <ul class="list-disc list-inside text-sm text-red-500 font-bold ml-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('techniciens.store') }}" method="POST" class="p-10">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">
                    <div class="space-y-2">
                        <label for="prenom" class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Prénom</label>
                        <input type="text" name="prenom" id="prenom" value="{{ old('prenom') }}" placeholder="Jean" required
                               class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 transition-all placeholder:text-slate-300">
                    </div>

                    <div class="space-y-2">
                        <label for="nom" class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Nom de famille</label>
                        <input type="text" name="nom" id="nom" value="{{ old('nom') }}" placeholder="DUPONT" required
                               class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 uppercase transition-all placeholder:text-slate-300">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-6 border-t border-slate-50 pt-8">
                    <a href="{{ route('techniciens.index') }}" 
                       class="text-sm font-bold text-slate-400 hover:text-slate-600 transition-colors uppercase tracking-widest font-sans">
                        Annuler
                    </a>
                    <button type="submit" 
                            class="px-12 py-4 bg-slate-900 text-white font-black rounded-2xl shadow-xl shadow-slate-200 hover:bg-blue-600 transition-all uppercase text-[10px] tracking-[0.2em]">
                        Créer le profil
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection