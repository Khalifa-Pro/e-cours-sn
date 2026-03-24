{{-- resources/views/partials/sidebar-teacher.blade.php --}}
<aside class="hidden lg:flex flex-col w-64 bg-white border-r border-border min-h-screen shrink-0">
    <div class="p-6 flex flex-col h-full">
        <a href="{{ route('home') }}" class="flex items-center gap-2 text-primary mb-8">
            <svg width="32" height="32" viewBox="0 0 36 36" fill="none"><rect width="36" height="36" rx="8" fill="#1B4F8A"/><text x="18" y="24" font-family="Poppins,sans-serif" font-size="16" font-weight="700" fill="white" text-anchor="middle">e</text></svg>
            <span class="text-xl font-bold text-primary">e-cours-sn</span>
        </a>

        <div class="flex flex-col items-center mb-8 pb-8 border-b border-border">
            <div class="w-20 h-20 rounded-full bg-accent flex items-center justify-center text-white text-2xl font-bold mb-3">
                {{ auth()->user()->initials }}
            </div>
            <p class="font-bold text-foreground">{{ auth()->user()->full_name }}</p>
            <span class="mt-2 inline-block bg-accent text-white text-xs px-3 py-1 rounded-full">Professeur</span>
        </div>

        <nav class="space-y-1 flex-1">
            <a href="{{ route('teacher.dashboard') }}"
               class="sidebar-link {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}">
                <i data-lucide="book-open" class="w-5 h-5"></i>
                <span>Tableau de bord</span>
            </a>
            <a href="{{ route('teacher.course.create') }}"
               class="sidebar-link {{ request()->routeIs('teacher.course.create') ? 'active' : '' }}">
                <i data-lucide="plus-circle" class="w-5 h-5"></i>
                <span>Nouveau cours</span>
            </a>
            <a href="#" class="sidebar-link">
                <i data-lucide="video" class="w-5 h-5"></i>
                <span>Sessions Live</span>
            </a>
            <a href="#" class="sidebar-link">
                <i data-lucide="users" class="w-5 h-5"></i>
                <span>Mes élèves</span>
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
