@php
    $enEdition = $reparation->exists;
    $action = $enEdition ? route('reparations.update', $reparation) : route('reparations.store');
    $method = $enEdition ? 'PUT' : 'POST';
    $vehiculeSelectionne = old('vehicule_id', $reparation->vehicule_id ?? ($vehiculeChoisi ?? ''));
    $dateValeur = old('date', $reparation->date?->toDateString() ?? now()->toDateString());
@endphp

<form action="{{ $action }}" method="POST" class="panel p-5 sm:p-7" novalidate>
    @csrf
    @method($method)

    @if ($errors->any())
        <div class="mb-6 rounded-[4px] border border-[color:var(--danger)] bg-[color:var(--danger-soft)] px-4 py-3 text-sm text-[color:var(--danger)]" role="alert">
            <p class="font-semibold">Le formulaire contient des erreurs.</p>
            <ul class="mt-2 list-inside list-disc space-y-1">
                @foreach ($errors->all() as $erreur)
                    <li>{{ $erreur }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="vehicule_id" class="field-label">Véhicule</label>
            <select id="vehicule_id" name="vehicule_id" class="select" required aria-describedby="vehicule_id-error"
                @error('vehicule_id') aria-invalid="true" @enderror>
                <option value="">Sélectionner un véhicule</option>
                @foreach ($vehicules as $vehicule)
                    <option value="{{ $vehicule->id }}" @selected((string) $vehiculeSelectionne === (string) $vehicule->id)>
                        {{ $vehicule->immatriculation }} — {{ $vehicule->marque }} {{ $vehicule->modele }}
                    </option>
                @endforeach
            </select>
            <x-field-error name="vehicule_id" />
            @if ($vehicules->isEmpty())
                <p class="field-error">Aucun véhicule au registre. <a href="{{ route('vehicules.create') }}" class="underline">Ajouter un véhicule</a>.</p>
            @endif
        </div>

        <div>
            <label for="technicien_id" class="field-label">Technicien assigné</label>
            <select id="technicien_id" name="technicien_id" class="select" required aria-describedby="technicien_id-error"
                @error('technicien_id') aria-invalid="true" @enderror>
                <option value="">Sélectionner un technicien</option>
                @foreach ($techniciens as $technicien)
                    <option value="{{ $technicien->id }}" @selected((string) old('technicien_id', $reparation->technicien_id) === (string) $technicien->id)>
                        {{ $technicien->nom_complet }}{{ $technicien->specialite ? ' — ' . $technicien->specialite : '' }}
                    </option>
                @endforeach
            </select>
            <x-field-error name="technicien_id" />
            @if ($techniciens->isEmpty())
                <p class="field-error">Aucun technicien enregistré. <a href="{{ route('techniciens.create') }}" class="underline">Ajouter un technicien</a>.</p>
            @endif
        </div>

        <div>
            <label for="date" class="field-label">Date des travaux</label>
            <input type="date" id="date" name="date" class="input" value="{{ $dateValeur }}" required
                aria-describedby="date-error" @error('date') aria-invalid="true" @enderror>
            <x-field-error name="date" />
        </div>

        <div>
            <label for="duree_main_oeuvre" class="field-label">Temps passé (minutes)</label>
            <input type="number" id="duree_main_oeuvre" name="duree_main_oeuvre" class="input" min="1" max="6000"
                inputmode="numeric" value="{{ old('duree_main_oeuvre', $reparation->duree_main_oeuvre) }}" placeholder="90" required
                aria-describedby="duree_main_oeuvre-error" @error('duree_main_oeuvre') aria-invalid="true" @enderror>
            <x-field-error name="duree_main_oeuvre" />
        </div>
    </div>

    <div class="mt-4">
        <label for="objet_reparation" class="field-label">Rapport technique</label>
        <textarea id="objet_reparation" name="objet_reparation" rows="5" class="textarea" required minlength="5" maxlength="2000"
            placeholder="Décrivez l’anomalie constatée et la solution appliquée."
            aria-describedby="objet_reparation-error" @error('objet_reparation') aria-invalid="true" @enderror>{{ old('objet_reparation', $reparation->objet_reparation) }}</textarea>
        <x-field-error name="objet_reparation" />
    </div>

    <div class="mt-8 flex flex-wrap items-center justify-between gap-3 border-t border-[color:var(--rule)] pt-6">
        <p class="text-sm text-[color:var(--ink-muted)]">Le véhicule passera au statut « En atelier ».</p>
        <div class="flex flex-wrap gap-2">
            <a href="{{ $enEdition ? route('reparations.show', $reparation) : route('reparations.index') }}" class="btn btn-ghost">Annuler</a>
            <button type="submit" class="btn btn-primary">{{ $enEdition ? 'Enregistrer les modifications' : 'Enregistrer l’intervention' }}</button>
        </div>
    </div>
</form>
