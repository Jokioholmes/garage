@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-6">
        <div class="flex items-center gap-5">
            <a href="{{ route('vehicules.index') }}" 
               class="w-12 h-12 bg-white shadow-sm border border-gray-100 rounded-2xl flex items-center justify-center text-gray-400 hover:text-blue-600 hover:border-blue-100 transition-all group">
                <i class="fas fa-chevron-left text-xs group-hover:-translate-x-1 transition-transform"></i>
            </a>

            <div>
                <nav class="flex text-[10px] font-black uppercase tracking-widest text-gray-400 mb-1">
                    <a href="{{ route('vehicules.index') }}" class="hover:text-blue-600 transition-colors">Parc Automobile</a>
                    <span class="mx-2">/</span>
                    <span class="text-gray-900">Dossier Technique</span>
                </nav>
                <h1 class="text-3xl font-black text-gray-900 tracking-tight uppercase">{{ $vehicule->immatriculation }}</h1>
            </div>
        </div>
        
        <div class="flex gap-3 w-full md:w-auto">
            <a href="{{ route('vehicules.edit', $vehicule) }}" 
               class="flex-1 md:flex-none px-6 py-3 bg-amber-100 text-amber-700 font-bold rounded-xl hover:bg-amber-200 transition-all text-center text-sm uppercase tracking-wide">
                <i class="fas fa-edit mr-2 text-xs"></i> Modifier
            </a>
            <button onclick="window.print()" 
               class="px-5 py-3 bg-gray-900 text-white font-bold rounded-xl hover:bg-blue-600 transition-all shadow-lg shadow-gray-200">
                <i class="fas fa-print"></i>
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <div class="lg:col-span-4 space-y-8">
            <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
                <div class="aspect-video w-full overflow-hidden bg-gray-50 flex items-center justify-center">
                    @if($vehicule->photo)
                        <img src="{{ asset('storage/' . $vehicule->photo) }}" 
                             class="w-full h-full object-cover">
                    @else
                        <i class="fas fa-car text-6xl text-gray-200"></i>
                    @endif
                </div>
                <div class="p-6 bg-gray-900">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-400 text-[10px] font-black uppercase tracking-widest">Statut machine</span>
                        <span class="px-3 py-1 bg-green-500/20 text-green-400 text-[10px] font-black rounded-full uppercase">Opérationnel</span>
                    </div>
                </div>
            </div>

            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100">
                <h3 class="text-xs font-black text-gray-900 uppercase tracking-[0.2em] mb-8 flex items-center">
                    <span class="w-8 h-[2px] bg-blue-600 mr-3"></span> Spécifications
                </h3>
                <div class="space-y-5">
                    @php
                        $specs = [
                            ['Marque', $vehicule->marque, 'tag'],
                            ['Modèle', $vehicule->modele, 'car'],
                            ['Année', $vehicule->annee ?? 'N/A', 'calendar'],
                            ['Kilométrage', number_format($vehicule->kilometrage, 0, ',', ' ') . ' km', 'tachometer-alt'],
                            ['Énergie', ucfirst($vehicule->energie), 'bolt'],
                            ['Boîte', ucfirst($vehicule->boite), 'cog']
                        ];
                    @endphp

                    @foreach($specs as $spec)
                    <div class="flex justify-between items-center group/item border-b border-gray-50 pb-3 last:border-0">
                        <div class="flex items-center text-gray-400 group-hover/item:text-blue-600 transition-colors">
                            <i class="fas fa-{{ $spec[2] }} w-5 text-[10px]"></i>
                            <span class="text-[10px] font-black uppercase ml-2 tracking-tighter">{{ $spec[0] }}</span>
                        </div>
                        <span class="text-gray-900 font-black text-sm">{{ $spec[1] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="lg:col-span-8">
            <div class="bg-white p-10 rounded-[2.5rem] shadow-sm border border-gray-100 min-h-full">
                <div class="flex justify-between items-center mb-12">
                    <h3 class="text-2xl font-black text-gray-900 uppercase tracking-tighter">Historique Maintenance</h3>
                    <div class="flex items-center">
                         <span class="bg-blue-600 text-white w-8 h-8 flex items-center justify-center rounded-lg text-xs font-black mr-2 shadow-md shadow-blue-100">{{ $vehicule->reparations->count() }}</span>
                         <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Interventions</span>
                    </div>
                </div>

                @forelse($vehicule->reparations->sortByDesc('date') as $reparation)
                <div class="relative pl-12 pb-12 last:pb-0 group">
                    @if(!$loop->last)
                        <div class="absolute left-4 top-8 bottom-0 w-[2px] bg-gray-100 group-hover:bg-blue-100 transition-colors"></div>
                    @endif
                    
                    <div class="absolute left-1.5 top-1 w-5 h-5 bg-white border-4 border-gray-200 rounded-full z-10 group-hover:border-blue-600 group-hover:scale-110 transition-all"></div>
                    
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-2 mb-3">
                        <time class="text-xs font-black text-blue-600 uppercase tracking-widest bg-blue-50 px-3 py-1 rounded-full">
                            {{ $reparation->date->translatedFormat('d F Y') }}
                        </time>
                        @if($reparation->duree_main_oeuvre)
                        <span class="text-[10px] font-black text-gray-400 uppercase bg-gray-50 px-2 py-1 rounded-md border border-gray-100">
                            <i class="far fa-clock mr-1"></i> {{ floor($reparation->duree_main_oeuvre / 60) }}h{{ str_pad($reparation->duree_main_oeuvre % 60, 2, '0', STR_PAD_LEFT) }}
                        </span>
                        @endif
                    </div>

                    <div class="bg-gray-50 p-6 rounded-[2rem] border border-transparent group-hover:border-blue-100 group-hover:bg-white group-hover:shadow-xl group-hover:shadow-blue-500/5 transition-all duration-300">
                        <h4 class="font-black text-gray-900 mb-3 text-lg leading-tight uppercase tracking-tight">{{ $reparation->objet_reparation }}</h4>
                        
                        <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-100">
                            <div class="flex items-center">
                                <div class="w-8 h-8 rounded-xl bg-white shadow-sm flex items-center justify-center mr-3 border border-gray-100">
                                    <i class="fas fa-user-wrench text-blue-600 text-xs"></i>
                                </div>
                                <span class="text-[10px] font-black uppercase text-gray-400 tracking-widest">Technicien : <strong class="text-gray-900 ml-1">{{ $reparation->technicien ? $reparation->technicien->nom : 'Expert Externe' }}</strong></span>
                            </div>
                            
                            <a href="{{ route('reparations.edit', $reparation) }}" class="text-[10px] font-black uppercase text-blue-600 hover:text-gray-900 transition-colors">
                                Détails <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="flex flex-col items-center justify-center py-24 bg-gray-50 rounded-[3rem] border-2 border-dashed border-gray-100 text-center">
                    <div class="w-20 h-20 bg-white rounded-full shadow-sm flex items-center justify-center mb-6 text-green-500">
                        <i class="fas fa-shield-alt text-3xl"></i>
                    </div>
                    <h4 class="font-black text-gray-900 uppercase tracking-tighter text-xl">Véhicule en parfait état</h4>
                    <p class="text-sm text-gray-500 mt-2 max-w-xs mx-auto font-medium">Aucune intervention technique n'est enregistrée dans le dossier de ce véhicule.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection