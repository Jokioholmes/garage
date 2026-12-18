@php
    $enEdition = $technicien->exists;
    $action = $enEdition ? route('techniciens.update', $technicien) : route('techniciens.store');
    $method = $enEdition ? 'PUT' : 'POST';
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
            <label for="prenom" class="field-label">Prénom</label>
            <input type="text" id="prenom" name="prenom" class="input" value="{{ old('prenom', $technicien->prenom) }}"
                placeholder="Kossi" required maxlength="255" aria-describedby="prenom-error"
                @error('prenom') aria-invalid="true" @enderror>
            <x-field-error name="prenom" />
        </div>
        <div>
            <label for="nom" class="field-label">Nom</label>
            <input type="text" id="nom" name="nom" class="input uppercase" value="{{ old('nom', $technicien->nom) }}"
                placeholder="MENSAH" required maxlength="255" aria-describedby="nom-error"
                @error('nom') aria-invalid="true" @enderror>
            <x-field-error name="nom" />
        </div>
    </div>

    <div class="mt-4">
        <label for="specialite" class="field-label">Spécialité</label>
        <input type="text" id="specialite" name="specialite" class="input"
            value="{{ old('specialite', $technicien->specialite) }}" placeholder="Diagnostic électronique, mécanique lourde…"
            maxlength="255" aria-describedby="specialite-error"
            @error('specialite') aria-invalid="true" @enderror>
        <x-field-error name="specialite" />
    </div>

    <div class="mt-8 flex flex-wrap items-center justify-end gap-3 border-t border-[color:var(--rule)] pt-6">
        <a href="{{ $enEdition ? route('techniciens.show', $technicien) : route('techniciens.index') }}" class="btn btn-ghost">Annuler</a>
        <button type="submit" class="btn btn-primary">{{ $enEdition ? 'Enregistrer les modifications' : 'Ajouter à l’équipe' }}</button>
    </div>
</form>
