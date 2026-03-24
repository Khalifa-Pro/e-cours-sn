<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaymentRequest;
use App\Models\Niveau;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function showForm(): View
    {
        $registration = session('registration');

        if (! $registration) {
            return redirect()->route('register');
        }

        $niveau = Niveau::findOrFail($registration['niveau_id']);

        return view('auth.payment', compact('registration', 'niveau'));
    }

    public function store(PaymentRequest $request): RedirectResponse
    {
        $registration = session('registration');

        if (! $registration) {
            return redirect()->route('register');
        }

        $niveau = Niveau::findOrFail($registration['niveau_id']);

        // Stocker la preuve de paiement
        $proofPath = $request->file('proof')->store('payment-proofs', 'public');

        Payment::create([
            'user_id'        => $registration['user_id'],
            'niveau_id'      => $niveau->id,
            'operator'       => $request->operator,
            'amount'         => $niveau->price,
            'transaction_id' => $request->transaction_id,
            'proof_path'     => $proofPath,
            'status'         => Payment::STATUS_PENDING,
        ]);

        // Garder l'email en session pour la confirmation
        session()->put('confirmation_email', $registration['email']);
        session()->forget('registration');

        return redirect()->route('payment.confirmation');
    }

    public function confirmation(): View
    {
        $email = session('confirmation_email', 'votre adresse email');

        return view('auth.confirmation', compact('email'));
    }
}
