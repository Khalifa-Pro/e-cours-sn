@extends('layouts.app')

@section('title', 'Tableau de bord Professeur')

@section('content')
<div class="min-h-screen bg-background">
    <div class="flex">
        @include('partials.sidebar-teacher')

        <main class="flex-1 p-6 lg:p-8">
            {{-- Header --}}
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-2xl font-bold text-foreground">Bonjour, {{ $teacher->first_name }} 👋</h1>
                    <p class="text-muted-foreground">{{ now()->format('d/m/Y') }}</p>
                </div>
                <a href="{{ route('teacher.course.create') }}"
                   class="bg-primary hover:bg-blue-800 text-white px-5 py-2.5 rounded-lg font-medium transition flex items-center gap-2">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    Nouveau cours
                </a>
            </div>

            {{-- Stats --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                @foreach([
                    ['icon'=>'book-open',  'label'=>'Total cours',      'value'=>$stats['total_courses'],    'bg'=>'bg-secondary',   'text'=>'text-primary'],
                    ['icon'=>'eye',        'label'=>'Publiés',           'value'=>$stats['published'],        'bg'=>'bg-green-50',    'text'=>'text-success'],
                    ['icon'=>'file-edit',  'label'=>'Brouillons',        'value'=>$stats['drafts'],           'bg'=>'bg-yellow-50',   'text'=>'text-accent'],
                    ['icon'=>'video',      'label'=>'Sessions à venir',  'value'=>$stats['upcoming_sessions'],'bg'=>'bg-purple-50',   'text'=>'text-purple-600'],
                ] as $stat)
                <div class="bg-white rounded-xl border border-border p-4 shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 {{ $stat['bg'] }} rounded-lg flex items-center justify-center">
                            <i data-lucide="{{ $stat['icon'] }}" class="w-5 h-5 {{ $stat['text'] }}"></i>
                        </div>
                        <div>
                            <p class="text-2xl font-bold">{{ $stat['value'] }}</p>
                            <p class="text-xs text-muted-foreground">{{ $stat['label'] }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Sessions à venir --}}
            @if($upcomingSessions->isNotEmpty())
            <div class="bg-white rounded-xl border border-border p-6 shadow-sm mb-6">
                <h2 class="font-bold text-foreground mb-4 flex items-center gap-2">
                    <i data-lucide="video" class="w-5 h-5 text-accent"></i>
                    Sessions Live à venir
                </h2>
                <div class="space-y-3">
                    @foreach($upcomingSessions as $session)
                    <div class="flex items-center justify-between p-4 bg-secondary rounded-lg">
                        <div>
                            <p class="font-medium text-foreground">{{ $session->title }}</p>
                            <p class="text-sm text-muted-foreground">
                                {{ $session->subject->name }} •
                                {{ optional($session->scheduled_at)->format('d M \à H\hi') ?? '—' }}
                                @if($session->duration) • {{ $session->duration }} @endif
                            </p>
                        </div>
                        <a href="{{ $session->meet_link }}" target="_blank"
                           class="bg-accent hover:bg-yellow-500 text-white text-sm px-4 py-2 rounded-lg font-medium transition">
                            Rejoindre
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Mes cours --}}
            <div class="bg-white rounded-xl border border-border shadow-sm">
                <div class="p-6 border-b border-border flex items-center justify-between">
                    <h2 class="font-bold text-foreground">Mes cours</h2>
                    <a href="{{ route('teacher.course.create') }}"
                       class="text-primary hover:underline text-sm font-medium">+ Nouveau</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-secondary">
                            <tr>
                                <th class="text-left p-4 text-sm font-semibold text-foreground">Titre</th>
                                <th class="text-left p-4 text-sm font-semibold text-foreground">Matière</th>
                                <th class="text-left p-4 text-sm font-semibold text-foreground">Niveau</th>
                                <th class="text-left p-4 text-sm font-semibold text-foreground">Statut</th>
                                <th class="text-left p-4 text-sm font-semibold text-foreground">Date</th>
                                <th class="text-right p-4 text-sm font-semibold text-foreground">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            @forelse($myCourses as $course)
                            <tr class="hover:bg-secondary/40 transition">
                                <td class="p-4">
                                    <div class="flex items-center gap-2">
                                        <span class="text-lg">{{ $course->type_icon }}</span>
                                        <span class="font-medium text-sm text-foreground">{{ $course->title }}</span>
                                    </div>
                                </td>
                                <td class="p-4 text-sm text-muted-foreground">{{ $course->subject->name }}</td>
                                <td class="p-4 text-sm text-muted-foreground">{{ $course->niveau->name }}</td>
                                <td class="p-4">
                                    <span class="inline-flex items-center gap-1 text-xs font-medium px-2.5 py-1 rounded-full
                                        {{ $course->isPublished() ? 'bg-green-100 text-success' : 'bg-yellow-100 text-accent' }}">
                                        <i data-lucide="{{ $course->isPublished() ? 'check-circle' : 'clock' }}" class="w-3 h-3"></i>
                                        {{ $course->isPublished() ? 'Publié' : 'Brouillon' }}
                                    </span>
                                </td>
                                <td class="p-4 text-sm text-muted-foreground">
                                    {{ $course->created_at->format('d M Y') }}
                                </td>
                                <td class="p-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('teacher.course.edit', $course) }}"
                                           class="p-2 text-muted-foreground hover:text-primary hover:bg-secondary rounded-lg transition"
                                           title="Modifier">
                                            <i data-lucide="edit-2" class="w-4 h-4"></i>
                                        </a>
                                        @if(!$course->isPublished())
                                        <form method="POST" action="{{ route('teacher.course.publish', $course) }}">
                                            @csrf @method('PATCH')
                                            <button type="submit"
                                                    class="p-2 text-muted-foreground hover:text-success hover:bg-green-50 rounded-lg transition"
                                                    title="Publier">
                                                <i data-lucide="eye" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                        @endif

                                        <button type="button"
                                                onclick="openDeleteCourseModal({{ $course->id }}, '{{ addslashes($course->title) }}')"
                                                class="p-2 text-muted-foreground hover:text-destructive hover:bg-red-50 rounded-lg transition"
                                                title="Supprimer">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>

                                        <form id="delete-course-form-{{ $course->id }}"
                                              method="POST"
                                              action="{{ route('teacher.course.destroy', $course) }}"
                                              class="hidden">
                                            @csrf @method('DELETE')
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="p-12 text-center text-muted-foreground">
                                    <i data-lucide="inbox" class="w-12 h-12 mx-auto mb-3"></i>
                                    <p class="mb-3">Vous n'avez pas encore créé de cours.</p>
                                    <a href="{{ route('teacher.course.create') }}"
                                       class="text-primary hover:underline font-medium">Créer votre premier cours</a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>

