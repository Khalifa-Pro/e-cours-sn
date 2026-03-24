@extends('layouts.app')

@section('title', 'Gestion des professeurs')

@section('content')
<div class="min-h-screen bg-background">
    <div class="flex">
        @include('partials.sidebar-admin')

        <main class="flex-1 p-6 lg:p-8">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-foreground">Professeurs</h1>
                <p class="text-muted-foreground">{{ $teachers->total() }} professeurs au total</p>
            </div>

            <div class="bg-white rounded-xl border border-border shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-secondary">
                            <tr>
                                <th class="text-left p-4 text-sm font-semibold">Professeur</th>
                                <th class="text-left p-4 text-sm font-semibold">Téléphone</th>
                                <th class="text-left p-4 text-sm font-semibold">Cours créés</th>
                                <th class="text-left p-4 text-sm font-semibold">Inscrit le</th>
                                <th class="text-right p-4 text-sm font-semibold">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            @forelse($teachers as $teacher)
                            <tr class="hover:bg-secondary/30 transition">
                                <td class="p-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-9 h-9 rounded-full bg-accent flex items-center justify-center text-white text-xs font-bold shrink-0">
                                            {{ $teacher->initials }}
                                        </div>
                                        <div>
                                            <p class="font-medium text-sm">{{ $teacher->full_name }}</p>
                                            <p class="text-xs text-muted-foreground">{{ $teacher->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4 text-sm text-muted-foreground">{{ $teacher->phone ?? '—' }}</td>
                                <td class="p-4">
                                    <span class="inline-flex items-center gap-1 text-sm font-medium">
                                        <i data-lucide="book-open" class="w-4 h-4 text-primary"></i>
                                        {{ $teacher->courses_count }}
                                    </span>
                                </td>
                                <td class="p-4 text-sm text-muted-foreground">
                                    {{ $teacher->created_at->format('d M Y') }}
                                </td>
                                <td class="p-4 text-right">
                                    <button type="button"
                                            onclick="openDeleteTeacherModal({{ $teacher->id }}, '{{ addslashes($teacher->full_name) }}', {{ $teacher->courses_count }})"
                                            class="p-2 text-muted-foreground hover:text-destructive hover:bg-red-50 rounded-lg transition"
                                            title="Supprimer ce professeur">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                    <form id="delete-teacher-form-{{ $teacher->id }}"
                                          method="POST"
                                          action="{{ route('admin.user.destroy', $teacher) }}"
                                          class="hidden">
                                        @csrf @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="p-12 text-center text-muted-foreground">
                                    <i data-lucide="user-x" class="w-12 h-12 mx-auto mb-3"></i>
                                    <p>Aucun professeur enregistré.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($teachers->hasPages())
                <div class="p-4 border-t border-border">{{ $teachers->links() }}</div>
                @endif
            </div>
        </main>
    </div>
</div>

{{-- Modal de confirmation de suppression de professeur --}}
<div id="delete-teacher-modal"
     class="fixed inset-0 z-50 hidden items-center justify-center"
     style="background:rgba(0,0,0,0.55);">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4 overflow-hidden">
        <div style="background:#FEF2F2; border-bottom:1px solid #FECACA;" class="px-6 py-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full flex items-center justify-center shrink-0" style="background:#FEE2E2;">
                <i data-lucide="user-x" class="w-6 h-6" style="color:#DC3545;"></i>
            </div>
            <div>
                <h3 class="font-bold text-lg text-foreground">Supprimer le professeur</h3>
                <p class="text-sm text-muted-foreground">Cette action est irréversible</p>
            </div>
        </div>
        <div class="px-6 py-5">
            <p class="text-foreground mb-2">Vous êtes sur le point de supprimer :</p>
            <p class="font-semibold text-sm rounded-lg px-4 py-2 mb-4" style="color:#1B4F8A; background:#EAF2FB;" id="delete-teacher-name"></p>

            <div id="delete-teacher-courses-warning" class="hidden flex items-start gap-3 rounded-lg px-4 py-3 mb-3" style="background:#FEF2F2; border:1px solid #FECACA;">
                <i data-lucide="book-x" class="w-5 h-5 shrink-0 mt-0.5" style="color:#DC3545;"></i>
                <p class="text-sm" style="color:#DC3545;">
                    Attention : ce professeur a <strong id="delete-teacher-courses-count">0</strong> cours créé(s).
                    Tous ces cours seront également supprimés.
                </p>
            </div>

            <div class="flex items-start gap-3 rounded-lg px-4 py-3" style="background:#FFFBEB; border:1px solid #FDE68A;">
                <i data-lucide="alert-triangle" class="w-5 h-5 shrink-0 mt-0.5" style="color:#F5A623;"></i>
                <p class="text-sm text-muted-foreground">
                    Toutes les données de ce professeur seront définitivement supprimées.
                </p>
            </div>
        </div>
        <div class="px-6 py-4 flex gap-3 justify-end" style="background:#F9FAFB; border-top:1px solid rgba(0,0,0,0.08);">
            <button type="button" onclick="closeDeleteTeacherModal()"
                    class="px-5 py-2.5 border border-border rounded-lg text-sm font-medium text-foreground hover:bg-secondary transition">
                Annuler
            </button>
            <button type="button" onclick="confirmDeleteTeacher()"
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
let pendingDeleteTeacherId = null;

function openDeleteTeacherModal(teacherId, teacherName, coursesCount) {
    pendingDeleteTeacherId = teacherId;
    document.getElementById('delete-teacher-name').textContent = teacherName;

    const warning = document.getElementById('delete-teacher-courses-warning');
    if (coursesCount > 0) {
        document.getElementById('delete-teacher-courses-count').textContent = coursesCount;
        warning.classList.remove('hidden');
        warning.classList.add('flex');
    } else {
        warning.classList.add('hidden');
        warning.classList.remove('flex');
    }

    const modal = document.getElementById('delete-teacher-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    lucide.createIcons();
}

function closeDeleteTeacherModal() {
    pendingDeleteTeacherId = null;
    const modal = document.getElementById('delete-teacher-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function confirmDeleteTeacher() {
    if (pendingDeleteTeacherId) {
        document.getElementById('delete-teacher-form-' + pendingDeleteTeacherId).submit();
    }
}

document.getElementById('delete-teacher-modal').addEventListener('click', function(e) {
    if (e.target === this) closeDeleteTeacherModal();
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeDeleteTeacherModal();
});
</script>
@endpush
