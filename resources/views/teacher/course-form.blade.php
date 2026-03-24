@extends('layouts.app')

@section('title', isset($course) ? 'Modifier le cours' : 'Créer un cours')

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
        <div class="max-w-4xl mx-auto">
            <div class="mb-8">
                <a href="{{ route('teacher.dashboard') }}" class="inline-flex items-center gap-2 text-muted-foreground hover:text-primary mb-4">
                    <i data-lucide="chevron-left" class="w-4 h-4"></i> Retour au tableau de bord
                </a>
                <h1 class="text-3xl font-bold text-foreground">
                    {{ isset($course) ? 'Modifier le cours' : 'Créer un nouveau cours' }}
                </h1>
                <p class="text-muted-foreground mt-1">
                    {{ isset($course) ? 'Mettez à jour les informations du cours.' : 'Remplissez les informations pour créer votre cours.' }}
                </p>
            </div>

            <form method="POST"
                  action="{{ isset($course) ? route('teacher.course.update', $course) : route('teacher.course.store') }}"
                  enctype="multipart/form-data"
                  id="course-form">
                @csrf
                @isset($course) @method('PUT') @endisset

                <div class="space-y-6">
                    {{-- Informations générales --}}
                    <div class="bg-white rounded-xl border border-border p-6 shadow-sm">
                        <h2 class="font-bold text-foreground mb-4">Informations générales</h2>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium mb-1">Titre du cours *</label>
                                <input type="text" name="title"
                                       value="{{ old('title', $course->title ?? '') }}"
                                       placeholder="Ex: Les équations du second degré"
                                       required
                                       class="w-full border border-border rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/50 bg-white @error('title') border-destructive @enderror">
                                @error('title')<p class="text-destructive text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-1">Description *</label>
                                <textarea name="description" rows="3" required
                                          placeholder="Décrivez brièvement le contenu du cours…"
                                          class="w-full border border-border rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/50 bg-white resize-none @error('description') border-destructive @enderror">{{ old('description', $course->description ?? '') }}</textarea>
                                @error('description')<p class="text-destructive text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium mb-1">Matière *</label>
                                    <select name="subject_id" required
                                            class="w-full border border-border rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/50 bg-white @error('subject_id') border-destructive @enderror">
                                        <option value="">Sélectionner une matière</option>
                                        @foreach($subjects as $subject)
                                        <option value="{{ $subject->id }}"
                                                {{ old('subject_id', $course->subject_id ?? '') == $subject->id ? 'selected' : '' }}>
                                            {{ $subject->icon }} {{ $subject->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('subject_id')<p class="text-destructive text-xs mt-1">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-1">Niveau *</label>
                                    <select name="niveau_id" required
                                            class="w-full border border-border rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/50 bg-white @error('niveau_id') border-destructive @enderror">
                                        <option value="">Sélectionner un niveau</option>
                                        @foreach($niveaux as $niveau)
                                        <option value="{{ $niveau->id }}"
                                                {{ old('niveau_id', $course->niveau_id ?? '') == $niveau->id ? 'selected' : '' }}>
                                            {{ $niveau->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('niveau_id')<p class="text-destructive text-xs mt-1">{{ $message }}</p>@enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Type de contenu --}}
                    <div class="bg-white rounded-xl border border-border p-6 shadow-sm">
                        <h2 class="font-bold text-foreground mb-4">Type de contenu</h2>
                        <div class="grid grid-cols-3 gap-4 mb-6">
                            @foreach([
                                ['value'=>'pdf',   'label'=>'PDF',          'icon'=>'file-text',  'desc'=>'Document PDF'],
                                ['value'=>'video', 'label'=>'Vidéo',        'icon'=>'video',       'desc'=>'Lien YouTube/Vimeo'],
                                ['value'=>'live',  'label'=>'Session Live', 'icon'=>'radio',       'desc'=>'Google Meet'],
                            ] as $t)
                            <label class="cursor-pointer">
                                <input type="radio" name="type" value="{{ $t['value'] }}"
                                       {{ old('type', $course->type ?? 'pdf') === $t['value'] ? 'checked' : '' }}
                                       class="sr-only peer" onchange="showContentFields(this.value)">
                                <div class="border-2 border-border rounded-xl p-4 text-center transition
                                            peer-checked:border-primary peer-checked:bg-secondary hover:border-primary/50">
                                    <i data-lucide="{{ $t['icon'] }}" class="w-8 h-8 text-primary mx-auto mb-2"></i>
                                    <p class="font-semibold text-sm">{{ $t['label'] }}</p>
                                    <p class="text-xs text-muted-foreground mt-1">{{ $t['desc'] }}</p>
                                </div>
                            </label>
                            @endforeach
                        </div>

                        {{-- PDF fields --}}
                        <div id="fields-pdf" class="content-fields">
                            <label class="block text-sm font-medium mb-1">Fichier PDF</label>
                            <div class="border-2 border-dashed border-border rounded-xl p-6 text-center cursor-pointer hover:border-primary/50 transition">
                                <input type="file" name="pdf" accept=".pdf" class="sr-only" id="pdf-input" onchange="showPdfName(this)">
                                <label for="pdf-input" class="cursor-pointer">
                                    <i data-lucide="upload" class="w-10 h-10 text-muted-foreground mx-auto mb-2"></i>
                                    <p id="pdf-label" class="text-muted-foreground text-sm">
                                        {{ isset($course) && $course->pdf_path ? 'PDF actuel : ' . basename($course->pdf_path) . ' (changer)' : 'Cliquez pour téléverser un PDF' }}
                                    </p>
                                    <p class="text-xs text-muted-foreground mt-1">PDF — Max 20 Mo</p>
                                </label>
                            </div>
                            @error('pdf')<p class="text-destructive text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        {{-- Video fields --}}
                        <div id="fields-video" class="content-fields hidden">
                            <label class="block text-sm font-medium mb-1">URL de la vidéo</label>
                            <input type="url" name="video_url"
                                   value="{{ old('video_url', $course->video_url ?? '') }}"
                                   placeholder="https://www.youtube.com/watch?v=..."
                                   class="w-full border border-border rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/50 bg-white @error('video_url') border-destructive @enderror">
                            @error('video_url')<p class="text-destructive text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        {{-- Live fields --}}
                        <div id="fields-live" class="content-fields hidden">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium mb-1">Lien Google Meet</label>
                                    <input type="url" name="meet_link"
                                           value="{{ old('meet_link', $course->meet_link ?? '') }}"
                                           placeholder="https://meet.google.com/abc-defg-hij"
                                           class="w-full border border-border rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/50 bg-white @error('meet_link') border-destructive @enderror">
                                    @error('meet_link')<p class="text-destructive text-xs mt-1">{{ $message }}</p>@enderror
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium mb-1">Date et heure</label>
                                        <input type="datetime-local" name="scheduled_at"
                                               value="{{ old('scheduled_at', isset($course) && $course->scheduled_at ? $course->scheduled_at->format('Y-m-d\TH:i') : '') }}"
                                               class="w-full border border-border rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/50 bg-white @error('scheduled_at') border-destructive @enderror">
                                        @error('scheduled_at')<p class="text-destructive text-xs mt-1">{{ $message }}</p>@enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium mb-1">Durée</label>
                                        <input type="text" name="duration"
                                               value="{{ old('duration', $course->duration ?? '') }}"
                                               placeholder="Ex: 1h30"
                                               class="w-full border border-border rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/50 bg-white @error('duration') border-destructive @enderror">
                                        @error('duration')<p class="text-destructive text-xs mt-1">{{ $message }}</p>@enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="flex gap-3 justify-end">
                        <a href="{{ route('teacher.dashboard') }}"
                           class="px-5 py-2.5 border border-border text-foreground hover:bg-secondary rounded-lg font-medium transition">
                            Annuler
                        </a>
                        <button type="submit" name="action" value="draft"
                                class="px-5 py-2.5 bg-secondary text-primary border border-primary/30 hover:bg-blue-100 rounded-lg font-medium transition flex items-center gap-2">
                            <i data-lucide="save" class="w-4 h-4"></i>
                            Enregistrer en brouillon
                        </button>
                        <button type="submit" name="action" value="publish"
                                class="px-5 py-2.5 bg-primary hover:bg-blue-800 text-white rounded-lg font-medium transition flex items-center gap-2">
                            <i data-lucide="upload-cloud" class="w-4 h-4"></i>
                            Publier
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const currentType = '{{ old("type", $course->type ?? "pdf") }}';

function showContentFields(type) {
    document.querySelectorAll('.content-fields').forEach(el => el.classList.add('hidden'));
    const el = document.getElementById('fields-' + type);
    if (el) el.classList.remove('hidden');
}

function showPdfName(input) {
    if (input.files && input.files[0]) {
        document.getElementById('pdf-label').textContent = '✅ ' + input.files[0].name;
    }
}

// Init
showContentFields(currentType);
</script>
@endpush
