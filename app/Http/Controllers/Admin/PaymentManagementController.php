<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PaymentManagementController extends Controller
{
    public function index(Request $request): View
    {
        $query = Payment::with(['user', 'niveau'])->latest();

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('operator') && $request->operator !== 'all') {
            $query->where('operator', $request->operator);
        }

        $payments = $query->paginate(15)->withQueryString();

        $stats = [
            'pending'   => Payment::pending()->count(),
            'validated' => Payment::validated()->count(),
            'rejected'  => Payment::rejected()->count(),
        ];

        return view('admin.payments', compact('payments', 'stats'));
    }

    public function approuver(Payment $payment): RedirectResponse
    {
        abort_unless($payment->isPending(), 422, 'Ce paiement ne peut pas être validé.');

        $payment->update([
            'status'       => Payment::STATUS_VALIDATED,
            'validated_at' => now(),
            'validated_by' => Auth::id(),
        ]);

        $payment->user->update(['payment_status' => 'validated']);

        return back()->with('success', "Paiement de {$payment->user->full_name} validé.");
    }

    public function reject(Request $request, Payment $payment): RedirectResponse
    {
        abort_unless($payment->isPending(), 422, 'Ce paiement ne peut pas être rejeté.');

        $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ]);

        $payment->update([
            'status'           => Payment::STATUS_REJECTED,
            'rejection_reason' => $request->rejection_reason,
            'validated_by'     => Auth::id(),
        ]);

        $payment->user->update(['payment_status' => 'rejected']);

        return back()->with('success', "Paiement de {$payment->user->full_name} rejeté.");
    }
}
