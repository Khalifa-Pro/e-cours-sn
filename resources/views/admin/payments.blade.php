@extends('layouts.app')

@section('title', 'Gestion des paiements')

@section('content')
<div class="min-h-screen bg-background">
    <div class="flex">
        @include('partials.sidebar-admin')

        <main class="flex-1 p-6 lg:p-8">
            <div class="mb-6">
                <a href="{{ route('admin.dashboard') }}"
                   class="inline-flex items-center gap-2 text-muted-foreground hover:text-primary mb-4 text-sm">
                    <i data-lucide="chevron-left" class="w-4 h-4"></i> Retour au tableau de bord
                </a>
                <h1 class="text-2xl font-bold text-foreground">Gestion des paiements</h1>
            </div>

            {{-- Stats rapides --}}
            <div class="grid grid-cols-3 gap-4 mb-6">
                @foreach([
                    ['label'=>'En attente', 'value'=>$stats['pending'],   'bg'=>'bg-yellow-50', 'text'=>'text-accent'],
                    ['label'=>'Validés',    'value'=>$stats['validated'], 'bg'=>'bg-green-50',  'text'=>'text-success'],
                    ['label'=>'Rejetés',    'value'=>$stats['rejected'],  'bg'=>'bg-red-50',    'text'=>'text-destructive'],
                ] as $s)
                <div class="bg-white rounded-xl border border-border p-4 shadow-sm text-center">
                    <p class="text-2xl font-bold {{ $s['text'] }}">{{ $s['value'] }}</p>
                    <p class="text-xs text-muted-foreground">{{ $s['label'] }}</p>
                </div>
                @endforeach
            </div>

            {{-- Filtres --}}
            <form method="GET" class="flex gap-3 mb-6 flex-wrap">
                <select name="status" class="border border-border rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/50" onchange="this.form.submit()">
                    <option value="all"       {{ request('status','all') === 'all'       ? 'selected' : '' }}>Tous les statuts</option>
                    <option value="pending"   {{ request('status') === 'pending'         ? 'selected' : '' }}>En attente</option>
                    <option value="validated" {{ request('status') === 'validated'       ? 'selected' : '' }}>Validés</option>
                    <option value="rejected"  {{ request('status') === 'rejected'        ? 'selected' : '' }}>Rejetés</option>
                </select>
                <select name="operator" class="border border-border rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/50" onchange="this.form.submit()">
                    <option value="all"    {{ request('operator','all') === 'all'  ? 'selected' : '' }}>Tous les opérateurs</option>
                    <option value="wave"   {{ request('operator') === 'wave'   ? 'selected' : '' }}>Wave</option>
                    <option value="orange" {{ request('operator') === 'orange' ? 'selected' : '' }}>Orange Money</option>
                    <option value="mixx"   {{ request('operator') === 'mixx'   ? 'selected' : '' }}>Mixx by Yas</option>
                </select>
            </form>

            {{-- Table --}}
            <div class="bg-white rounded-xl border border-border shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-secondary">
                            <tr>
                                <th class="text-left p-4 text-sm font-semibold">Élève</th>
                                <th class="text-left p-4 text-sm font-semibold">Niveau</th>
                                <th class="text-left p-4 text-sm font-semibold">Opérateur</th>
                                <th class="text-left p-4 text-sm font-semibold">Montant</th>
                                <th class="text-left p-4 text-sm font-semibold">Transaction</th>
                                <th class="text-left p-4 text-sm font-semibold">Statut</th>
                                <th class="text-left p-4 text-sm font-semibold">Date</th>
                                <th class="text-right p-4 text-sm font-semibold">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            @forelse($payments as $payment)
                            <tr class="hover:bg-secondary/30 transition" id="payment-{{ $payment->id }}">
                                <td class="p-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center text-white text-xs font-bold shrink-0">
                                            {{ $payment->user->initials }}
                                        </div>
                                        <div>
                                            <p class="font-medium text-sm">{{ $payment->user->full_name }}</p>
                                            <p class="text-xs text-muted-foreground">{{ $payment->user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4 text-sm text-muted-foreground">{{ $payment->niveau->name }}</td>
                                <td class="p-4">
                                    <span class="text-sm font-medium">
                                        {{-- cercle bleu pour wave --}}
                                        @if($payment->operator === 'wave') 🟦 Wave
                                        @elseif($payment->operator === 'orange') 🟠 Orange Money
                                        @else 🟣 Mixx by Yas
                                        @endif
                                    </span>
                                </td>
                                <td class="p-4 font-bold text-sm">{{ $payment->formatted_amount }}</td>
                                <td class="p-4 text-sm font-mono text-muted-foreground">{{ $payment->transaction_id }}</td>
                                <td class="p-4">
                                    <span class="inline-flex items-center gap-1 text-xs font-medium px-2.5 py-1 rounded-full
                                        {{ $payment->status === 'validated' ? 'bg-green-100 text-success' :
                                           ($payment->status === 'rejected'  ? 'bg-red-100 text-destructive' : 'bg-yellow-100 text-accent') }}">
                                        {{ $payment->status_label }}
                                    </span>
                                    @if($payment->rejection_reason)
                                    <p class="text-xs text-muted-foreground mt-1 truncate max-w-[120px]" title="{{ $payment->rejection_reason }}">
                                        {{ $payment->rejection_reason }}
                                    </p>
                                    @endif
                                </td>
                                <td class="p-4 text-sm text-muted-foreground">
                                    {{ $payment->created_at->format('d M Y') }}
                                </td>
                                <td class="p-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        {{-- Voir preuve --}}
                                        @if($payment->proof_url)
                                        <a href="{{ route('file.payment.proof', $payment) }}" target="_blank"
                                           class="p-2 text-muted-foreground hover:text-primary hover:bg-secondary rounded-lg transition"
                                           title="Voir la preuve">
                                            <i data-lucide="eye" class="w-4 h-4"></i>
                                        </a>
                                        @endif

                                        @if($payment->isPending())
                                        {{-- Valider avec modal personnalisé --}}
                                        <button type="button"
                                                onclick="openValidateModal({{ $payment->id }}, '{{ addslashes($payment->user->full_name) }}', '{{ addslashes($payment->formatted_amount) }}')"
                                                class="p-2 text-muted-foreground hover:text-success hover:bg-green-50 rounded-lg transition"
                                                title="Valider">
                                            <i data-lucide="check" class="w-4 h-4"></i>
                                        </button>
                                        <form id="validate-payment-form-{{ $payment->id }}"
                                              method="POST"
                                              action="{{ route('admin.payment.approuver', $payment) }}"
                                              class="hidden">
                                            @csrf @method('PATCH')
                                        </form>

                                        {{-- Rejeter --}}
                                        <button type="button"
                                                onclick="openRejectModal({{ $payment->id }})"
                                                class="p-2 text-muted-foreground hover:text-destructive hover:bg-red-50 rounded-lg transition"
                                                title="Rejeter">
                                            <i data-lucide="x" class="w-4 h-4"></i>
                                        </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="p-12 text-center text-muted-foreground">
                                    <i data-lucide="inbox" class="w-12 h-12 mx-auto mb-3"></i>
                                    <p>Aucun paiement trouvé.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($payments->hasPages())
                <div class="p-4 border-t border-border">
                    {{ $payments->links() }}
                </div>
                @endif
            </div>
        </main>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════
     Modal de validation de paiement
═══════════════════════════════════════════════════════════ --}}
<div id="validate-modal"
     class="fixed inset-0 z-50 hidden items-center justify-center"
     style="background:rgba(0,0,0,0.55);">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4 overflow-hidden">
        <div style="background:#F0FDF4; border-bottom:1px solid #BBF7D0;" class="px-6 py-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full flex items-center justify-center shrink-0" style="background:#DCFCE7;">
                <i data-lucide="check-circle" class="w-6 h-6" style="color:#28A745;"></i>
            </div>
            <div>
                <h3 class="font-bold text-lg text-foreground">Valider le paiement</h3>
                <p class="text-sm text-muted-foreground">Confirmer la validation de ce paiement</p>
            </div>
        </div>
        <div class="px-6 py-5">
            <p class="text-foreground mb-2">Vous allez valider le paiement de :</p>
            <p class="font-semibold text-sm rounded-lg px-4 py-2 mb-1" style="color:#1B4F8A; background:#EAF2FB;" id="validate-user-name"></p>
            <p class="text-sm text-muted-foreground px-1 mb-4">Montant : <strong id="validate-amount" style="color:#28A745;"></strong></p>
            <div class="flex items-start gap-3 rounded-lg px-4 py-3" style="background:#F0FDF4; border:1px solid #BBF7D0;">
                <i data-lucide="info" class="w-5 h-5 shrink-0 mt-0.5" style="color:#28A745;"></i>
                <p class="text-sm text-muted-foreground">
                    L'élève sera notifié et aura immédiatement accès aux cours de sa classe.
                </p>
            </div>
        </div>
        <div class="px-6 py-4 flex gap-3 justify-end" style="background:#F9FAFB; border-top:1px solid rgba(0,0,0,0.08);">
            <button type="button" onclick="closeValidateModal()"
                    class="px-5 py-2.5 border border-border rounded-lg text-sm font-medium text-foreground hover:bg-secondary transition">
                Annuler
            </button>
            <button type="button" onclick="confirmValidate()"
                    class="px-5 py-2.5 text-white rounded-lg text-sm font-medium transition flex items-center gap-2"
                    style="background:#28A745;" onmouseover="this.style.background='#16a34a'" onmouseout="this.style.background='#28A745'">
                <i data-lucide="check" class="w-4 h-4"></i>
                Valider le paiement
            </button>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════
     Modal de rejet de paiement
