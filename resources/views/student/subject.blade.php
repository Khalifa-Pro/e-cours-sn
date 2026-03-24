@extends('layouts.app')

@section('title', $subject->name)

@section('content')
<div class="min-h-screen bg-background">
    <header class="bg-white border-b border-border">
        <div class="container mx-auto px-4 py-4 flex items-center gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-primary hover:opacity-80">
                <svg width="32" height="32" viewBox="0 0 36 36" fill="none"><rect width="36" height="36" rx="8" fill="#1B4F8A"/><text x="18" y="24" font-family="Poppins,sans-serif" font-size="16" font-weight="700" fill="white" text-anchor="middle">e</text></svg>
            <span class="text-2xl font-bold text-primary">e-cours-sn</span>
            </a>
        </div>
    </header>

    <div class="container mx-auto px-4 py-8">
        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-sm text-muted-foreground mb-6">
            <a href="{{ route('student.dashboard') }}" class="hover:text-primary">Tableau de bord</a>
            <i data-lucide="chevron-right" class="w-4 h-4"></i>
            <span class="text-foreground font-medium">{{ $subject->name }}</span>
        </div>

        {{-- Subject header --}}
        <div class="flex items-center gap-6 mb-8">
            <div class="w-20 h-20 rounded-full flex items-center justify-center text-4xl"
                 style="background-color: {{ $subject->color }}20">
                {{ $subject->icon }}
            </div>
            <div>
                <h1 class="text-3xl font-bold text-foreground mb-1">{{ $subject->name }}</h1>
                <p class="text-muted-foreground">{{ $courses->count() }} cours disponibles</p>
            </div>
        </div>

        {{-- Upcoming live session --}}
        @if($upcomingSession)
        <div class="bg-white border-2 border-accent rounded-xl p-6 mb-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 bg-accent rounded-lg flex items-center justify-center">
                        <i data-lucide="video" class="w-8 h-8 text-white"></i>
                    </div>
                    <div>
                        <span class="inline-block bg-accent text-white text-xs px-3 py-1 rounded-full mb-2">Prochaine session live</span>
                        <h3 class="text-xl font-bold text-foreground">{{ $upcomingSession->title }}</h3>
                        <p class="text-muted-foreground text-sm">
                            {{ \Carbon\Carbon::parse($upcomingSession->scheduled_at)->format('D d M \à H\hi') }}
                            @if($upcomingSession->duration) — {{ $upcomingSession->duration }} @endif
                            — Prof. {{ $upcomingSession->teacher->full_name }}
                        </p>
                    </div>
                </div>
                <a href="{{ $upcomingSession->meet_link }}" target="_blank"
                   class="bg-accent hover:bg-yellow-500 text-white px-5 py-2.5 rounded-lg font-medium transition flex items-center gap-2">
                    <i data-lucide="video" class="w-4 h-4"></i>
                    Rejoindre
                </a>
            </div>
        </div>
        @endif

        {{-- Filters --}}
        <div class="flex gap-2 mb-6 flex-wrap">
            @foreach([
                ['value'=>'all',   'label'=>'Tous'],
                ['value'=>'pdf',   'label'=>'PDF'],
                ['value'=>'video', 'label'=>'Vidéo'],
                ['value'=>'live',  'label'=>'Live'],
            ] as $f)
            <a href="{{ request()->fullUrlWithQuery(['type' => $f['value']]) }}"
               class="px-4 py-2 rounded-lg text-sm font-medium transition
                      {{ $filter === $f['value'] ? 'bg-primary text-white' : 'bg-white border border-border text-foreground hover:bg-secondary' }}">
                {{ $f['label'] }}
            </a>
            @endforeach
        </div>

        {{-- Courses list --}}
        @forelse($courses as $course)
        <a href="{{ route('student.course.show', $course) }}"
           class="bg-white rounded-xl border border-border p-5 mb-4 flex items-start gap-4 hover:shadow-md transition group block">
            <div class="w-14 h-14 rounded-xl flex items-center justify-center text-2xl shrink-0
                {{ $course->type === 'pdf' ? 'bg-blue-100' : ($course->type === 'video' ? 'bg-green-100' : 'bg-yellow-100') }}">
                {{ $course->type_icon }}
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h3 class="font-bold text-foreground group-hover:text-primary transition">{{ $course->title }}</h3>
                        <p class="text-sm text-muted-foreground mt-1">{{ $course->description }}</p>
                        <div class="flex items-center gap-3 mt-2 text-xs text-muted-foreground">
                            <span>{{ $course->niveau->name }}</span>
                            <span>•</span>
                            <span>Par {{ $course->teacher->full_name }}</span>
                            <span>•</span>
                            <span>{{ $course->created_at->diffForHumans() }}</span>
                            @if($course->isLive() && $course->scheduled_at)
                            <span>•</span>
                            <span class="text-accent font-medium">
                                {{ \Carbon\Carbon::parse($course->scheduled_at)->format('D d M \à H\hi') }}
                            </span>
                            @endif
                        </div>
                    </div>
                    <span class="shrink-0 text-xs font-medium px-3 py-1 rounded-full
                        {{ $course->type === 'live' ? 'bg-yellow-100 text-accent border border-accent' :
                           ($course->type === 'pdf' ? 'bg-blue-100 text-primary border border-primary' : 'bg-green-100 text-success border border-success') }}">
                        {{ $course->type_label }}
                    </span>
                </div>
            </div>
        </a>
        @empty
        <div class="bg-white rounded-xl border border-border p-12 text-center">
            <i data-lucide="inbox" class="w-16 h-16 text-muted-foreground mx-auto mb-4"></i>
            <p class="text-foreground font-semibold mb-2">Aucun cours trouvé</p>
            <p class="text-muted-foreground text-sm">Il n'y a pas encore de cours pour ce filtre.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
