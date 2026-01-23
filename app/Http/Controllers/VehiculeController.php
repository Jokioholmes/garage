<?php

namespace App\Http\Controllers;

use App\Models\Vehicule;
use App\Http\Requests\VehiculeRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VehiculeController extends Controller
{
    /**
     * Liste globale du parc avec filtres dynamiques
     */
    public function index(Request $request)
    {
        $vehicules = Vehicule::query()
            // Recherche textuelle
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->input('search');
                $q->where(function ($inner) use ($search) {
                    $inner->where('immatriculation', 'like', "%{$search}%")
                          ->orWhere('marque', 'like', "%{$search}%")
                          ->orWhere('modele', 'like', "%{$search}%");
                });
            })
            // Filtre par statut (uniquement 'reparation' ou tout)
            ->when($request->status === 'reparation', fn($q) => $q->where('status', 'reparation'))
            // Eager loading des compteurs pour l'UI
            ->withCount('reparations')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('vehicules.index', compact('vehicules'));
    }

    public function create()
    {
        return view('vehicules.create');
    }

    /**
     * Enregistrement d'une nouvelle unité technique
     */
    public function store(VehiculeRequest $request)
    {
        // On récupère uniquement les données validées (plus sûr que $request->all())
        $vehicule = Vehicule::create($request->validated());

        return redirect()->route('vehicules.index')
            ->with('success', "Le véhicule {$vehicule->immatriculation} a été intégré au parc.");
    }

    /**
     * Vue détaillée : Dossier Technique Complet
     */
    public function show(Vehicule $vehicule)
    {
        // Chargement groupé pour éviter les requêtes en boucle dans la vue
        $vehicule->load([
            'reparations' => fn($q) => $q->latest('date'),
            'reparations.technicien'
        ]);

        return view('vehicules.show', compact('vehicule'));
    }

    public function edit(Vehicule $vehicule)
    {
        return view('vehicules.edit', compact('vehicule'));
    }

    /**
     * Mise à jour de la fiche technique
     */
    public function update(VehiculeRequest $request, Vehicule $vehicule)
    {
        $vehicule->update($request->validated());

        return redirect()->route('vehicules.show', $vehicule)
            ->with('success', 'Fiche technique mise à jour avec succès.');
    }

    /**
     * Retrait définitif du parc
     */
    public function destroy(Vehicule $vehicule)
    {
        // Utilisation d'une transaction car la suppression peut impacter 
        // l'intégrité des données liées (réparations, archives)
        DB::transaction(fn() => $vehicule->delete());

        return redirect()->route('vehicules.index')
            ->with('success', 'L\'unité a été retirée de l\'inventaire actif.');
    }
}