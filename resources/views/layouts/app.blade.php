<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'e-cours-sn') — e-cours-sn</title>

    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Poppins', 'sans-serif'] },
                    colors: {
                        primary:     { DEFAULT: '#1B4F8A', foreground: '#ffffff' },
                        accent:      { DEFAULT: '#F5A623', foreground: '#ffffff' },
                        secondary:   { DEFAULT: '#EAF2FB', foreground: '#1B4F8A' },
                        success:     { DEFAULT: '#28A745', foreground: '#ffffff' },
                        warning:     { DEFAULT: '#FFC107', foreground: '#212121' },
                        destructive: { DEFAULT: '#DC3545', foreground: '#ffffff' },
                        muted:       { DEFAULT: '#6C757D', foreground: '#6C757D' },
                        background:  '#F8F9FA',
                        foreground:  '#212121',
                        border:      'rgba(0,0,0,0.1)',
                    },
                    borderRadius: { DEFAULT: '0.5rem' }
                }
            }
        }
    </script>

    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #F8F9FA; color: #212121; }

        /* Sidebar links — remplacement de @apply non supporté par Tailwind CDN */
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            color: #212121;
            transition: background-color 0.15s;
            width: 100%;
            text-decoration: none;
        }
        .sidebar-link:hover { background-color: #EAF2FB; }
        .sidebar-link.active { background-color: #1B4F8A; color: #ffffff; }

        /* Classes utilitaires custom pour Tailwind CDN (safelist manuel) */
        .bg-primary      { background-color: #1B4F8A !important; }
        .bg-accent       { background-color: #F5A623 !important; }
        .bg-secondary    { background-color: #EAF2FB !important; }
        .bg-success      { background-color: #28A745 !important; }
        .bg-warning      { background-color: #FFC107 !important; }
        .bg-destructive  { background-color: #DC3545 !important; }
        .bg-background   { background-color: #F8F9FA !important; }
        .bg-foreground   { background-color: #212121 !important; }
        .text-primary          { color: #1B4F8A !important; }
        .text-accent           { color: #F5A623 !important; }
        .text-success          { color: #28A745 !important; }
        .text-destructive      { color: #DC3545 !important; }
        .text-foreground       { color: #212121 !important; }
        .text-muted-foreground { color: #6C757D !important; }
        .border-border         { border-color: rgba(0,0,0,0.1) !important; }
        .border-primary        { border-color: #1B4F8A !important; }
        .border-destructive    { border-color: #DC3545 !important; }
        .border-accent         { border-color: #F5A623 !important; }
        .hover\:bg-secondary:hover  { background-color: #EAF2FB !important; }
        .hover\:text-primary:hover  { color: #1B4F8A !important; }
        .hover\:text-foreground:hover { color: #212121 !important; }
        .hover\:text-destructive:hover { color: #DC3545 !important; }
        .hover\:text-success:hover  { color: #28A745 !important; }
        .focus\:border-primary:focus { border-color: #1B4F8A !important; }
        .focus\:ring-primary\/50:focus { --tw-ring-color: rgba(27,79,138,0.5); }
        .bg-success\/10  { background-color: rgba(40,167,69,0.10) !important; }
        .hover\:bg-secondary\/30:hover { background-color: rgba(234,242,251,0.3) !important; }
        .hover\:bg-secondary\/40:hover { background-color: rgba(234,242,251,0.4) !important; }
        .hover\:border-primary\/50:hover { border-color: rgba(27,79,138,0.5) !important; }
        .border-primary\/30 { border-color: rgba(27,79,138,0.3) !important; }
    </style>

    @stack('styles')
</head>
<body class="min-h-screen" style="background-color:#F8F9FA; color:#212121;">

    @if(session('success'))
        <div id="flash-success" class="fixed top-4 right-4 z-[100] bg-success text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-2 max-w-sm">
            <i data-lucide="check-circle" class="w-5 h-5 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('warning'))
        <div id="flash-warning" class="fixed top-4 right-4 z-[100] bg-warning px-6 py-3 rounded-lg shadow-lg flex items-center gap-2 max-w-sm" style="color:#212121">
            <i data-lucide="alert-triangle" class="w-5 h-5 shrink-0"></i>
            <span>{{ session('warning') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div id="flash-error" class="fixed top-4 right-4 z-[100] bg-destructive text-white px-6 py-3 rounded-lg shadow-lg max-w-sm">
            <div class="flex items-center gap-2 mb-1">
                <i data-lucide="x-circle" class="w-5 h-5"></i>
                <strong>Erreur(s) :</strong>
            </div>
            <ul class="text-sm list-disc ml-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')

    <script>
        lucide.createIcons();
        setTimeout(() => {
            ['flash-success','flash-warning','flash-error'].forEach(id => {
                const el = document.getElementById(id);
                if (el) {
                    el.style.transition = 'opacity 0.5s';
                    el.style.opacity = '0';
                    setTimeout(() => el.remove(), 500);
                }
            });
        }, 4000);
    </script>

    @stack('scripts')
</body>
</html>
