{{-- resources/views/partials/sidebar-admin.blade.php --}}
<aside class="hidden lg:flex flex-col w-64 bg-white border-r border-border min-h-screen shrink-0">
    <div class="p-6 flex flex-col h-full">
        <a href="{{ route('home') }}" class="flex items-center gap-2 text-primary mb-8">
            <svg width="32" height="32" viewBox="0 0 36 36" fill="none"><rect width="36" height="36" rx="8" fill="#1B4F8A"/><text x="18" y="24" font-family="Poppins,sans-serif" font-size="16" font-weight="700" fill="white" text-anchor="middle">e</text></svg>
            <span class="text-xl font-bold text-primary">e-cours-sn</span>
        </a>

        <div class="flex flex-col items-center mb-8 pb-8 border-b border-border">
            <div class="w-20 h-20 rounded-full bg-destructive flex items-center justify-center text-white text-2xl font-bold mb-3">
                AD
            </div>
            <p class="font-bold text-foreground">Administrateur</p>
            <span class="mt-2 inline-block bg-destructive text-white text-xs px-3 py-1 rounded-full">Admin</span>
        </div>

        <nav class="space-y-1 flex-1">
            <a href="{{ route('admin.dashboard') }}"
               class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i data-lucide="bar-chart-2" class="w-5 h-5"></i>
                <span>Tableau de bord</span>
            </a>
            <a href="{{ route('admin.user.students') }}"
               class="sidebar-link {{ request()->routeIs('admin.user.students') ? 'active' : '' }}">
                <i data-lucide="users" class="w-5 h-5"></i>
                <span>Élèves</span>
            </a>
            <a href="{{ route('admin.user.teachers') }}"
               class="sidebar-link {{ request()->routeIs('admin.user.teachers') ? 'active' : '' }}">
                <i data-lucide="user-check" class="w-5 h-5"></i>
                <span>Professeurs</span>
            </a>
            <a href="{{ route('admin.payment.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.payment.*') ? 'active' : '' }}">
                <i data-lucide="credit-card" class="w-5 h-5"></i>
                <span>Paiements</span>
            </a>
        </nav>

        <div class="border-t border-border pt-4 mt-4">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sidebar-link w-full text-destructive hover:bg-red-50">
                    <i data-lucide="log-out" class="w-5 h-5"></i>
                    <span>Déconnexion</span>
                </button>
            </form>
        </div>
    </div>
</aside>
