@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Nouveau Collaborateur</h1>
                <p class="text-gray-500 text-sm">Ajoutez un expert à votre équipe technique.</p>
            </div>
            <div class="hidden md:flex items-center space-x-2 bg-blue-50 px-4 py-2 rounded-xl">
                <i class="fas fa-users-cog text-blue-600"></i>
                <span class="text-blue-700 font-bold text-sm">Effectif : {{ \App\Models\Technicien::count() }}</span>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
            <form action="{{ route('techniciens.store') }}" method="POST">
                @csrf

                <div class="p-8 md:p-12 space-y-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-2">
                            <label for="prenom" class="block text-sm font-bold text-gray-700 tracking-wide uppercase">Prénom
                                <span class="text-blue-500">*</span></label>
                            <input type="text" id="prenom" name="prenom" value="{{ old('prenom') }}"
                                class="w-full px-5 py-4 bg-gray-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-blue-500 focus:ring-0 transition-all placeholder-gray-400 @error('prenom') border-red-500 bg-red-50 @enderror"
                                placeholder="ex: Jean" required>
                            @error('prenom') <p class="text-red-500 text-xs font-medium">{{ $message }}</p> @enderror
                        </div>

                        <div class="space-y-2">
                            <label for="nom" class="block text-sm font-bold text-gray-700 tracking-wide uppercase">Nom de
                                famille <span class="text-blue-500">*</span></label>
                            <input type="text" id="nom" name="nom" value="{{ old('nom') }}"
                                class="w-full px-5 py-4 bg-gray-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-blue-500 focus:ring-0 transition-all placeholder-gray-400 @error('nom') border-red-500 bg-red-50 @enderror"
                                placeholder="ex: DUPONT" required>
                            @error('nom') <p class="text-red-500 text-xs font-medium">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="space-y-4">
                        <label class="block text-sm font-bold text-gray-700 tracking-wide uppercase">Domaine
                            d'expertise</label>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            @php
                                $specialites = [
                                    'Mécanique' => 'fa-tools',
                                    'Électricité' => 'fa-bolt',
                                    'Carrosserie' => 'fa-car-crash',
                                    'Diagnostic' => 'fa-microchip',
                                    'Peinture' => 'fa-paint-roller',
                                    'Pneumatique' => 'fa-circle-notch'
                                ];
                            @endphp

                            @foreach($specialites as $label => $icon)
                                <label
                                    class="relative flex items-center p-4 bg-gray-50 rounded-2xl cursor-pointer hover:bg-blue-50 transition-colors group">
                                    <input type="radio" name="specialite" value="{{ $label }}" class="<input type=" radio"
                                        name="specialite" value="{{ $label }}" class="peer absolute opacity-0" {{ old('specialite') == $label ? 'checked' : '' }}>

                                    <div class="flex items-center w-full">
                                        <div
                                            class="w-10 h-10 bg-white border-2 border-gray-200 rounded-xl flex items-center justify-center text-gray-400 peer-checked:border-blue-600 peer-checked:text-blue-600 transition-all">
                                            <i class="fas fa-{{ $icon }}"></i>
                                        </div>
                                        <div class="ml-4">
                                            <span
                                                class="block text-sm font-bold text-gray-700 peer-checked:text-blue-700 uppercase tracking-tight">{{ $label }}</span>
                                        </div>
                                        <i
                                            class="fas fa-check-circle ml-auto text-blue-600 opacity-0 peer-checked:opacity-100 transition-opacity"></i>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        @error('specialite')
                            <p class="text-red-500 text-xs mt-2 font-bold">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex items-center justify-between pt-8 border-t border-gray-100">
                    <a href="{{ route('techniciens.index') }}"
                        class="text-sm font-bold text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="fas fa-arrow-left mr-1"></i> Annuler
                    </a>
                    <button type="submit"
                        class="px-10 py-4 bg-gray-900 text-white font-black rounded-2xl shadow-xl hover:bg-blue-600 hover:-translate-y-1 transition-all">
                        VALIDER L'INSCRIPTION
                    </button>
                </div>
            </form>
        </div>
    </div>

    <style>
        input[type="radio"]:focus+div {
            ring: 2px;
            ring-color: #3b82f6;
        }
    </style>
@endsection