{{-- Modal de confirmation de suppression de cours --}}
<div id="delete-course-modal"
     class="fixed inset-0 z-50 hidden items-center justify-center"
     style="background:rgba(0,0,0,0.55);">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4 overflow-hidden">
        <div style="background:#FEF2F2; border-bottom:1px solid #FECACA;" class="px-6 py-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full flex items-center justify-center shrink-0" style="background:#FEE2E2;">
                <i data-lucide="trash-2" class="w-6 h-6" style="color:#DC3545;"></i>
            </div>
            <div>
                <h3 class="font-bold text-lg text-foreground">Supprimer le cours</h3>
                <p class="text-sm text-muted-foreground">Cette action est irréversible</p>
            </div>
        </div>
        <div class="px-6 py-5">
            <p class="text-foreground mb-2">Vous êtes sur le point de supprimer :</p>
            <p class="font-semibold text-sm rounded-lg px-4 py-2 mb-4" style="color:#1B4F8A; background:#EAF2FB;" id="delete-course-name"></p>
            <div class="flex items-start gap-3 rounded-lg px-4 py-3" style="background:#FFFBEB; border:1px solid #FDE68A;">
                <i data-lucide="alert-triangle" class="w-5 h-5 shrink-0 mt-0.5" style="color:#F5A623;"></i>
                <p class="text-sm text-muted-foreground">
                    Le cours sera définitivement supprimé, ainsi que tous les fichiers associés (PDF, etc.).
                    Les élèves n'y auront plus accès.
                </p>
            </div>
        </div>
        <div class="px-6 py-4 flex gap-3 justify-end" style="background:#F9FAFB; border-top:1px solid rgba(0,0,0,0.08);">
            <button type="button" onclick="closeDeleteCourseModal()"
                    class="px-5 py-2.5 border border-border rounded-lg text-sm font-medium text-foreground hover:bg-secondary transition">
                Annuler
            </button>
            <button type="button" onclick="confirmDeleteCourse()"
                    class="px-5 py-2.5 text-white rounded-lg text-sm font-medium transition flex items-center gap-2"
                    style="background:#DC3545;" onmouseover="this.style.background='#B91C1C'" onmouseout="this.style.background='#DC3545'">
                <i data-lucide="trash-2" class="w-4 h-4"></i>
                Oui, supprimer
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let pendingDeleteCourseId = null;

function openDeleteCourseModal(courseId, courseTitle) {
    pendingDeleteCourseId = courseId;
    document.getElementById('delete-course-name').textContent = courseTitle;
    const modal = document.getElementById('delete-course-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    lucide.createIcons();
}

function closeDeleteCourseModal() {
    pendingDeleteCourseId = null;
    const modal = document.getElementById('delete-course-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function confirmDeleteCourse() {
    if (pendingDeleteCourseId) {
        document.getElementById('delete-course-form-' + pendingDeleteCourseId).submit();
    }
}

document.getElementById('delete-course-modal').addEventListener('click', function(e) {
    if (e.target === this) closeDeleteCourseModal();
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeDeleteCourseModal();
});
</script>
@endpush
