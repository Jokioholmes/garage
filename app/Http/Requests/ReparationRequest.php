<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReparationRequest extends FormRequest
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
        return [
            'vehicule_id' => ['required', 'integer', 'exists:vehicules,id'],
            'technicien_id' => ['required', 'integer', 'exists:techniciens,id'],
            'date' => ['required', 'date'],
            'duree_main_oeuvre' => ['required', 'integer', 'min:1', 'max:6000'],
            'objet_reparation' => ['required', 'string', 'min:5', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'vehicule_id.required' => 'Sélectionnez le véhicule concerné.',
            'vehicule_id.exists' => 'Le véhicule sélectionné est introuvable.',
            'technicien_id.required' => 'Assignez un technicien à l’intervention.',
            'technicien_id.exists' => 'Le technicien sélectionné est introuvable.',
            'date.required' => 'La date des travaux est obligatoire.',
            'date.date' => 'La date des travaux est invalide.',
            'duree_main_oeuvre.required' => 'Le temps passé est obligatoire.',
            'duree_main_oeuvre.min' => 'Le temps passé doit être au moins d’une minute.',
            'objet_reparation.required' => 'Rédigez le rapport technique.',
            'objet_reparation.min' => 'Le rapport technique doit contenir au moins 5 caractères.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('objet_reparation')) {
            $this->merge(['objet_reparation' => trim((string) $this->input('objet_reparation'))]);
        }
    }
}
