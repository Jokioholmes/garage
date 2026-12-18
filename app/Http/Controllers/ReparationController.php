<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReparationRequest;
use App\Models\Reparation;
use App\Models\Technicien;
use App\Models\Vehicule;
use App\Support\FiltreRecherche;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReparationController extends Controller
{
    public function index(Request $request): View
    {
        $recherche = FiltreRecherche::terme($request->input('search'));

        $reparations = Reparation::query()
            ->with(['vehicule', 'technicien'])
            ->when($recherche !== '', function ($query) use ($recherche) {
                $motif = FiltreRecherche::motif($recherche);
                $query->where(function ($inner) use ($motif) {
                    $inner->where('objet_reparation', 'like', $motif)
                        ->orWhereHas('vehicule', function ($vehicule) use ($motif) {
                            $vehicule->where('immatriculation', 'like', $motif)
                                ->orWhere('marque', 'like', $motif)
                                ->orWhere('modele', 'like', $motif);
                        })
                        ->orWhereHas('technicien', function ($technicien) use ($motif) {
                            $technicien->where('nom', 'like', $motif)
                                ->orWhere('prenom', 'like', $motif);
                        });
                });
            })
            ->latest('date')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('reparations.index', [
            'reparations' => $reparations,
            'recherche' => $recherche,
            'totalInterventions' => Reparation::count(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('reparations.create', [
            'reparation' => new Reparation(['date' => now()->toDateString()]),
            'vehicules' => Vehicule::orderBy('immatriculation')->get(),
            'techniciens' => Technicien::orderBy('nom')->get(),
            'vehiculeChoisi' => (int) $request->input('vehicule'),
        ]);
    }

    public function store(ReparationRequest $request): RedirectResponse
    {
        $attributs = $request->validated();

        $reparation = DB::transaction(function () use ($attributs) {
            $vehicule = Vehicule::query()->lockForUpdate()->findOrFail($attributs['vehicule_id']);

            if ($vehicule->estEnAtelier() || $vehicule->active_reparation_id !== null) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'vehicule_id' => 'Ce véhicule est déjà en atelier. Terminez son intervention en cours avant d’en créer une autre.',
                ]);
            }

            $reparation = Reparation::create($attributs);
            $vehicule->update([
                'status' => 'reparation',
                'active_reparation_id' => $reparation->id,
            ]);

            return $reparation;
        });

        return redirect()
            ->route('reparations.show', $reparation)
            ->with('success', "L'intervention a été enregistrée. Le véhicule est signalé en atelier.");
    }

    public function show(Reparation $reparation): View
    {
        $reparation->load(['vehicule', 'technicien']);

        return view('reparations.show', [
            'reparation' => $reparation,
        ]);
    }

    public function edit(Reparation $reparation): View
    {
        return view('reparations.edit', [
            'reparation' => $reparation,
            'vehicules' => Vehicule::orderBy('immatriculation')->get(),
            'techniciens' => Technicien::orderBy('nom')->get(),
        ]);
    }

    public function update(ReparationRequest $request, Reparation $reparation): RedirectResponse
    {
        $attributs = $request->validated();
        $ancienneReparationActive = Vehicule::query()
            ->where('active_reparation_id', $reparation->id)
            ->first();

        DB::transaction(function () use ($attributs, $reparation, $ancienneReparationActive) {
            $nouveauVehicule = Vehicule::query()
                ->lockForUpdate()
                ->findOrFail($attributs['vehicule_id']);
            $conserveVehicule = (int) $reparation->vehicule_id === (int) $nouveauVehicule->id;

            if (! $conserveVehicule && $nouveauVehicule->estEnAtelier()) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'vehicule_id' => 'Ce véhicule est déjà en atelier.',
                ]);
            }

            $reparation->update($attributs);

            if ($ancienneReparationActive && ! $conserveVehicule) {
                $ancienneReparationActive->update([
                    'status' => 'disponible',
                    'active_reparation_id' => null,
                ]);
                $nouveauVehicule->update([
                    'status' => 'reparation',
                    'active_reparation_id' => $reparation->id,
                ]);
            }
        });

        return redirect()
            ->route('reparations.show', $reparation)
            ->with('success', "L'intervention a été mise à jour.");
    }

    public function complete(Reparation $reparation): RedirectResponse
    {
        $vehicule = $reparation->vehicule;

        if (! $vehicule) {
            return redirect()->route('reparations.index')
                ->with('error', 'Le véhicule associé à cette intervention n’existe plus.');
        }

        $estTerminee = DB::transaction(function () use ($vehicule, $reparation) {
            $vehicule = Vehicule::query()->lockForUpdate()->findOrFail($vehicule->id);

            if ((int) $vehicule->active_reparation_id !== (int) $reparation->id) {
                return false;
            }

            $vehicule->update([
                'status' => 'disponible',
                'active_reparation_id' => null,
            ]);

            return true;
        });

        if (! $estTerminee) {
            return redirect()->route('reparations.show', $reparation)
                ->with('error', 'Cette intervention ne correspond plus à celle en cours pour ce véhicule.');
        }

        return redirect()
            ->route('vehicules.show', $vehicule)
            ->with('success', "Le véhicule {$vehicule->immatriculation} est de nouveau disponible.");
    }

    public function destroy(Reparation $reparation): RedirectResponse
    {
        DB::transaction(function () use ($reparation) {
            $vehicule = Vehicule::query()
                ->lockForUpdate()
                ->find($reparation->vehicule_id);

            if ($vehicule && (int) $vehicule->active_reparation_id === (int) $reparation->id) {
                $vehicule->update([
                    'status' => 'disponible',
                    'active_reparation_id' => null,
                ]);
            }

            $reparation->delete();
        });

        return redirect()
            ->route('reparations.index')
            ->with('success', "L'intervention a été supprimée.");
    }
}