═══════════════════════════════════════════════════════════ --}}
<div id="reject-modal"
     class="fixed inset-0 z-50 hidden items-center justify-center"
     style="background:rgba(0,0,0,0.55);">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4 overflow-hidden">
        <div style="background:#FEF2F2; border-bottom:1px solid #FECACA;" class="px-6 py-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full flex items-center justify-center shrink-0" style="background:#FEE2E2;">
                <i data-lucide="x-circle" class="w-6 h-6" style="color:#DC3545;"></i>
            </div>
            <div>
                <h3 class="font-bold text-lg text-foreground">Rejeter le paiement</h3>
                <p class="text-sm text-muted-foreground">Précisez le motif du rejet</p>
            </div>
        </div>
        <form id="reject-form" method="POST">
            @csrf @method('PATCH')
            <div class="px-6 py-5">
                <label class="block text-sm font-medium text-foreground mb-2">
                    Motif du rejet <span style="color:#DC3545;">*</span>
                </label>
                <textarea name="rejection_reason" rows="3" required
                          placeholder="Ex: Montant incorrect, transaction non trouvée, numéro de transaction invalide…"
                          class="w-full border border-border rounded-lg px-3 py-2.5 focus:outline-none text-sm resize-none"
                          style="focus-ring: 2px solid #DC3545;"></textarea>
                <p class="text-xs text-muted-foreground mt-1">Ce message sera visible par l'élève.</p>
            </div>
            <div class="px-6 py-4 flex gap-3 justify-end" style="background:#F9FAFB; border-top:1px solid rgba(0,0,0,0.08);">
                <button type="button" onclick="closeRejectModal()"
                        class="px-5 py-2.5 border border-border rounded-lg text-sm font-medium text-foreground hover:bg-secondary transition">
                    Annuler
                </button>
                <button type="submit"
                        class="px-5 py-2.5 text-white rounded-lg text-sm font-medium transition flex items-center gap-2"
                        style="background:#DC3545;" onmouseover="this.style.background='#B91C1C'" onmouseout="this.style.background='#DC3545'">
                    <i data-lucide="x" class="w-4 h-4"></i>
                    Confirmer le rejet
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
// ── Validation ──────────────────────────────────────────
let pendingValidatePaymentId = null;

function openValidateModal(paymentId, userName, amount) {
    pendingValidatePaymentId = paymentId;
    document.getElementById('validate-user-name').textContent = userName;
    document.getElementById('validate-amount').textContent = amount;
    const modal = document.getElementById('validate-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    lucide.createIcons();
}

function closeValidateModal() {
    pendingValidatePaymentId = null;
    const modal = document.getElementById('validate-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function confirmValidate() {
    if (pendingValidatePaymentId) {
        document.getElementById('validate-payment-form-' + pendingValidatePaymentId).submit();
    }
}

document.getElementById('validate-modal').addEventListener('click', function(e) {
    if (e.target === this) closeValidateModal();
});

// ── Rejet ───────────────────────────────────────────────
function openRejectModal(paymentId) {
    const modal = document.getElementById('reject-modal');
    const form  = document.getElementById('reject-form');
    form.action = `/admin/paiements/${paymentId}/rejeter`;
    // Réinitialiser le textarea
    form.querySelector('textarea').value = '';
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    lucide.createIcons();
    setTimeout(() => form.querySelector('textarea').focus(), 100);
}

function closeRejectModal() {
    const modal = document.getElementById('reject-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

document.getElementById('reject-modal').addEventListener('click', function(e) {
    if (e.target === this) closeRejectModal();
});

// Fermer avec Echap (les deux modaux)
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeValidateModal();
        closeRejectModal();
    }
});
</script>
@endpush
