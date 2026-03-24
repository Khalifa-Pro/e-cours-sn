<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name'  => ['required', 'string', 'max:100'],
            'email'      => ['required', 'email', 'unique:users,email', 'max:255'],
            'phone'      => ['required', 'string', 'max:20'],
            'niveau_id'  => ['required', 'exists:niveaux,id'],
            'password'   => ['required', 'confirmed', Password::min(8)],
            'terms'      => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.required' => 'Le prénom est obligatoire.',
            'last_name.required'  => 'Le nom est obligatoire.',
            'email.required'      => "L'adresse email est obligatoire.",
            'email.unique'        => 'Cette adresse email est déjà utilisée.',
            'phone.required'      => 'Le numéro de téléphone est obligatoire.',
            'niveau_id.required'  => 'Veuillez sélectionner votre niveau.',
            'niveau_id.exists'    => 'Le niveau sélectionné est invalide.',
            'password.required'   => 'Le mot de passe est obligatoire.',
            'password.confirmed'  => 'Les mots de passe ne correspondent pas.',
            'password.min'        => 'Le mot de passe doit contenir au moins 8 caractères.',
            'terms.accepted'      => "Vous devez accepter les conditions d'utilisation.",
        ];
    }
}
