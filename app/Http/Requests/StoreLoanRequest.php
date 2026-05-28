<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;


class StoreLoanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();  // doit être connecté
    }

    public function rules(): array
    {
        return [];  // La validation métier est dans le controller (stock, doublon)
    }
}
