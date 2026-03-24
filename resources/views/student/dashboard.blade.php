@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
<div class="min-h-screen bg-background">
    {{-- Mobile header --}}
    <header class="lg:hidden bg-white border-b border-border sticky top-0 z-50">
        <div class="flex items-center justify-between p-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-primary">
                <svg width="24" height="24" viewBox="0 0 36 36" fill="none"><rect width="36" height="36" rx="8" fill="#1B4F8A"/><text x="18" y="24" font-family="Poppins,sans-serif" font-size="16" font-weight="700" fill="white" text-anchor="middle">e</text></svg>
                <span class="font-bold text-primary">e-cours-sn</span>
            </a>
            <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center text-white text-sm font-bold">
                {{ $user->initials }}
            </div>
        </div>
    </header>

    <div class="flex">
        @include('partials.sidebar-student')

        {{-- Main content --}}
        <main class="flex-1 p-6 lg:p-8">
            {{-- Greeting --}}
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-foreground">
                    Bonjour, {{ $user->first_name }} 👋
                </h1>
                <p class="text-muted-foreground mt-1">
                    {{ now()->format('d/m/Y') }}
                </p>
            </div>

            {{-- Stats cards --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                @foreach([
                    ['icon'=>'book-open',  'label'=>'Matières',        'value'=>$subjects->count(),          'bg'=>'bg-secondary',    'text'=>'text-primary'],
                    ['icon'=>'file-text',  'label'=>'Cours PDF',        'value'=>$recentCourses->where('type','pdf')->count(),   'bg'=>'bg-green-50',     'text'=>'text-success'],
                    ['icon'=>'video',      'label'=>'Vidéos',           'value'=>$recentCourses->where('type','video')->count(), 'bg'=>'bg-yellow-50',    'text'=>'text-accent'],
                    ['icon'=>'calendar',   'label'=>'Sessions Live',    'value'=>$upcomingSessions->count(),  'bg'=>'bg-purple-50',    'text'=>'text-purple-600'],
                ] as $stat)
                <div class="bg-white rounded-xl border border-border p-4 shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 {{ $stat['bg'] }} rounded-lg flex items-center justify-center">
                            <i data-lucide="{{ $stat['icon'] }}" class="w-5 h-5 {{ $stat['text'] }}"></i>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-foreground">{{ $stat['value'] }}</p>
                            <p class="text-xs text-muted-foreground">{{ $stat['label'] }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="grid lg:grid-cols-2 gap-6">
                {{-- Sessions Live à venir --}}
                <div class="bg-white rounded-xl border border-border p-6 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="font-bold text-foreground flex items-center gap-2">
                            <i data-lucide="video" class="w-5 h-5 text-accent"></i>
                            Prochaines Sessions Live
                        </h2>
                    </div>

                    @forelse($upcomingSessions as $session)
                    <div class="border border-border rounded-lg p-4 mb-3 last:mb-0 hover:shadow-sm transition">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="font-semibold text-foreground text-sm">{{ $session->title }}</p>
                                <p class="text-xs text-muted-foreground mt-1">{{ $session->subject->name }}</p>
                                <p class="text-xs text-muted-foreground mt-1">
                                    {{ \Carbon\Carbon::parse($session->scheduled_at)->format('D d M \à H\hi') }}
                                    @if($session->duration) — {{ $session->duration }} @endif
                                </p>
                            </div>
                            <a href="{{ $session->meet_link }}" target="_blank"
                               class="bg-accent hover:bg-yellow-500 text-white text-xs px-3 py-1.5 rounded-lg transition font-medium whitespace-nowrap">
                                Rejoindre
                            </a>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-8">
                        <i data-lucide="calendar-x" class="w-12 h-12 text-muted-foreground mx-auto mb-3"></i>
                        <p class="text-muted-foreground text-sm">Aucune session live prévue</p>
                    </div>
                    @endforelse
                </div>

                {{-- Cours récents --}}
                <div class="bg-white rounded-xl border border-border p-6 shadow-sm">
                    <h2 class="font-bold text-foreground flex items-center gap-2 mb-4">
                        <i data-lucide="book-open" class="w-5 h-5 text-primary"></i>
                        Cours récents
                    </h2>

                    @forelse($recentCourses as $course)
                    <a href="{{ route('student.course.show', $course) }}"
                       class="flex items-start gap-3 p-3 rounded-lg hover:bg-secondary transition mb-2 last:mb-0 group">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center shrink-0 text-lg
                            {{ $course->type === 'pdf' ? 'bg-blue-100' : ($course->type === 'video' ? 'bg-green-100' : 'bg-yellow-100') }}">
                            {{ $course->type_icon }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-medium text-foreground text-sm truncate group-hover:text-primary">{{ $course->title }}</p>
                            <p class="text-xs text-muted-foreground">{{ $course->subject->name }} — {{ $course->niveau->name }}</p>
                        </div>
                        <span class="text-xs font-medium px-2 py-1 rounded-full shrink-0
                            {{ $course->type === 'live' ? 'bg-yellow-100 text-accent' : 'bg-secondary text-primary' }}">
                            {{ $course->type_label }}
                        </span>
                    </a>
                    @empty
                    <div class="text-center py-8">
                        <i data-lucide="inbox" class="w-12 h-12 text-muted-foreground mx-auto mb-3"></i>
                        <p class="text-muted-foreground text-sm">Aucun cours disponible</p>
                    </div>
                    @endforelse
                </div>
            </div>

            {{-- Matières --}}
            <div class="mt-6 bg-white rounded-xl border border-border p-6 shadow-sm">
                <h2 class="font-bold text-foreground mb-4 flex items-center gap-2">
                    <i data-lucide="layers" class="w-5 h-5 text-primary"></i>
                    Mes matières
                </h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                    @foreach($subjects as $subject)
                    <a href="{{ route('student.subject.show', $subject->slug) }}"
                       class="flex flex-col items-center p-4 rounded-xl border border-border hover:shadow-md transition text-center group">
                        <div class="w-14 h-14 rounded-full flex items-center justify-center text-2xl mb-2"
                             style="background-color: {{ $subject->color }}20">
                            {{ $subject->icon }}
                        </div>
                        <p class="text-sm font-semibold text-foreground group-hover:text-primary">{{ $subject->name }}</p>
                        <p class="text-xs text-muted-foreground">{{ $subject->courses_count }} cours</p>
                    </a>
                    @endforeach
                </div>
            </div>
        </main>
    </div>
</div>
@endsection
