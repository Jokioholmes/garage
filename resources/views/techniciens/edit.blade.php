@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <nav class="flex mb-5 text-sm" aria-label="Breadcrumb">
        <ol class="flex items-center space-x-2 text-gray-500">
            <li><a href="{{ route('techniciens.index') }}" class="hover:text-amber-600 transition-colors">Équipe</a></li>
            <li><i class="fas fa-chevron-right text-[10px]"></i></li>
            <li class="text-gray-900 font-medium">Modifier l'expert</li>
        </ol>
    </nav>

    <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
        <div class="bg-amber-500 p-8 text-white">
            <div class="flex items-center space-x-5">
                <div class="h-20 w-20 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center text-3xl font-bold border border-white/30">
                    {{ substr($technicien->prenom, 0, 1) }}{{ substr($technicien->nom, 0, 1) }}
                </div>
                <div>
                    <h1 class="text-2xl font-bold">{{ $technicien->prenom }} {{ $technicien->nom }}</h1>
                    <p class="text-amber-100 italic">{{ $technicien->specialite ?? 'Spécialité non définie' }}</p>
                </div>
            </div>
        </div>

        <form action="{{ route('techniciens.update', $technicien) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="p-8 md:p-12 space-y-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-2">
                        <label for="prenom" class="block text-sm font-bold text-gray-700 tracking-wide uppercase">Prénom</label>
                        <input type="text" id="prenom" name="prenom" value="{{ old('prenom', $technicien->prenom) }}" 
                            class="w-full px-5 py-4 bg-gray-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-amber-500 focus:ring-0 transition-all @error('prenom') border-red-500 @enderror" required>
                        @error('prenom') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="nom" class="block text-sm font-bold text-gray-700 tracking-wide uppercase">Nom</label>
                        <input type="text" id="nom" name="nom" value="{{ old('nom', $technicien->nom) }}" 
                            class="w-full px-5 py-4 bg-gray-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-amber-500 focus:ring-0 transition-all @error('nom') border-red-500 @enderror" required>
                        @error('nom') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="space-y-4">
                    <label class="block text-sm font-bold text-gray-700 tracking-wide uppercase">Mettre à jour la spécialité</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @php
                            $specs = [
                                'Mécanique générale' => 'fa-cog',
                                'Électricité automobile' => 'fa-bolt',
                                'Carrosserie' => 'fa-hammer',
                                'Peinture' => 'fa-fill-drip',
                                'Pneumatique' => 'fa-adjust',
                                'Diagnostic électronique' => 'fa-laptop-code'
                            ];
                        @endphp

                        @foreach($specs as $val => $icon)
                        <label class="relative flex items-center p-4 border-2 border-gray-100 rounded-2xl cursor-pointer hover:border-amber-200 transition-all">
                            <input type="radio" name="specialite" value="{{ $val }}" class="hidden peer" 
                                {{ old('specialite', $technicien->specialite) == $val ? 'checked' : '' }}>
                            
                            <div class="peer-checked:text-amber-600 flex items-center space-x-3">
                                <i class="fas {{ $icon }} text-gray-400 peer-checked:text-amber-500"></i>
                                <span class="text-sm font-semibold text-gray-600 peer-checked:text-gray-900">{{ $val }}</span>
                            </div>
                            
                            <div class="absolute top-4 right-4 h-4 w-4 rounded-full border-2 border-gray-200 peer-checked:border-amber-500 peer-checked:bg-amber-500 flex items-center justify-center transition-all">
                                <div class="h-1.5 w-1.5 rounded-full bg-white"></div>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="px-8 py-6 bg-gray-50 flex items-center justify-between border-t border-gray-100">
                <a href="{{ route('techniciens.index') }}" class="text-sm font-bold text-gray-400 hover:text-gray-600 transition-colors">
                    <i class="fas fa-times mr-2"></i> Abandonner
                </a>
                <button type="submit" class="px-10 py-4 bg-amber-500 text-white font-bold rounded-2xl hover:bg-amber-600 hover:-translate-y-1 shadow-lg shadow-amber-200 transition-all active:scale-95">
                    Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>
</div>
@endsection