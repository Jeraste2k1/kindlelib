<?php

return [
    'accepted'             => 'Le champ :attribute doit être accepté.',
    'email'                => 'Le champ :attribute doit être une adresse email valide.',
    'max'                  => [
        'string' => 'Le champ :attribute ne peut pas dépasser :max caractères.',
    ],
    'min'                  => [
        'string' => 'Le champ :attribute doit contenir au moins :min caractères.',
    ],
    'required'             => 'Le champ :attribute est obligatoire.',
    'string'               => 'Le champ :attribute doit être une chaîne de caractères.',
    'unique'               => 'Cette valeur est déjà utilisée.',
    'confirmed'            => 'La confirmation du :attribute ne correspond pas.',
    'integer'              => 'Le champ :attribute doit être un nombre entier.',
    'numeric'              => 'Le champ :attribute doit être un nombre.',
    'image'                => 'Le champ :attribute doit être une image.',
    'mimes'                => 'Le champ :attribute doit être un fichier de type : :values.',
    'size'                 => [
        'string' => 'Le champ :attribute doit contenir :size caractères.',
    ],
    'in'                   => 'La valeur sélectionnée pour :attribute est invalide.',

    'attributes' => [
        'name'                  => 'nom',
        'email'                 => 'adresse email',
        'password'              => 'mot de passe',
        'password_confirmation' => 'confirmation du mot de passe',
        'title'                 => 'titre',
        'author'                => 'auteur',
        'isbn'                  => 'ISBN',
        'description'           => 'description',
        'stock'                 => 'stock',
        'genre'                 => 'genre',
        'cover_image'           => 'image de couverture',
    ],
];
