<?php

namespace App\Http\Controllers;

use App\Models\Reparation;
use App\Models\Technicien;
use App\Models\Vehicule;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $vehiculesEnAtelier = Vehicule::enAtelier()
            ->withCount('reparations')
            ->orderBy('immatriculation')
            ->get();

        $dernieresInterventions = Reparation::with(['vehicule', 'technicien'])
            ->latest('date')
            ->latest('id')
            ->limit(5)
            ->get();

        $technicienActif = Technicien::withCount('reparations')
            ->orderByDesc('reparations_count')
            ->orderBy('nom')
            ->first();

        return view('home', [
            'totalVehicules' => Vehicule::count(),
            'vehiculesEnAtelier' => $vehiculesEnAtelier->count(),
            'totalTechniciens' => Technicien::count(),
            'totalInterventions' => Reparation::count(),
            'dureeTotale' => (int) Reparation::sum('duree_main_oeuvre'),
            'vehiculesAtelier' => $vehiculesEnAtelier->take(6),
            'dernieresInterventions' => $dernieresInterventions,
            'technicienActif' => $technicienActif,
        ]);
    }
}
