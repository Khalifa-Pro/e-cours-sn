@extends('layouts.app')

@section('title', 'Paiement')

@section('content')
<div class="min-h-screen bg-background py-12">
    <div class="container mx-auto px-4 mb-8">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-primary hover:opacity-80">
            <svg width="32" height="32" viewBox="0 0 36 36" fill="none"><rect width="36" height="36" rx="8" fill="#1B4F8A"/><text x="18" y="24" font-family="Poppins,sans-serif" font-size="16" font-weight="700" fill="white" text-anchor="middle">e</text></svg>
            <span class="text-2xl font-bold text-primary">e-cours-sn</span>
        </a>
    </div>

    <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto">
            <h1 class="text-3xl font-bold text-center text-foreground mb-8">Paiement de l'inscription</h1>

            {{-- Résumé commande --}}
            <div class="bg-white rounded-xl border border-border p-6 mb-6 shadow-sm">
                <h2 class="font-bold text-lg text-foreground mb-4">Résumé de votre commande</h2>
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="text-muted-foreground">Nom</span>
                        <span class="font-medium">{{ $registration['first_name'] }} {{ $registration['last_name'] }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-muted-foreground">Niveau</span>
                        <span class="font-medium">{{ $niveau->name }}</span>
                    </div>
                    <div class="flex justify-between border-t border-border pt-2 mt-2">
                        <span class="font-bold">Montant à payer</span>
                        <span class="font-bold text-primary text-xl">{{ $niveau->formatted_price }}</span>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('payment.store') }}" enctype="multipart/form-data">
                @csrf

                {{-- Étapes de paiement --}}
                <div class="bg-white rounded-xl border border-border p-6 mb-6 shadow-sm">
                    <h2 class="font-bold text-lg text-foreground mb-6">Étapes de paiement</h2>

                    {{-- Étape 1: Choisir opérateur --}}
                    <div class="mb-6">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center font-bold text-sm">1</div>
                            <h3 class="font-semibold text-foreground">Choisir votre opérateur de paiement</h3>
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            @foreach([
                                ['id' => 'wave',   'name' => 'Wave',         'img' => 'wave.jpg'],
                                ['id' => 'orange', 'name' => 'Orange Money',  'img' => 'om.png'],
                                ['id' => 'mixx',   'name' => 'Mixx by Yas',   'img' => 'mixx.png'],
                            ] as $op)
                            <label class="cursor-pointer">
                                <input type="radio" name="operator" value="{{ $op['id'] }}"
                                    class="sr-only peer" required>
                                <div class="border-2 border-border rounded-xl p-4 text-center transition
                                            peer-checked:border-primary peer-checked:bg-secondary
                                            hover:border-primary/50 select-none">
                                    <img src="{{ asset('assets/img/' . $op['img']) }}"
                                        alt="{{ $op['name'] }}"
                                        class="h-10 mx-auto object-contain mb-2">
                                    <p class="font-semibold text-sm text-foreground">{{ $op['name'] }}</p>
                                </div>
                            </label>
                            @endforeach
                        </div>
                        @error('operator')<p class="text-destructive text-sm mt-2">{{ $message }}</p>@enderror
                    </div>

                    {{-- Étape 2: Effectuer le paiement --}}
                    <div class="mb-6 p-4 bg-secondary rounded-lg">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center font-bold text-sm">2</div>
                            <h3 class="font-semibold text-foreground">Effectuer le paiement</h3>
                        </div>
                        <p class="text-muted-foreground text-sm ml-11">
                            Envoyez <strong class="text-foreground">{{ $niveau->formatted_price }}</strong>
                            au numéro <strong class="text-foreground">+221 77 XXX XX XX</strong>
                            avec la mention « <strong class="text-foreground">e-cours-sn-{{ strtoupper(substr($registration['first_name'], 0, 3)) }}</strong> »
                        </p>
                    </div>

                    {{-- Étape 3: ID Transaction --}}
                    <div class="mb-6">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center font-bold text-sm">3</div>
                            <h3 class="font-semibold text-foreground">Saisir l'identifiant de transaction</h3>
                        </div>
                        <div class="ml-11">
                            <input type="text" name="transaction_id"
                                   value="{{ old('transaction_id') }}"
                                   placeholder="Ex: WV123456789"
                                   required
                                   class="w-full border border-border rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/50 bg-white @error('transaction_id') border-destructive @enderror">
                            @error('transaction_id')<p class="text-destructive text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    {{-- Étape 4: Preuve de paiement --}}
                    <div>
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center font-bold text-sm">4</div>
                            <h3 class="font-semibold text-foreground">Joindre la capture d'écran</h3>
                        </div>
                        <div class="ml-11">
                            <label class="block w-full border-2 border-dashed border-border rounded-xl p-8 text-center cursor-pointer hover:border-primary/50 transition"
                                   id="upload-label">
                                <input type="file" name="proof" accept="image/*" class="sr-only" onchange="showFileName(this)" required>
                                <i data-lucide="upload" class="w-10 h-10 text-muted-foreground mx-auto mb-3"></i>
                                <p id="file-name" class="text-muted-foreground">Cliquez pour téléverser la preuve de paiement</p>
                                <p class="text-xs text-muted-foreground mt-1">PNG, JPG ou JPEG — Max 5 Mo</p>
                            </label>
                            @error('proof')<p class="text-destructive text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                <button type="submit"
                        class="w-full bg-primary hover:bg-blue-800 text-white font-semibold py-4 rounded-xl transition text-lg flex items-center justify-center gap-2">
                    <i data-lucide="send" class="w-5 h-5"></i>
                    Envoyer ma demande d'inscription
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function showFileName(input) {
    const p = document.getElementById('file-name');
    if (input.files && input.files[0]) {
        p.textContent = '✅ ' + input.files[0].name;
        p.classList.add('text-success', 'font-medium');
    }
}
</script>
@endpush
