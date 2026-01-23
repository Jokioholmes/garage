<?php

namespace App\Http\Controllers;

use App\Models\Vehicule;
use App\Http\Requests\VehiculeRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class VehiculeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $query = Vehicule::query();

        // Filtre par recherche texte
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('immatriculation', 'like', "%{$search}%")
                    ->orWhere('marque', 'like', "%{$search}%");
            });
        }

        // Filtre par statut (Basé sur la logique des interventions)
        if ($status === 'reparation') {
            // Un véhicule est en réparation s'il a une intervention non terminée (exemple)
            $query->whereHas('reparations', function ($q) {
                $q->whereNull('date_fin'); // Adapte selon tes colonnes
            });
        } elseif ($status === 'disponible') {
            $query->whereDoesntHave('reparations', function ($q) {
                $q->whereNull('date_fin');
            });
        }

        $vehicules = $query->latest()->paginate(12);
        return view('vehicules.index', compact('vehicules'));
    }


    public function create()
    {
        return view('vehicules.create');
    }

    public function store(VehiculeRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('vehicules', 'public');
        }

        Vehicule::create($data);

        return redirect()->route('vehicules.index')
            ->with('success', "Le véhicule {$request->immatriculation} a été ajouté avec succès.");
    }


    public function show(Vehicule $vehicule)
    {
        // Eager loading des réparations et des techniciens pour la performance
        $vehicule->load(['reparations' => function ($query) {
            $query->latest('date');
        }, 'reparations.technicien']);

        return view('vehicules.show', compact('vehicule'));
    }

    public function edit(Vehicule $vehicule)
    {
        return view('vehicules.edit', compact('vehicule'));
    }
    public function update(VehiculeRequest $request, Vehicule $vehicule)
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            // Supprimer l'ancienne photo si elle existe
            if ($vehicule->photo) {
                Storage::disk('public')->delete($vehicule->photo);
            }
            $data['photo'] = $request->file('photo')->store('vehicules', 'public');
        }

        $vehicule->update($data);

        return redirect()->route('vehicules.show', $vehicule)
            ->with('success', 'La fiche du véhicule a été mise à jour.');
    }

    public function destroy(Vehicule $vehicule)
    {
        DB::transaction(function () use ($vehicule) {
            // Supprimer le fichier image physiquement
            if ($vehicule->photo) {
                Storage::disk('public')->delete($vehicule->photo);
            }

            // La suppression des réparations liées est gérée par 
            // le "ON DELETE CASCADE" défini la migration
            $vehicule->delete();
        });

        return redirect()->route('vehicules.index')
            ->with('success', 'Véhicule retiré du parc avec succès.');
    }
}
