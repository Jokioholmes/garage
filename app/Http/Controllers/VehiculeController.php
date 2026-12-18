<?php

namespace App\Http\Controllers;

use App\Http\Requests\VehiculeRequest;
use App\Models\Vehicule;
use App\Support\FiltreRecherche;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VehiculeController extends Controller
{
    public function index(Request $request): View
    {
        $recherche = FiltreRecherche::terme($request->input('search'));
        $filtre = $request->input('statut') === 'reparation' ? 'reparation' : '';

        $vehicules = Vehicule::query()
            ->withCount('reparations')
            ->when($recherche !== '', function ($query) use ($recherche) {
                $motif = FiltreRecherche::motif($recherche);
                $query->where(function ($inner) use ($motif) {
                    $inner->where('immatriculation', 'like', $motif)
                        ->orWhere('marque', 'like', $motif)
                        ->orWhere('modele', 'like', $motif);
                });
            })
            ->when($filtre === 'reparation', fn ($query) => $query->where('status', 'reparation'))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $totalParc = Vehicule::count();
        $totalAtelier = Vehicule::enAtelier()->count();

        return view('vehicules.index', [
            'vehicules' => $vehicules,
            'recherche' => $recherche,
            'filtre' => $filtre,
            'totalParc' => $totalParc,
            'totalAtelier' => $totalAtelier,
        ]);
    }

    public function create(): View
    {
        return view('vehicules.create', [
            'vehicule' => new Vehicule,
        ]);
    }

    public function store(VehiculeRequest $request): RedirectResponse
    {
        $attributs = $request->validated();

        if ($request->hasFile('photo')) {
            $attributs['photo'] = $request->file('photo')->store('vehicules', 'public');
        }

        $vehicule = Vehicule::create($attributs);

        return redirect()
            ->route('vehicules.show', $vehicule)
            ->with('success', "Le véhicule {$vehicule->immatriculation} a été ajouté au parc.");
    }

    public function show(Vehicule $vehicule): View
    {
        $vehicule->load([
            'reparations' => fn ($query) => $query->latest('date')->latest('id'),
            'reparations.technicien',
        ]);

        return view('vehicules.show', [
            'vehicule' => $vehicule,
        ]);
    }

    public function edit(Vehicule $vehicule): View
    {
        return view('vehicules.edit', [
            'vehicule' => $vehicule,
        ]);
    }

    public function update(VehiculeRequest $request, Vehicule $vehicule): RedirectResponse
    {
        $attributs = $request->validated();
        $anciennePhoto = $vehicule->photo;

        if ($request->hasFile('photo')) {
            $attributs['photo'] = $request->file('photo')->store('vehicules', 'public');
        }

        $vehicule->update($attributs);

        if ($anciennePhoto && isset($attributs['photo'])) {
            Storage::disk('public')->delete($anciennePhoto);
        }

        return redirect()
            ->route('vehicules.show', $vehicule)
            ->with('success', 'Fiche technique mise à jour.');
    }

    public function destroy(Vehicule $vehicule): RedirectResponse
    {
        $immatriculation = $vehicule->immatriculation;
        $vehicule->update(['active_reparation_id' => null]);
        $vehicule->delete();

        return redirect()
            ->route('vehicules.index')
            ->with('success', "Le véhicule {$immatriculation} a été retiré du parc.");
    }
}
