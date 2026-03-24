@extends('layouts.app')

@section('title', 'Confirmation')

@section('content')
<div class="min-h-screen bg-background flex items-center justify-center py-12 px-4">
    <div class="max-w-2xl w-full">
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-primary hover:opacity-80">
                <svg width="32" height="32" viewBox="0 0 36 36" fill="none"><rect width="36" height="36" rx="8" fill="#1B4F8A"/><text x="18" y="24" font-family="Poppins,sans-serif" font-size="16" font-weight="700" fill="white" text-anchor="middle">e</text></svg>
            <span class="text-2xl font-bold text-primary">e-cours-sn</span>
            </a>
        </div>

        <div class="bg-white rounded-xl border border-border p-12 text-center shadow-sm">
            <div class="w-20 h-20 bg-success/10 rounded-full flex items-center justify-center mx-auto mb-6">
                <i data-lucide="check-circle" class="w-12 h-12 text-success"></i>
            </div>

            <h1 class="text-3xl font-bold text-foreground mb-4">Demande envoyée avec succès !</h1>

            <div class="space-y-4 mb-8">
                <p class="text-muted-foreground">
                    Votre preuve de paiement a bien été reçue. Notre équipe va valider votre inscription
                    dans les prochaines <strong class="text-foreground">2 heures</strong>.
                </p>
                <div class="flex items-center justify-center gap-2 text-muted-foreground">
                    <i data-lucide="mail" class="w-5 h-5"></i>
                    <p>Vous recevrez un email de confirmation à <strong class="text-foreground">{{ $email }}</strong></p>
                </div>
            </div>

            <div class="bg-secondary rounded-xl p-6 mb-8 text-left">
                <h3 class="font-bold mb-2">Besoin d'aide ?</h3>
                <p class="text-sm text-muted-foreground mb-3">Notre équipe est disponible pour répondre à vos questions</p>
                <div class="space-y-1 text-sm">
                    <p>📧 Email : <a href="mailto:support@e-cours-sn.sn" class="text-primary hover:underline">support@e-cours-sn.sn</a></p>
                    <p>📱 Téléphone : <a href="tel:+221338888888" class="text-primary hover:underline">+221 33 XXX XX XX</a></p>
                </div>
            </div>

            <a href="{{ route('home') }}"
               class="inline-block border border-border text-foreground hover:bg-secondary px-8 py-3 rounded-lg font-medium transition">
                Retour à l'accueil
            </a>
        </div>

        <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach([
                ['num'=>'1️⃣', 'text'=>'Validation du paiement par notre équipe'],
                ['num'=>'2️⃣', 'text'=>'Envoi des identifiants de connexion par email'],
                ['num'=>'3️⃣', 'text'=>'Accès immédiat à toute la plateforme'],
            ] as $step)
            <div class="bg-white rounded-xl border border-border p-4 text-center">
                <div class="text-3xl mb-2">{{ $step['num'] }}</div>
                <p class="text-sm text-muted-foreground">{{ $step['text'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
