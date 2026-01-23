<?php

namespace App\Http\Controllers;

use App\Models\Reparation;
use App\Models\Vehicule;
use Illuminate\Http\Request;

class ReparationController extends Controller
{
    public function index(Request $request)
    {
        // On charge les relations pour éviter les erreurs et optimiser SQL
        $query = Reparation::with(['vehicule', 'technicien']);

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('objet_reparation', 'like', "%{$search}%")
                    // Chercher via la plaque du véhicule lié
                    ->orWhereHas('vehicule', function ($v) use ($search) {
                        $v->where('immatriculation', 'like', "%{$search}%");
                    })
                    // Chercher via le nom du technicien lié
                    ->orWhereHas('technicien', function ($t) use ($search) {
                        $t->where('nom', 'like', "%{$search}%")
                            ->orWhere('prenom', 'like', "%{$search}%");
                    });
            });
        }

        $reparations = $query->latest()->paginate(15);
        return view('reparations.index', compact('reparations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicule_id' => 'required|exists:vehicules,id',
            'date' => 'required|date',
            'objet_reparation' => 'required|string',
        ]);

        $reparation = Reparation::create($request->all());

        // AUTOMATISATION : Quand on crée une réparation, le véhicule change de statut
        $vehicule = Vehicule::find($request->vehicule_id);
        $vehicule->update(['status' => 'reparation']);

        return redirect()->route('reparations.index')->with('success', 'Intervention enregistrée et véhicule marqué "En réparation".');
    }
}
