@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-6">
        <div class="flex items-center gap-5">
            <div class="bg-blue-600 text-white p-4 rounded-2xl shadow-lg shadow-blue-200">
                <i class="fas fa-car-side text-3xl"></i>
            </div>
            <div>
                <nav class="flex text-[10px] font-black uppercase tracking-widest text-gray-400 mb-1">
                    <a href="{{ route('vehicules.index') }}" class="hover:text-blue-600 transition-colors">Parc</a>
                    <span class="mx-2">/</span>
                    <span class="text-gray-900">Dossier Technique</span>
                </nav>
                <h1 class="text-3xl font-black text-gray-900 tracking-tight">{{ $vehicule->immatriculation }}</h1>
            </div>
        </div>
        
        <div class="flex gap-3 w-full md:w-auto">
            <a href="{{ route('vehicules.edit', $vehicule) }}" 
               class="flex-1 md:flex-none px-6 py-3 bg-amber-100 text-amber-700 font-bold rounded-xl hover:bg-amber-200 transition-all text-center">
                <i class="fas fa-edit mr-2"></i> Modifier
            </a>
            <button onclick="window.print()" 
               class="px-6 py-3 bg-gray-100 text-gray-600 font-bold rounded-xl hover:bg-gray-200 transition-all">
                <i class="fas fa-print"></i>
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <div class="lg:col-span-4 space-y-8">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="aspect-video w-full overflow-hidden">
                    <img src="{{ $vehicule->photo ? asset('storage/' . $vehicule->photo) : asset('images/default-car.png') }}" 
                         class="w-full h-full object-cover">
                </div>
                <div class="p-6 bg-gray-900">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-400 text-xs font-bold uppercase">Statut actuel</span>
                        <span class="px-3 py-1 bg-green-500/20 text-green-400 text-[10px] font-black rounded-full uppercase">Opérationnel</span>
                    </div>
                </div>
            </div>

            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest mb-6 border-b pb-4">Spécifications</h3>
                <div class="space-y-4">
                    @php
                        $specs = [
                            ['Marque', $vehicule->marque, 'tag'],
                            ['Modèle', $vehicule->modele, 'car'],
                            ['Année', $vehicule->annee ?? 'N/A', 'calendar'],
                            ['Kilométrage', number_format($vehicule->kilometrage, 0, ',', ' ') . ' km', 'tachometer-alt'],
                            ['Énergie', ucfirst($vehicule->energie), 'bolt'],
                            ['Transmission', ucfirst($vehicule->boite), 'cog'],
                            ['Carrosserie', ucfirst($vehicule->carrosserie), 'shapes']
                        ];
                    @endphp

                    @foreach($specs as $spec)
                    <div class="flex justify-between items-center group">
                        <div class="flex items-center text-gray-400 group-hover:text-blue-600 transition-colors">
                            <i class="fas fa-{{ $spec[2] }} w-5 text-xs"></i>
                            <span class="text-xs font-bold uppercase ml-2">{{ $spec[0] }}</span>
                        </div>
                        <span class="text-gray-900 font-bold">{{ $spec[1] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="lg:col-span-8">
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 min-h-full">
                <div class="flex justify-between items-center mb-10">
                    <h3 class="text-xl font-black text-gray-900 uppercase tracking-tighter">Historique des interventions</h3>
                    <span class="bg-blue-50 text-blue-600 px-4 py-1 rounded-full text-xs font-black">{{ $vehicule->reparations->count() }} Actes</span>
                </div>

                @if($vehicule->reparations->count() > 0)
                <div class="relative">
                    <div class="absolute left-4 top-0 bottom-0 w-0.5 bg-gray-100"></div>

                    <div class="space-y-12 relative">
                        @foreach($vehicule->reparations as $reparation)
                        <div class="relative pl-12 group">
                            <div class="absolute left-2.5 top-1 w-3.5 h-3.5 bg-white border-4 border-blue-600 rounded-full z-10 group-hover:scale-125 transition-transform"></div>
                            
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-2 mb-2">
                                <time class="text-xs font-black text-blue-600 uppercase tracking-widest">
                                    {{ $reparation->date->translatedFormat('d F Y') }}
                                </time>
                                @if($reparation->duree_main_oeuvre)
                                <span class="text-[10px] font-bold bg-gray-100 text-gray-500 px-2 py-1 rounded-md">
                                    <i class="far fa-clock mr-1"></i> {{ floor($reparation->duree_main_oeuvre / 60) }}h{{ str_pad($reparation->duree_main_oeuvre % 60, 2, '0', STR_PAD_LEFT) }}
                                </span>
                                @endif
                            </div>

                            <div class="bg-gray-50 p-5 rounded-2xl border border-transparent group-hover:border-blue-100 group-hover:bg-white group-hover:shadow-md transition-all">
                                <h4 class="font-bold text-gray-900 mb-2">{{ Str::limit($reparation->objet_reparation, 80) }}</h4>
                                <div class="flex items-center text-xs text-gray-500">
                                    <div class="w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-2">
                                        <i class="fas fa-user-wrench text-[10px]"></i>
                                    </div>
                                    <span>Intervention par <strong class="text-gray-700">{{ $reparation->technicien ? $reparation->technicien->nom_complet : 'Expert non listé' }}</strong></span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @else
                <div class="flex flex-col items-center justify-center py-20 bg-gray-50 rounded-3xl border-2 border-dashed border-gray-200 text-center">
                    <div class="w-16 h-16 bg-white rounded-full shadow-sm flex items-center justify-center mb-4">
                        <i class="fas fa-check text-green-500 text-xl"></i>
                    </div>
                    <h4 class="font-bold text-gray-900">Véhicule Neuf / Sans Incident</h4>
                    <p class="text-sm text-gray-500 max-w-xs mx-auto">Aucune intervention n'a été répertoriée pour ce matricule à ce jour.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection