<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VehiculeRequest extends FormRequest
{
    /**
     * Autoriser l'envoi de cette requête (Senior : on met true)
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Les règles de validation basées sur le cahier des charges D-CLIC
     */
    public function rules(): array
    {
        // On récupère l'ID du véhicule dans l'URL (si c'est une modification)
        $vehicule = $this->route('vehicule');
        $vehiculeId = is_object($vehicule) ? $vehicule->id : $vehicule;

        return [
            'immatriculation' => [
                'required',
                'string',
                'max:20',
                // Cette ligne permet d'ignorer l'ID actuel lors de l'update
                Rule::unique('vehicules')->ignore($vehiculeId),
            ],
            'marque' => 'required|string|max:100',
            'modele' => 'required|string|max:100',
            'couleur' => 'nullable|string|max:50',
            'annee' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'kilometrage' => 'nullable|integer|min:0',
            'carrosserie' => 'nullable|string|max:100',
            'energie' => 'nullable|string|in:essence,diesel,hybride,électrique',
            'boite' => 'nullable|string|in:manuelle,automatique',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Max 2Mo
        ];
    }

    /**
     * Personnalisation des messages pour l'utilisateur
     */
    public function messages(): array
    {
        return [
            'immatriculation.required' => 'La plaque d\'immatriculation est obligatoire.',
            'immatriculation.unique' => 'Ce véhicule (plaque) existe déjà dans la base.',
            'marque.required' => 'Veuillez préciser la marque.',
            'photo.image' => 'Le fichier doit être une image (jpg, png).',
        ];
    }
}