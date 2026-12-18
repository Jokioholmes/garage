@php
    $enEdition = $vehicule->exists;
    $action = $enEdition ? route('vehicules.update', $vehicule) : route('vehicules.store');
    $method = $enEdition ? 'PUT' : 'POST';
@endphp

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="panel p-5 sm:p-7" novalidate>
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

    <fieldset>
        <legend class="label mb-4">Identification</legend>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="immatriculation" class="field-label">Immatriculation</label>
                <input type="text" id="immatriculation" name="immatriculation" class="input plate uppercase"
                    value="{{ old('immatriculation', $vehicule->immatriculation) }}" placeholder="AA-123-BB" required
                    maxlength="20" autocomplete="off" aria-describedby="immatriculation-error"
                    @error('immatriculation') aria-invalid="true" @enderror>
                <x-field-error name="immatriculation" />
            </div>
            <div>
                <label for="marque" class="field-label">Marque</label>
                <input type="text" id="marque" name="marque" class="input" value="{{ old('marque', $vehicule->marque) }}"
                    placeholder="Toyota" required maxlength="100" aria-describedby="marque-error"
                    @error('marque') aria-invalid="true" @enderror>
                <x-field-error name="marque" />
            </div>
            <div>
                <label for="modele" class="field-label">Modèle</label>
                <input type="text" id="modele" name="modele" class="input" value="{{ old('modele', $vehicule->modele) }}"
                    placeholder="Hilux" required maxlength="100" aria-describedby="modele-error"
                    @error('modele') aria-invalid="true" @enderror>
                <x-field-error name="modele" />
            </div>
        </div>
    </fieldset>

    <fieldset class="mt-8 border-t border-[color:var(--rule)] pt-6">
        <legend class="label mb-4">Caractéristiques</legend>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div>
                <label for="energie" class="field-label">Énergie</label>
                <select id="energie" name="energie" class="select"
                    @error('energie') aria-invalid="true" @enderror>
                    <option value="">Non renseignée</option>
                    @foreach (\App\Models\Vehicule::ENERGIES as $valeur => $libelle)
                        <option value="{{ $valeur }}" @selected(old('energie', $vehicule->energie) === $valeur)>{{ $libelle }}</option>
                    @endforeach
                </select>
                <x-field-error name="energie" />
            </div>
            <div>
                <label for="boite" class="field-label">Boîte de vitesses</label>
                <select id="boite" name="boite" class="select"
                    @error('boite') aria-invalid="true" @enderror>
                    <option value="">Non renseignée</option>
                    @foreach (\App\Models\Vehicule::BOITES as $valeur => $libelle)
                        <option value="{{ $valeur }}" @selected(old('boite', $vehicule->boite) === $valeur)>{{ $libelle }}</option>
                    @endforeach
                </select>
                <x-field-error name="boite" />
            </div>
            <div>
                <label for="couleur" class="field-label">Couleur</label>
                <input type="text" id="couleur" name="couleur" class="input" value="{{ old('couleur', $vehicule->couleur) }}"
                    placeholder="Blanc" maxlength="50" @error('couleur') aria-invalid="true" @enderror>
                <x-field-error name="couleur" />
            </div>
            <div>
                <label for="annee" class="field-label">Année</label>
                <input type="number" id="annee" name="annee" class="input" value="{{ old('annee', $vehicule->annee) }}"
                    min="1900" max="{{ date('Y') + 1 }}" inputmode="numeric"
                    @error('annee') aria-invalid="true" @enderror>
                <x-field-error name="annee" />
            </div>
            <div>
                <label for="kilometrage" class="field-label">Kilométrage</label>
                <input type="number" id="kilometrage" name="kilometrage" class="input"
                    value="{{ old('kilometrage', $vehicule->kilometrage) }}" min="0" inputmode="numeric"
                    @error('kilometrage') aria-invalid="true" @enderror>
                <x-field-error name="kilometrage" />
            </div>
            <div class="sm:col-span-2 lg:col-span-3">
                <label for="photo" class="field-label">Photo du véhicule</label>
                @if ($vehicule->photoUrl())
                    <img src="{{ $vehicule->photoUrl() }}" alt="{{ $vehicule->marque }} {{ $vehicule->modele }}, immatriculation {{ $vehicule->immatriculation }}"
                        width="720" height="405" loading="lazy" decoding="async" class="mb-3 aspect-video max-h-64 rounded-[4px] border border-[color:var(--rule)] object-cover">
                @endif
                <input type="file" id="photo" name="photo" class="input" accept="image/jpeg,image/png,image/webp"
                    aria-describedby="photo-error" @error('photo') aria-invalid="true" @enderror>
                <p class="mt-1 text-sm text-[color:var(--ink-muted)]">JPEG, PNG ou WebP · 2 Mo maximum</p>
                <x-field-error name="photo" />
            </div>
            <div>
                <label for="carrosserie" class="field-label">Carrosserie</label>
                <input type="text" id="carrosserie" name="carrosserie" class="input"
                    value="{{ old('carrosserie', $vehicule->carrosserie) }}" placeholder="Pick-up, fourgon…" maxlength="100"
                    @error('carrosserie') aria-invalid="true" @enderror>
                <x-field-error name="carrosserie" />
            </div>
        </div>
    </fieldset>

    <div class="mt-8 flex flex-wrap items-center justify-end gap-3 border-t border-[color:var(--rule)] pt-6">
        <a href="{{ $enEdition ? route('vehicules.show', $vehicule) : route('vehicules.index') }}" class="btn btn-ghost">Annuler</a>
        <button type="submit" class="btn btn-primary">{{ $enEdition ? 'Enregistrer les modifications' : 'Ajouter au parc' }}</button>
    </div>
</form>
