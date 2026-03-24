<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'operator'       => ['required', 'in:wave,orange,mixx'],
            'transaction_id' => ['required', 'string', 'max:50'],
            'proof'          => ['required', 'file', 'image', 'max:5120'], // 5 Mo max
        ];
    }

    public function messages(): array
    {
        return [
            'operator.required'       => "Veuillez sélectionner un opérateur de paiement.",
            'operator.in'             => "L'opérateur sélectionné est invalide.",
            'transaction_id.required' => "L'identifiant de transaction est obligatoire.",
            'proof.required'          => "La preuve de paiement est obligatoire.",
            'proof.image'             => "La preuve de paiement doit être une image.",
            'proof.max'               => "L'image ne doit pas dépasser 5 Mo.",
        ];
    }
}
