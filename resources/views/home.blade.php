@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
{{-- ─── NAVBAR ─────────────────────────────────── --}}
<header class="bg-white border-b border-border sticky top-0 z-50">
    <nav class="container mx-auto px-4 py-4 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <svg width="32" height="32" viewBox="0 0 36 36" fill="none"><rect width="36" height="36" rx="8" fill="#1B4F8A"/><text x="18" y="24" font-family="Poppins,sans-serif" font-size="16" font-weight="700" fill="white" text-anchor="middle">e</text></svg>
            <span class="text-2xl font-bold text-primary">e-cours-sn</span>
        </div>
        <div class="hidden md:flex items-center gap-6">
            <a href="#accueil"  class="text-foreground hover:text-primary transition">Accueil</a>
            <a href="#niveaux"  class="text-foreground hover:text-primary transition">Niveaux</a>
            <a href="#apropos"  class="text-foreground hover:text-primary transition">À propos</a>
            <a href="{{ route('login') }}" class="text-foreground hover:text-primary transition">Se connecter</a>
            <a href="{{ route('register') }}"
               class="bg-accent hover:bg-yellow-500 text-white font-medium px-5 py-2 rounded-lg transition">
                S'inscrire
            </a>
        </div>
        {{-- Mobile menu toggle --}}
        <button class="md:hidden" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')">
            <i data-lucide="menu" class="w-6 h-6"></i>
        </button>
    </nav>
    <div id="mobile-menu" class="hidden md:hidden px-4 pb-4 space-y-2 border-t border-border">
        <a href="{{ route('login') }}"    class="block py-2 text-foreground hover:text-primary">Se connecter</a>
        <a href="{{ route('register') }}" class="block py-2 text-accent font-semibold">S'inscrire</a>
    </div>
</header>

{{-- ─── HERO ────────────────────────────────────── --}}
<section id="accueil" class="bg-gradient-to-br from-secondary to-white py-20">
    <div class="container mx-auto px-4">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div>
                <h1 class="text-4xl md:text-5xl font-bold text-foreground mb-4">
                    Réussissez vos études avec <span class="text-primary">e-cours-sn</span>
                </h1>
                <p class="text-xl text-muted-foreground mb-8">
                    La plateforme e-learning pour les élèves du collège et du lycée au Sénégal.
                    Cours en ligne, sessions live et contenus de qualité.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('register') }}"
                       class="bg-accent hover:bg-yellow-500 text-white font-semibold px-6 py-3 rounded-lg transition text-lg">
                        Commencer maintenant
                    </a>
                    <a href="#niveaux"
                       class="border border-border text-foreground hover:bg-secondary font-semibold px-6 py-3 rounded-lg transition text-lg">
                        Voir les cours
                    </a>
                </div>
            </div>
            <div class="hidden md:block">
                <img src="./assets/img/coursenligne.jpg"
                     alt="Étudiants africains avec tablette"
                     class="rounded-xl shadow-2xl w-full object-cover h-80">
            </div>
        </div>
    </div>
</section>

{{-- ─── FEATURES ────────────────────────────────── --}}
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            @foreach([
                ['icon'=>'book-open',    'label'=>'Cours PDF & Vidéo',    'color'=>'text-primary'],
                ['icon'=>'video',        'label'=>'Sessions Live',         'color'=>'text-accent'],
                ['icon'=>'credit-card',  'label'=>'Paiement Mobile Money', 'color'=>'text-success'],
                ['icon'=>'clock',        'label'=>'Accès 24h/24',          'color'=>'text-primary'],
            ] as $f)
            <div>
                <div class="w-16 h-16 bg-secondary rounded-full flex items-center justify-center mx-auto mb-3">
                    <i data-lucide="{{ $f['icon'] }}" class="w-8 h-8 {{ $f['color'] }}"></i>
                </div>
                <p class="font-semibold text-foreground">{{ $f['label'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ─── NIVEAUX ─────────────────────────────────── --}}
<section id="niveaux" class="py-16">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-foreground mb-4">Choisissez votre niveau</h2>
            <p class="text-muted-foreground">De la 6ème à la Terminale, nous accompagnons tous les élèves</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($niveaux as $niveau)
            <div class="bg-white rounded-xl border border-border p-6 hover:shadow-lg transition-shadow cursor-pointer">
                <div class="text-center">
                    <div class="w-16 h-16 bg-secondary rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="graduation-cap" class="w-8 h-8 text-primary"></i>
                    </div>
                    <h3 class="text-xl font-bold text-foreground mb-2">{{ $niveau->name }}</h3>
                    <p class="text-muted-foreground text-sm mb-4">Toutes les matières</p>
                    <p class="text-2xl font-bold text-primary mb-4">{{ $niveau->formatted_price }}</p>
                    <p class="text-sm text-muted-foreground mb-4">par trimestre</p>
                    <a href="{{ route('register') }}"
                       class="block w-full bg-primary hover:bg-blue-800 text-white text-center py-2 rounded-lg transition font-medium">
                        S'inscrire
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ─── MATIERES ────────────────────────────────── --}}
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-foreground mb-4">Nos matières</h2>
            <p class="text-muted-foreground">Des cours de qualité dans toutes les disciplines</p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($subjects as $subject)
            <div class="bg-secondary rounded-xl p-4 flex items-center gap-3 hover:shadow-md transition">
                <div class="w-12 h-12 rounded-full flex items-center justify-center text-2xl"
                     style="background-color: {{ $subject->color }}20">
                    {{ $subject->icon }}
                </div>
                <div>
                    <p class="font-semibold text-foreground text-sm">{{ $subject->name }}</p>
                    <p class="text-xs text-muted-foreground">{{ $subject->courses_count }} cours</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ─── TÉMOIGNAGES ─────────────────────────────── --}}
