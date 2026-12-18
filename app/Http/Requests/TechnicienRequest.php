<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TechnicienRequest extends FormRequest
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
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'specialite' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom est obligatoire.',
            'prenom.required' => 'Le prénom est obligatoire.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('nom')) {
            $this->merge(['nom' => mb_strtoupper(trim((string) $this->input('nom')))]);
        }

        if ($this->filled('prenom')) {
            $this->merge(['prenom' => trim((string) $this->input('prenom'))]);
        }

        if ($this->has('specialite')) {
            $specialite = trim((string) $this->input('specialite'));
            $this->merge(['specialite' => $specialite === '' ? null : $specialite]);
        }
    }
}
