@extends('layouts.app')

@section('title', $course->title)

@section('content')
<div class="min-h-screen bg-background">
    <header class="bg-white border-b border-border">
        <div class="container mx-auto px-4 py-4">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-primary hover:opacity-80">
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
            <a href="{{ route('student.subject.show', $course->subject->slug) }}" class="hover:text-primary">
                {{ $course->subject->name }}
            </a>
            <i data-lucide="chevron-right" class="w-4 h-4"></i>
            <span class="text-foreground font-medium truncate">{{ $course->title }}</span>
        </div>

        <div class="max-w-4xl">
            {{-- Course header --}}
            <div class="mb-8">
                <div class="flex items-center gap-3 mb-4">
                    <span class="px-3 py-1 rounded-full text-sm font-medium border
                        {{ $course->type === 'live' ? 'border-accent text-accent bg-yellow-50' :
                           ($course->type === 'pdf'  ? 'border-primary text-primary bg-blue-50' :
                                                       'border-success text-success bg-green-50') }}
                        flex items-center gap-1.5">
                        <span class="text-base">{{ $course->type_icon }}</span>
                        {{ $course->type_label }}
                    </span>
                    <span class="px-3 py-1 rounded-full bg-secondary text-primary text-sm font-medium">
                        {{ $course->niveau->name }}
                    </span>
                </div>

                <h1 class="text-3xl md:text-4xl font-bold text-foreground mb-4">{{ $course->title }}</h1>

                <div class="flex flex-wrap items-center gap-4 text-muted-foreground text-sm">
                    <span>{{ $course->subject->name }}</span>
                    <span>•</span>
                    <span>Par {{ $course->teacher->full_name }}</span>
                    <span>•</span>
                    <span>{{ $course->created_at->format('d F Y') }}</span>
                    @if($course->isLive() && $course->scheduled_at)
                    <span>•</span>
                    <span class="text-accent font-medium">
                        {{ \Carbon\Carbon::parse($course->scheduled_at)->format('D d M \à H\hi') }}
                    </span>
                    @endif
                </div>
            </div>

            {{-- Description --}}
            <div class="bg-white rounded-xl border border-border p-6 mb-6 shadow-sm">
                <h2 class="font-bold text-lg text-foreground mb-3">Description du cours</h2>
                <p class="text-muted-foreground leading-relaxed">{{ $course->description }}</p>
            </div>

            {{-- Content based on type --}}
            @if($course->isPdf())
            <div class="bg-white rounded-xl border border-border p-6 shadow-sm">
                <h2 class="font-bold text-lg text-foreground mb-4 flex items-center gap-2">
                    <span class="text-xl">📄</span> Document PDF
                </h2>
                @if($course->pdf_url)
                <div class="flex gap-3">
                    <a href="{{ $course->pdf_url }}" target="_blank"
                       class="flex items-center gap-2 bg-primary hover:bg-blue-800 text-white px-5 py-2.5 rounded-lg transition font-medium">
                        <i data-lucide="eye" class="w-4 h-4"></i>
                        Consulter le PDF
                    </a>
                    <a href="{{ $course->pdf_url }}" download
                       class="flex items-center gap-2 border border-border text-foreground hover:bg-secondary px-5 py-2.5 rounded-lg transition font-medium">
                        <i data-lucide="download" class="w-4 h-4"></i>
                        Télécharger
                    </a>
                </div>
                @else
                <div class="text-center py-8 text-muted-foreground">
                    <i data-lucide="file-x" class="w-12 h-12 mx-auto mb-2"></i>
                    <p>Fichier PDF non disponible pour le moment.</p>
                </div>
                @endif
            </div>

            @elseif($course->isVideo())
            <div class="bg-white rounded-xl border border-border p-6 shadow-sm">
                <h2 class="font-bold text-lg text-foreground mb-4 flex items-center gap-2">
                    <span class="text-xl">🎬</span> Vidéo du cours
                </h2>
                @if($course->video_url)
                <div class="aspect-video rounded-lg overflow-hidden bg-black mb-4">
                    <iframe src="{{ $course->video_url }}"
                            class="w-full h-full"
                            allowfullscreen
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture">
                    </iframe>
                </div>
                <a href="{{ $course->video_url }}" target="_blank"
                   class="inline-flex items-center gap-2 border border-border text-foreground hover:bg-secondary px-4 py-2 rounded-lg transition text-sm">
                    <i data-lucide="external-link" class="w-4 h-4"></i>
                    Ouvrir dans un nouvel onglet
                </a>
                @else
                <div class="text-center py-8 text-muted-foreground">
                    <i data-lucide="video-off" class="w-12 h-12 mx-auto mb-2"></i>
                    <p>Vidéo non disponible pour le moment.</p>
                </div>
                @endif
            </div>

            @elseif($course->isLive())
            <div class="bg-white rounded-xl border border-border p-6 shadow-sm">
                <h2 class="font-bold text-lg text-foreground mb-4 flex items-center gap-2">
                    <span class="text-xl">📡</span> Session Live Google Meet
                </h2>
                <div class="bg-secondary rounded-xl p-6 text-center mb-4">
                    @if($course->scheduled_at)
                    <p class="text-lg font-bold text-foreground mb-1">
                        {{ \Carbon\Carbon::parse($course->scheduled_at)->format('D d M \à H\hi') }}
                    </p>
                    <p class="text-2xl font-bold text-primary mb-1">
                        {{ \Carbon\Carbon::parse($course->scheduled_at)->format('D d M \à H\hi') }}
                    </p>
                    @if($course->duration)
                    <p class="text-muted-foreground text-sm">Durée : {{ $course->duration }}</p>
                    @endif
                    @endif
                </div>

                @if($course->meet_link)
                <a href="{{ $course->meet_link }}" target="_blank"
                   class="flex items-center justify-center gap-2 bg-accent hover:bg-yellow-500 text-white px-6 py-3 rounded-lg font-semibold transition text-lg w-full">
                    <i data-lucide="video" class="w-5 h-5"></i>
                    Rejoindre la session live
                </a>
                @endif
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
