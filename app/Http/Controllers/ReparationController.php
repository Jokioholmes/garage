<?php

namespace App\Http\Controllers;

use App\Models\Reparation;
use App\Models\Vehicule;
use App\Models\Technicien;
use Illuminate\Http\Request;

class ReparationController extends Controller
{
        public function index()
    {
        $reparations = Reparation::with(['vehicule', 'technicien'])
            ->latest('date')
            ->paginate(15);

        return view('reparations.index', compact('reparations'));
    }
    public function create()
    {
        $vehicules = Vehicule::orderBy('immatriculation')->get();
        $techniciens = Technicien::orderBy('nom')->get();
        
        return view('reparations.create', compact('vehicules', 'techniciens'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicule_id' => 'required|exists:vehicules,id',
            'technicien_id' => 'required|exists:techniciens,id',
            'date' => 'required|date',
            'duree_main_oeuvre' => 'nullable|integer|min:1',
            'objet_reparation' => 'required|string|min:5',
        ]);

        Reparation::create($validated);

        return redirect()->route('reparations.index')
            ->with('success', 'L\'intervention technique a été enregistrée.');
    }

    public function show(Reparation $reparation)
    {
        return view('reparations.show', compact('reparation'));
    }

    public function edit(Reparation $reparation)
    {
        $vehicules = Vehicule::orderBy('immatriculation')->get();
        $techniciens = Technicien::orderBy('nom')->get();
        
        return view('reparations.edit', compact('reparation', 'vehicules', 'techniciens'));
    }

    public function update(Request $request, Reparation $reparation)
    {
        $validated = $request->validate([
            'vehicule_id' => 'required|exists:vehicules,id',
            'technicien_id' => 'required|exists:techniciens,id',
            'date' => 'required|date',
            'duree_main_oeuvre' => 'nullable|integer|min:1',
            'objet_reparation' => 'required|string|min:5',
        ]);

        $reparation->update($validated);

        return redirect()->route('reparations.index')
            ->with('success', 'L\'intervention a été mise à jour.');
    }

    public function destroy(Reparation $reparation)
    {
        $reparation->delete();

        return redirect()->route('reparations.index')
            ->with('success', 'L\'intervention a été supprimée.');
    }
}