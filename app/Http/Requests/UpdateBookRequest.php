<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $bookId = $this->route('book')->id;

        return [
            'title'       => ['required', 'string', 'max:255'],
            'author'      => ['required', 'string', 'max:255'],
            'isbn'        => ['nullable', 'string', 'size:13',
                              "unique:books,isbn,{$bookId},id"],  // ignore l'entrée actuelle
            'description' => ['nullable', 'string', 'max:2000'],
            'cover_image' => ['nullable', 'image', 'max:2048'],
            'stock'       => ['required', 'integer', 'min:0', 'max:999'],
            'genre'       => ['required', 'in:roman,science-fiction,policier,biographie,technique,autre'],
        ];
    }

    public function messages(): array
    {
        return (new StoreBookRequest)->messages();  // Réutilise les mêmes messages
    }
}
