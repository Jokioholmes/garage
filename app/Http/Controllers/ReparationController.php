<?php

namespace App\Http\Controllers;

use App\Models\Reparation;
use App\Models\Vehicule;
use App\Models\Technicien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReparationController extends Controller
{
    /**
     * Liste des interventions avec moteur de recherche multicritère
     */
    public function index(Request $request)
    {
        // Eager loading pour éviter le problème N+1 (performance SQL)
        $query = Reparation::with(['vehicule', 'technicien']);

        // Recherche intelligente
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('objet_reparation', 'like', "%{$search}%")
                    ->orWhereHas('vehicule', fn($v) => $v->where('immatriculation', 'like', "%{$search}%"))
                    ->orWhereHas(
                        'technicien',
                        fn($t) =>
                        $t->where('nom', 'like', "%{$search}%")
                            ->orWhere('prenom', 'like', "%{$search}%")
                    );
            });
        }

        $reparations = $query->latest('date')->paginate(15)->withQueryString();

        return view('reparations.index', compact('reparations'));
    }

    /**
     * Création d'une nouvelle intervention
     */
    public function store(Request $request)
    {
        // Validation stricte
        $validated = $request->validate([
            'vehicule_id'      => 'required|exists:vehicules,id',
            'technicien_id'    => 'nullable|exists:techniciens,id',
            'date'             => 'required|date',
            'objet_reparation' => 'required|string|max:255',
            'description'      => 'nullable|string',
            'cout'             => 'nullable|numeric|min:0',
        ]);

        // Utilisation d'une transaction pour garantir l'intégrité des données
        try {
            DB::beginTransaction();

            // 1. Création de la réparation
            $reparation = Reparation::create($validated);

            // 2. Mise à jour automatique du statut du véhicule
            $reparation->vehicule->update(['status' => 'reparation']);

            DB::commit();

            return redirect()
                ->route('reparations.index')
                ->with('success', "L'intervention sur {$reparation->vehicule->immatriculation} a été initialisée.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors("Erreur lors de l'enregistrement : " . $e->getMessage())->withInput();
        }
    }

    /**
     * Finalisation d'une intervention (Remise en service)
     */
    public function complete(Reparation $reparation)
    {
        // Logique métier : Une fois réparé, le véhicule redevient disponible
        $reparation->vehicule->update(['status' => 'disponible']);

        return redirect()
            ->route('vehicules.show', $reparation->vehicule_id)
            ->with('success', "Véhicule remis en service avec succès.");
    } // Dans ReparationController.php

    public function edit(Reparation $reparation)
    {
        $vehicules = Vehicule::all();
        $techniciens = Technicien::all();
        return view('reparations.edit', compact('reparation', 'vehicules', 'techniciens'));
    }

    public function update(Request $request, Reparation $reparation)
    {
        $validated = $request->validate([
            'vehicule_id' => 'required|exists:vehicules,id',
            'date' => 'required|date',
            'objet_reparation' => 'required|string',
        ]);

        $reparation->update($validated);
        return redirect()->route('reparations.index')->with('success', 'Intervention mise à jour.');
    }

    public function destroy(Reparation $reparation)
    {
        $reparation->delete();
        return redirect()->route('reparations.index')->with('success', 'Intervention supprimée.');
    }
}