<section id="apropos" class="py-16">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-foreground mb-4">Ce que disent nos élèves</h2>
        </div>
        <div class="grid md:grid-cols-3 gap-6">
            @foreach($testimonials as $t)
            <div class="bg-white rounded-xl border border-border p-6">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 rounded-full bg-primary flex items-center justify-center text-white font-bold">
                        {{ $t['initials'] }}
                    </div>
                    <div>
                        <p class="font-bold text-foreground">{{ $t['name'] }}</p>
                        <p class="text-sm text-muted-foreground">{{ $t['niveau'] ?? $t['role'] ?? '' }}</p>
                    </div>
                </div>
                <p class="text-muted-foreground text-sm leading-relaxed">{{ $t['text'] }}</p>
                <div class="flex gap-1 mt-3">
                    @for($i = 0; $i < 5; $i++)
                    <i data-lucide="star" class="w-4 h-4 text-accent fill-current"></i>
                    @endfor
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ─── CTA ─────────────────────────────────────── --}}
<section class="py-20 bg-primary text-white text-center">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold mb-4">Prêt à commencer votre apprentissage ?</h2>
        <p class="text-xl mb-8 opacity-90">Rejoignez des milliers d'élèves qui réussissent grâce à e-cours-sn</p>
        <a href="{{ route('register') }}"
           class="bg-accent hover:bg-yellow-500 text-white font-semibold px-8 py-4 rounded-lg transition text-lg inline-block">
            S'inscrire maintenant
        </a>
    </div>
</section>

{{-- ─── FOOTER ──────────────────────────────────── --}}
<footer class="bg-foreground text-white py-12">
    <div class="container mx-auto px-4">
        <div class="grid md:grid-cols-4 gap-8 mb-8">
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <i data-lucide="graduation-cap" class="w-6 h-6 text-accent"></i>
                    <span class="text-xl font-bold">e-cours-sn</span>
                </div>
                <p class="text-gray-400 text-sm">Démocratiser l'éducation numérique au Sénégal 🇸🇳</p>
            </div>
            <div>
                <h4 class="font-bold mb-3">Navigation</h4>
                <ul class="space-y-2 text-gray-400 text-sm">
                    <li><a href="{{ route('home') }}"     class="hover:text-white transition">Accueil</a></li>
                    <li><a href="{{ route('register') }}" class="hover:text-white transition">S'inscrire</a></li>
                    <li><a href="{{ route('login') }}"    class="hover:text-white transition">Se connecter</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold mb-3">Contact</h4>
                <ul class="space-y-2 text-gray-400 text-sm">
                    <li>📧 support@e-cours-sn.sn</li>
                    <li>📱 +221 33 XXX XX XX</li>
                    <li>🌍 Dakar, Sénégal</li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold mb-3">Paiements acceptés</h4>
                <div class="flex gap-3 text-2xl">
                    <img style="border-radius: 25px;" src="./assets/img/wave.jpg" alt="Wave" title="Wave" class="w-8 h-8">
                    <img style="border-radius: 25px;" src="./assets/img/om.png" alt="Orange Money" title="Orange Money" class="w-8 h-8">
                    <img style="border-radius: 25px;" src="./assets/img/mixx.png" alt="Mixx by Yas" title="Mixx by Yas" class="w-8 h-8">
                </div>
            </div>
        </div>
        <div class="border-t border-gray-700 pt-6 text-center text-gray-400 text-sm">
            © {{ date('Y') }} e-cours-sn Sénégal. Tous droits réservés.
        </div>
    </div>
</footer>
@endsection
