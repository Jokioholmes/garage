<?php

namespace App\Http\Controllers;

use App\Http\Requests\TechnicienRequest;
use App\Models\Technicien;
use App\Support\FiltreRecherche;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TechnicienController extends Controller
{
    public function index(Request $request): View
    {
        $recherche = FiltreRecherche::terme($request->input('search'));

        $techniciens = Technicien::query()
            ->withCount('reparations')
            ->when($recherche !== '', function ($query) use ($recherche) {
                $motif = FiltreRecherche::motif($recherche);
                $query->where(function ($inner) use ($motif) {
                    $inner->where('nom', 'like', $motif)
                        ->orWhere('prenom', 'like', $motif)
                        ->orWhere('specialite', 'like', $motif);
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('techniciens.index', [
            'techniciens' => $techniciens,
            'recherche' => $recherche,
            'totalTechniciens' => Technicien::count(),
        ]);
    }

    public function create(): View
    {
        return view('techniciens.create', [
            'technicien' => new Technicien,
        ]);
    }

    public function store(TechnicienRequest $request): RedirectResponse
    {
        $technicien = Technicien::create($request->validated());

        return redirect()
            ->route('techniciens.index')
            ->with('success', "{$technicien->nom_complet} a rejoint l'équipe.");
    }

    public function show(Technicien $technicien): View
    {
        $technicien->load([
            'reparations' => fn ($query) => $query->latest('date')->latest('id'),
            'reparations.vehicule',
        ]);

        return view('techniciens.show', [
            'technicien' => $technicien,
        ]);
    }

    public function edit(Technicien $technicien): View
    {
        return view('techniciens.edit', [
            'technicien' => $technicien,
        ]);
    }

    public function update(TechnicienRequest $request, Technicien $technicien): RedirectResponse
    {
        $technicien->update($request->validated());

        return redirect()
            ->route('techniciens.show', $technicien)
            ->with('success', 'Profil du technicien mis à jour.');
    }

    public function destroy(Technicien $technicien): RedirectResponse
    {
        if ($technicien->reparations()->exists()) {
            return back()->with(
                'error',
                "Suppression impossible : {$technicien->nom_complet} possède un historique d'interventions."
            );
        }

        $nom = $technicien->nom_complet;
        $technicien->delete();

        return redirect()
            ->route('techniciens.index')
            ->with('success', "{$nom} a été retiré de l'équipe.");
    }
}
