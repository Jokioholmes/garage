<?php

return [
    'required' => 'Le champ :attribute est obligatoire.',
    'string' => 'Le champ :attribute doit être un texte.',
    'integer' => 'Le champ :attribute doit être un nombre entier.',
    'numeric' => 'Le champ :attribute doit être un nombre.',
    'date' => 'Le champ :attribute doit être une date valide.',
    'exists' => 'La valeur choisie pour :attribute est introuvable.',
    'unique' => 'La valeur de :attribute est déjà utilisée.',
    'in' => 'La valeur choisie pour :attribute est invalide.',
    'image' => 'Le fichier :attribute doit être une image.',
    'mimes' => 'Le fichier :attribute doit être de type :values.',

    'min' => [
        'numeric' => 'Le champ :attribute doit être supérieur ou égal à :min.',
        'string' => 'Le champ :attribute doit contenir au moins :min caractères.',
    ],
    'max' => [
        'numeric' => 'Le champ :attribute ne peut pas dépasser :max.',
        'string' => 'Le champ :attribute ne peut pas dépasser :max caractères.',
    ],

    'attributes' => [
        'immatriculation' => "l'immatriculation",
        'marque' => 'la marque',
        'modele' => 'le modèle',
        'status' => 'le statut',
        'couleur' => 'la couleur',
        'annee' => "l'année",
        'kilometrage' => 'le kilométrage',
        'carrosserie' => 'la carrosserie',
        'energie' => "l'énergie",
        'boite' => 'la boîte de vitesses',
        'nom' => 'le nom',
        'prenom' => 'le prénom',
        'specialite' => 'la spécialité',
        'vehicule_id' => 'le véhicule',
        'technicien_id' => 'le technicien',
        'date' => 'la date',
        'duree_main_oeuvre' => "la durée de main-d'œuvre",
        'objet_reparation' => 'le rapport technique',
    ],
];
