<?php

namespace App\Http\Controllers;

use App\Models\Technicien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TechnicienController extends Controller
{
    public function index()
    {
        // j'utilise withCount pour récupérer le nombre de réparations sans charger tous les objets
        $techniciens = Technicien::withCount('reparations')
            ->latest()
            ->paginate(10);

        return view('techniciens.index', compact('techniciens'));
    }

    public function create()
    {
        return view('techniciens.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|uppercase|max:255', //  pour forcer le nom en majuscule
            'prenom' => 'required|string|max:255',
            'specialite' => 'nullable|string|max:255'
        ]);

        Technicien::create($validated);

        return redirect()->route('techniciens.index')
            ->with('success', "L'expert {$request->prenom} {$request->nom} a rejoint l'équipe.");
    }
    
    public function show(Technicien $technicien)
    {
        // Charger ses 5 dernières interventions avec les véhicules concernés
        $technicien->load(['reparations' => function($query) {
            $query->latest()->limit(5);
        }, 'reparations.vehicule']);

        return view('techniciens.show', compact('technicien'));
    }

    public function edit(Technicien $technicien)
    {
        return view('techniciens.edit', compact('technicien'));
    }

    public function update(Request $request, Technicien $technicien)
    {
        $validated = $request->validate([
            'nom' => 'required|string|uppercase|max:255',
            'prenom' => 'required|string|max:255',
            'specialite' => 'nullable|string|max:255'
        ]);

        $technicien->update($validated);

        return redirect()->route('techniciens.index')
            ->with('success', 'Informations du collaborateur mises à jour.');
    }

    public function destroy(Technicien $technicien)
    {
        //  vérifie si le technicien a des réparations liées
        if ($technicien->reparations()->count() > 0) {
            return redirect()->route('techniciens.index')
                ->with('error', 'Impossible de supprimer un technicien ayant des interventions archivées.');
        }

        $technicien->delete();

        return redirect()->route('techniciens.index')
            ->with('success', 'Le profil a été retiré de l\'effectif.');
    }
}