<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> GARAGE</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800;900&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-900 min-h-screen flex flex-col">

    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between h-20">
                <div class="flex items-center gap-8">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                        <div class="bg-blue-600 p-2 rounded-lg group-hover:rotate-12 transition-transform">
                            <i class="fas fa-car-side text-white"></i>
                        </div>
                        <span class="text-xl font-black tracking-tighter uppercase text-gray-900">
                            GARAGE <span class="text-blue-600">EXPERT</span>
                        </span>
                    </a>

                    <div class="hidden md:flex items-center gap-1 text-sm font-bold">
                        <a href="{{ route('home') }}"
                            class="px-4 py-2 rounded-xl {{ request()->routeIs('home') ? 'bg-blue-50 text-blue-600' : 'text-gray-500 hover:bg-gray-50' }}">
                            Accueil
                        </a>
                        <a href="{{ route('vehicules.index') }}"
                            class="px-4 py-2 rounded-xl {{ request()->routeIs('vehicules.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-500 hover:bg-gray-50' }}">
                            Véhicules
                        </a>
                        <a href="{{ route('techniciens.index') }}"
                            class="px-4 py-2 rounded-xl {{ request()->routeIs('techniciens.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-500 hover:bg-gray-50' }}">
                            Techniciens
                        </a>
                        <a href="{{ route('reparations.index') }}"
                            class="px-4 py-2 rounded-xl {{ request()->routeIs('reparations.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-500 hover:bg-gray-50' }}">
                            Interventions
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 mt-6">
            <div
                class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-r-xl flex justify-between items-center shadow-sm">
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-3"></i>
                    <span class="font-bold">{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-green-500 hover:text-green-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    @endif

    <main class="flex-grow py-12 px-4">
        @yield('content')
    </main>

    <footer class="bg-gray-900 text-white pt-16 pb-8 mt-10">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 mb-12">

                <div>
                    <div class="flex items-center gap-2 mb-6">
                        <i class="fas fa-car-side text-blue-500 text-2xl"></i>
                        <span class="text-xl font-black tracking-tighter uppercase">GARAGE <span
                                class="text-blue-500">EXPERT</span></span>
                    </div>
                    <p class="text-gray-400 text-sm leading-relaxed max-w-xs">
                        Solution complète de gestion technique pour parc automobile. Développée dans le cadre du
                        programme D-CLIC.
                    </p>
                </div>

                <div>
                    <h4 class="text-xs font-black uppercase tracking-widest text-blue-500 mb-6">L'Atelier</h4>
                    <ul class="text-sm text-gray-400 space-y-4">
                        <li><i class="fas fa-map-marker-alt w-6"></i> Lomé, Togo</li>
                        <li><i class="fas fa-phone-alt w-6"></i> (+228) 99209529</li>
                        <li><i class="fas fa-envelope w-6"></i> support@Garageexpertauto.tg</li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs font-black uppercase tracking-widest text-blue-500 mb-6">Partenariat</h4>
                    <div class="bg-gray-800 p-4 rounded-xl border border-gray-700">
                        <p class="text-[10px] text-gray-400 font-bold uppercase mb-1">Programme soutenu par</p>
                        <p class="text-sm font-bold text-white">Organisation Internationale de la Francophonie (OIF)</p>
                    </div>
                </div>
            </div>

            <div class="pt-8 border-t border-gray-800 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-xs font-bold text-gray-500 uppercase tracking-widest">
                    &copy; {{ date('Y') }} D-CLIC Projet  - Par Joel AGBAKPEM tout droit réservés.
                </p>
                <div class="flex gap-6 text-[10px] font-black text-gray-500 uppercase">
                    <a href="#" class="hover:text-blue-500 transition-colors">Politique de confidentialité</a>
                    <a href="#" class="hover:text-blue-500 transition-colors">Support Technique</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Script pour la suppression automatique des notifications après 5 secondes
        setTimeout(() => {
            const alert = document.querySelector('.bg-green-100');
            if (alert) alert.remove();
        }, 5000);
    </script>
</body>

</html>