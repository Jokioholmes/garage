@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#F8FAFC] -mt-8 pt-8 pb-12">
    <div class="max-w-5xl mx-auto px-4">
        
        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('vehicules.show', $vehicule->id) }}" 
               class="w-10 h-10 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-slate-400 hover:text-blue-600 transition-all shadow-sm">
                <i class="fas fa-chevron-left text-xs"></i>
            </a>
            <div>
                <nav class="flex text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-1">
                    <a href="{{ route('vehicules.index') }}" class="hover:text-blue-600">Parc</a>
                    <span class="mx-2 text-slate-300">/</span>
                    <span class="text-slate-900 uppercase">Configuration</span>
                </nav>
                <h1 class="text-2xl font-black text-slate-900 tracking-tight">Modifier {{ $vehicule->immatriculation }}</h1>
            </div>
        </div>

        <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/50 overflow-hidden">
            
            {{-- Alertes de validation --}}
            @if ($errors->any())
                <div class="bg-red-50 p-6 border-b border-red-100 text-red-500 text-xs font-black uppercase tracking-widest">
                    <i class="fas fa-exclamation-circle mr-2"></i> Erreur lors de la mise à jour
                </div>
            @endif

            <form action="{{ route('vehicules.update', $vehicule->id) }}" method="POST" class="p-8 md:p-12">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-10">
                    
                    <div class="md:col-span-1 flex flex-col items-center">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-4 self-start ml-1">Icône du Parc</label>
                        <div class="w-full aspect-square bg-slate-900 rounded-[2.5rem] flex items-center justify-center text-white shadow-2xl shadow-slate-200 transition-all duration-500">
                            <i id="vehicle-icon" class="fas {{ old('type_vehicule', $vehicule->type_vehicule ?? 'fa-car') }} text-5xl"></i>
                        </div>
                        <p class="text-[9px] font-black text-slate-300 uppercase mt-4 tracking-widest italic">Aperçu en temps réel</p>
                    </div>

                    <div class="md:col-span-3 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Catégorie / Symbole</label>
                            <select name="type_vehicule" id="type_vehicule" onchange="updateIcon(this.value)"
                                    class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 transition-all">
                                <option value="fa-car" {{ old('type_vehicule', $vehicule->type_vehicule) == 'fa-car' ? 'selected' : '' }}>Berline / Citadine</option>
                                <option value="fa-truck-pickup" {{ old('type_vehicule', $vehicule->type_vehicule) == 'fa-truck-pickup' ? 'selected' : '' }}>Utilitaire / Pickup</option>
                                <option value="fa-shuttle-van" {{ old('type_vehicule', $vehicule->type_vehicule) == 'fa-shuttle-van' ? 'selected' : '' }}>Fourgon / Van</option>
                                <option value="fa-motorcycle" {{ old('type_vehicule', $vehicule->type_vehicule) == 'fa-motorcycle' ? 'selected' : '' }}>Moto / Scooter</option>
                                <option value="fa-truck" {{ old('type_vehicule', $vehicule->type_vehicule) == 'fa-truck' ? 'selected' : '' }}>Poids Lourd</option>
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Immatriculation</label>
                            <input type="text" name="immatriculation" value="{{ old('immatriculation', $vehicule->immatriculation) }}" required
                                   class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 uppercase transition-all">
                        </div>

                        <div class="space-y-2">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Marque</label>
                            <input type="text" name="marque" value="{{ old('marque', $vehicule->marque) }}" required
                                   class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 transition-all">
                        </div>

                        <div class="space-y-2">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Modèle</label>
                            <input type="text" name="modele" value="{{ old('modele', $vehicule->modele) }}" required
                                   class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 transition-all">
                        </div>

                        <div class="space-y-2">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Statut Opérationnel</label>
                            <select name="status" class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 transition-all">
                                <option value="disponible" {{ old('status', $vehicule->status) == 'disponible' ? 'selected' : '' }}>Disponible</option>
                                <option value="reparation" {{ old('status', $vehicule->status) == 'reparation' ? 'selected' : '' }}>En Maintenance</option>
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Kilométrage</label>
                            <input type="number" name="kilometrage" value="{{ old('kilometrage', $vehicule->kilometrage) }}"
                                   class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 transition-all">
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-6 border-t border-slate-50 pt-8">
                    <a href="{{ route('vehicules.show', $vehicule->id) }}" 
                       class="text-xs font-black text-slate-400 hover:text-slate-600 transition-colors uppercase tracking-widest">
                        Abandonner
                    </a>
                    <button type="submit" 
                            class="px-12 py-4 bg-blue-600 text-white font-black rounded-2xl shadow-xl shadow-blue-100 hover:bg-slate-900 hover:-translate-y-1 transition-all uppercase text-[10px] tracking-[0.2em]">
                        Mettre à jour l'unité
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function updateIcon(iconClass) {
        const iconElement = document.getElementById('vehicle-icon');
        iconElement.className = 'fas ' + iconClass + ' text-5xl';
    }
</script>
@endsection