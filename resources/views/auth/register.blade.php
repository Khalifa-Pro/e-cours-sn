@extends('layouts.app')

@section('title', 'Inscription')

@section('content')
<div class="min-h-screen bg-background py-12">
    <div class="container mx-auto px-4 mb-8">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-primary hover:opacity-80">
            <svg width="32" height="32" viewBox="0 0 36 36" fill="none"><rect width="36" height="36" rx="8" fill="#1B4F8A"/><text x="18" y="24" font-family="Poppins,sans-serif" font-size="16" font-weight="700" fill="white" text-anchor="middle">e</text></svg>
            <span class="text-2xl font-bold text-primary">e-cours-sn</span>
        </a>
    </div>

    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <div class="grid md:grid-cols-2 gap-8 items-start">

                {{-- ─── Formulaire ─── --}}
                <div class="bg-white rounded-xl border border-border p-8 shadow-sm">
                    <h1 class="text-2xl font-bold text-foreground mb-1">Inscription Élève</h1>
                    <p class="text-muted-foreground mb-6">Créez votre compte pour accéder aux cours</p>

                    <form method="POST" action="{{ route('register.post') }}" class="space-y-4">
                        @csrf

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium mb-1">Prénom *</label>
                                <input type="text" name="first_name" value="{{ old('first_name') }}" required
                                       class="w-full border border-border rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/50 bg-white @error('first_name') border-destructive @enderror">
                                @error('first_name')<p class="text-destructive text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Nom *</label>
                                <input type="text" name="last_name" value="{{ old('last_name') }}" required
                                       class="w-full border border-border rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/50 bg-white @error('last_name') border-destructive @enderror">
                                @error('last_name')<p class="text-destructive text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">Adresse email *</label>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="votre@email.sn" required
                                   class="w-full border border-border rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/50 bg-white @error('email') border-destructive @enderror">
                            @error('email')<p class="text-destructive text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">Téléphone *</label>
                            <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="+221 77 XXX XX XX" required
                                   class="w-full border border-border rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/50 bg-white">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">Niveau scolaire *</label>
                            <select name="niveau_id" required onchange="updatePrice(this)"
                                    class="w-full border border-border rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/50 bg-white @error('niveau_id') border-destructive @enderror">
                                <option value="">Sélectionnez votre niveau</option>
                                @foreach($niveaux as $niveau)
                                <option value="{{ $niveau->id }}"
                                        data-price="{{ $niveau->price }}"
                                        data-formatted="{{ $niveau->formatted_price }}"
                                        {{ old('niveau_id') == $niveau->id ? 'selected' : '' }}>
                                    {{ $niveau->name }}
                                </option>
                                @endforeach
                            </select>
                            @error('niveau_id')<p class="text-destructive text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">Mot de passe *</label>
                            <div class="relative">
                                <input type="password" id="password" name="password" required
                                       class="w-full border border-border rounded-lg px-3 py-2.5 pr-10 focus:outline-none focus:ring-2 focus:ring-primary/50 bg-white">
                                <button type="button" onclick="togglePassword('password', this)"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-muted-foreground hover:text-foreground">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">Confirmer le mot de passe *</label>
                            <div class="relative">
                                <input type="password" id="password_confirmation" name="password_confirmation" required
                                       class="w-full border border-border rounded-lg px-3 py-2.5 pr-10 focus:outline-none focus:ring-2 focus:ring-primary/50 bg-white">
                                <button type="button" onclick="togglePassword('password_confirmation', this)"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-muted-foreground hover:text-foreground">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-start gap-2">
                            <input type="checkbox" id="terms" name="terms" value="1"
                                   class="w-4 h-4 mt-0.5 text-primary border-border rounded">
                            <label for="terms" class="text-sm text-muted-foreground">
                                J'accepte les <a href="#" class="text-primary hover:underline">conditions d'utilisation</a>
                                et la <a href="#" class="text-primary hover:underline">politique de confidentialité</a> *
                            </label>
                        </div>
                        @error('terms')<p class="text-destructive text-xs">{{ $message }}</p>@enderror

                        <button type="submit"
                                class="w-full bg-primary hover:bg-blue-800 text-white font-semibold py-3 rounded-lg transition">
                            Créer mon compte
                        </button>

                        <p class="text-center text-sm text-muted-foreground">
                            Déjà inscrit ?
                            <a href="{{ route('login') }}" class="text-primary hover:underline font-medium">Se connecter</a>
                        </p>
                    </form>
                </div>

                {{-- ─── Récapitulatif --}}
                <div class="space-y-4">
                    <div class="bg-white rounded-xl border border-border p-6 shadow-sm">
                        <h3 class="font-bold text-lg text-foreground mb-4">Votre abonnement</h3>
                        <div id="price-summary" class="text-center py-4">
                            <p class="text-muted-foreground text-sm">Sélectionnez votre niveau pour voir le tarif</p>
                        </div>
                    </div>

                    <div class="bg-secondary rounded-xl p-6">
                        <h3 class="font-bold text-foreground mb-3">✅ Ce que vous obtenez :</h3>
                        <ul class="space-y-2 text-sm text-muted-foreground">
                            <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-success"></i> Accès à toutes les matières du niveau</li>
                            <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-success"></i> Cours PDF et vidéos en illimité</li>
                            <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-success"></i> Participation aux sessions live</li>
                            <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-success"></i> Support des professeurs qualifiés</li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function togglePassword(fieldId, btn) {
    const field = document.getElementById(fieldId);
    const icon = btn.querySelector('[data-lucide]');
    field.type = field.type === 'password' ? 'text' : 'password';
    icon.setAttribute('data-lucide', field.type === 'password' ? 'eye' : 'eye-off');
    lucide.createIcons();
}

function updatePrice(select) {
    const option = select.options[select.selectedIndex];
    const summary = document.getElementById('price-summary');
    if (option.value) {
        summary.innerHTML = `
            <div class="text-4xl font-bold text-primary mb-1">${option.dataset.formatted}</div>
            <p class="text-muted-foreground text-sm">par trimestre — ${option.text}</p>
        `;
    }
}
</script>
@endpush
