@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
<div class="min-h-screen bg-background flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-md">
        {{-- Logo --}}
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-primary hover:opacity-80">
                <svg width="40" height="40" viewBox="0 0 36 36" fill="none"><rect width="36" height="36" rx="8" fill="#1B4F8A"/><text x="18" y="24" font-family="Poppins,sans-serif" font-size="16" font-weight="700" fill="white" text-anchor="middle">e</text></svg>
                <span class="text-3xl font-bold text-primary">e-cours-sn</span>
            </a>
        </div>

        <div class="bg-white rounded-xl border border-border p-8 shadow-sm">
            <h1 class="text-2xl font-bold text-center text-foreground mb-1">Se connecter</h1>
            <p class="text-muted-foreground text-center mb-6">Accédez à votre espace d'apprentissage</p>

            <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-foreground mb-1">Adresse email</label>
                    <input type="email" id="email" name="email"
                           value="{{ old('email') }}"
                           placeholder="votre@email.sn"
                           required autofocus
                           class="w-full border border-border rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary bg-white @error('email') border-destructive @enderror">
                    @error('email')
                        <p class="text-destructive text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="password" class="block text-sm font-medium text-foreground">Mot de passe</label>
                        <a href="#" class="text-sm text-primary hover:underline">Mot de passe oublié ?</a>
                    </div>
                    <div class="relative">
                        <input type="password" id="password" name="password"
                               required
                               class="w-full border border-border rounded-lg px-3 py-2.5 pr-10 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary bg-white">
                        <button type="button" onclick="togglePassword('password', this)"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-muted-foreground hover:text-foreground">
                            <i data-lucide="eye" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" id="remember" name="remember"
                           class="w-4 h-4 text-primary rounded border-border">
                    <label for="remember" class="text-sm text-foreground">Se souvenir de moi</label>
                </div>

                <button type="submit"
                        class="w-full bg-primary hover:bg-blue-800 text-white font-semibold py-3 rounded-lg transition">
                    Se connecter
                </button>
            </form>

            <p class="text-center text-muted-foreground text-sm mt-6">
                Pas encore de compte ?
                <a href="{{ route('register') }}" class="text-primary hover:underline font-medium">S'inscrire</a>
            </p>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function togglePassword(fieldId, btn) {
    const field = document.getElementById(fieldId);
    const icon = btn.querySelector('[data-lucide]');
    if (field.type === 'password') {
        field.type = 'text';
        icon.setAttribute('data-lucide', 'eye-off');
    } else {
        field.type = 'password';
        icon.setAttribute('data-lucide', 'eye');
    }
    lucide.createIcons();
}
</script>
@endpush
