<?php

namespace App\Http\Controllers;

use App\Models\Technicien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TechnicienController extends Controller
{
    /**
     * Liste des techniciens avec performance SQL optimisée
     */
    public function index(Request $request)
    {
        // withCount est parfait ici : il génère une sous-requête SQL efficace
        $techniciens = Technicien::withCount('reparations')
            ->when($request->search, function ($query, $search) {
                $query->where('nom', 'like', "%{$search}%")
                    ->orWhere('prenom', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('techniciens.index', compact('techniciens'));
    }

    public function create()
    {
        return view('techniciens.create');
    }

    /**
     * Store : Sécurisé par Mass Assignment
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'        => 'required|string|max:255',
            'prenom'     => 'required|string|max:255',
            'specialite' => 'nullable|string|max:255'
        ]);

        // Un Senior transforme souvent les données au dernier moment ou via un Mutator dans le modèle
        $validated['nom'] = mb_strtoupper($validated['nom']);

        $technicien = Technicien::create($validated);

        return redirect()->route('techniciens.index')
            ->with('success', "L'expert {$technicien->prenom} {$technicien->nom} a rejoint l'effectif.");
    }

    /**
     * Show : Utilisation du Eager Loading complexe
     */
    public function show(Technicien $technicien)
    {
        // On charge les relations nécessaires en une seule fois
        $technicien->load([
            'reparations' => fn($q) => $q->latest()->limit(10),
            'reparations.vehicule'
        ]);

        // Optionnel : On peut aussi calculer des stats à la volée
        $totalCout = $technicien->reparations()->sum('cout');

        return view('techniciens.show', compact('technicien', 'totalCout'));
    }

    public function edit(Technicien $technicien)
    {
        return view('techniciens.edit', compact('technicien'));
    }

    public function update(Request $request, Technicien $technicien)
    {
        $validated = $request->validate([
            'nom'        => 'required|string|max:255',
            'prenom'     => 'required|string|max:255',
            'specialite' => 'nullable|string|max:255'
        ]);

        $validated['nom'] = mb_strtoupper($validated['nom']);

        $technicien->update($validated);

        return redirect()->route('techniciens.index')
            ->with('success', 'Profil collaborateur mis à jour.');
    }

    /**
     * Destroy : Protection de l'intégrité référentielle
     */
    public function destroy(Technicien $technicien)
    {
        // Un Senior utilise exits() pour la performance (plus rapide que count > 0)
        if ($technicien->reparations()->exists()) {
            return back()->with('error', 'Action impossible : Ce technicien possède un historique d\'interventions.');
        }

        $technicien->delete();

        return redirect()->route('techniciens.index')
            ->with('success', 'Le profil a été retiré de la base.');
    }
   
}
