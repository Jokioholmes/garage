<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VehiculeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $vehicule = $this->route('vehicule');
        $vehiculeId = is_object($vehicule) ? $vehicule->id : $vehicule;

        return [
            'immatriculation' => ['required', 'string', 'max:20', Rule::unique('vehicules')->ignore($vehiculeId)],
            'marque' => ['required', 'string', 'max:100'],
            'modele' => ['required', 'string', 'max:100'],
            'couleur' => ['nullable', 'string', 'max:50'],
            'annee' => ['nullable', 'integer', 'min:1900', 'max:'.(date('Y') + 1)],
            'kilometrage' => ['nullable', 'integer', 'min:0', 'max:9999999'],
            'carrosserie' => ['nullable', 'string', 'max:100'],
            'energie' => ['nullable', Rule::in(['essence', 'diesel', 'hybride', 'electrique'])],
            'boite' => ['nullable', Rule::in(['manuelle', 'automatique'])],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'immatriculation.required' => "La plaque d'immatriculation est obligatoire.",
            'immatriculation.unique' => 'Ce véhicule (plaque) existe déjà dans la base.',
            'marque.required' => 'Veuillez préciser la marque.',
            'modele.required' => 'Veuillez préciser le modèle.',
            'energie.in' => "L'énergie choisie est invalide.",
            'boite.in' => 'La boîte de vitesses choisie est invalide.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('immatriculation')) {
            $this->merge([
                'immatriculation' => mb_strtoupper(trim((string) $this->input('immatriculation'))),
            ]);
        }
    }
}
