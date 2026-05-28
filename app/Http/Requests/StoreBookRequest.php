<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;  // auth() déjà géré par le middleware
    }

    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'max:255'],
            'author'      => ['required', 'string', 'max:255'],
            'isbn'        => ['nullable', 'string', 'size:13', 'unique:books,isbn'],
            'description' => ['nullable', 'string', 'max:2000'],
            'cover_image' => ['nullable', 'image', 'max:2048'],    // max 2 Mo
            'stock'       => ['required', 'integer', 'min:0', 'max:999'],
            'genre'       => ['required', 'in:roman,science-fiction,policier,biographie,technique,autre'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'    => 'Le titre du livre est obligatoire.',
            'title.max'         => 'Le titre ne peut pas dépasser 255 caractères.',
            'author.required'   => 'L\'auteur est obligatoire.',
            'isbn.size'         => 'L\'ISBN doit contenir exactement 13 chiffres.',
            'isbn.unique'       => 'Ce numéro ISBN est déjà enregistré.',
            'cover_image.image' => 'Le fichier doit être une image (jpg, png, webp).',
            'cover_image.max'   => 'L\'image ne peut pas dépasser 2 Mo.',
            'stock.required'    => 'Le nombre d\'exemplaires est obligatoire.',
            'stock.integer'     => 'Le stock doit être un nombre entier.',
            'stock.min'         => 'Le stock ne peut pas être négatif.',
            'genre.required'    => 'Veuillez sélectionner un genre.',
            'genre.in'          => 'Le genre sélectionné n\'est pas valide.',
        ];
    }
}
