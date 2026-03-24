@extends('layouts.app')

@section('title', 'Gestion des élèves')

@section('content')
<div class="min-h-screen bg-background">
    <div class="flex">
        @include('partials.sidebar-admin')

        <main class="flex-1 p-6 lg:p-8">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-foreground">Élèves inscrits</h1>
                <p class="text-muted-foreground">{{ $students->total() }} élèves au total</p>
            </div>

            <div class="bg-white rounded-xl border border-border shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-secondary">
                            <tr>
                                <th class="text-left p-4 text-sm font-semibold">Élève</th>
                                <th class="text-left p-4 text-sm font-semibold">Téléphone</th>
                                <th class="text-left p-4 text-sm font-semibold">Niveau</th>
                                <th class="text-left p-4 text-sm font-semibold">Paiement</th>
                                <th class="text-left p-4 text-sm font-semibold">Inscrit le</th>
                                <th class="text-right p-4 text-sm font-semibold">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            @forelse($students as $student)
                            <tr class="hover:bg-secondary/30 transition">
                                <td class="p-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-9 h-9 rounded-full bg-primary flex items-center justify-center text-white text-xs font-bold shrink-0">
                                            {{ $student->initials }}
                                        </div>
                                        <div>
                                            <p class="font-medium text-sm">{{ $student->full_name }}</p>
                                            <p class="text-xs text-muted-foreground">{{ $student->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4 text-sm text-muted-foreground">{{ $student->phone ?? '—' }}</td>
                                <td class="p-4 text-sm">{{ $student->niveau?->name ?? '—' }}</td>
                                <td class="p-4">
                                    <span class="text-xs font-medium px-2.5 py-1 rounded-full
                                        {{ $student->payment_status === 'validated' ? 'bg-green-100 text-success' :
                                           ($student->payment_status === 'rejected'  ? 'bg-red-100 text-destructive' : 'bg-yellow-100 text-accent') }}">
                                        {{ $student->payment_status === 'validated' ? 'Validé' : ($student->payment_status === 'rejected' ? 'Rejeté' : 'En attente') }}
                                    </span>
                                </td>
                                <td class="p-4 text-sm text-muted-foreground">
                                    {{ $student->created_at->format('d M Y') }}
                                </td>
                                <td class="p-4 text-right">
                                    <button type="button"
                                            onclick="openDeleteUserModal({{ $student->id }}, '{{ addslashes($student->full_name) }}', 'élève')"
                                            class="p-2 text-muted-foreground hover:text-destructive hover:bg-red-50 rounded-lg transition"
                                            title="Supprimer cet élève">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                    <form id="delete-user-form-{{ $student->id }}"
                                          method="POST"
                                          action="{{ route('admin.user.destroy', $student) }}"
                                          class="hidden">
                                        @csrf @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="p-12 text-center text-muted-foreground">
                                    <i data-lucide="users" class="w-12 h-12 mx-auto mb-3"></i>
                                    <p>Aucun élève inscrit.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($students->hasPages())
                <div class="p-4 border-t border-border">{{ $students->links() }}</div>
                @endif
            </div>
        </main>
    </div>
</div>

{{-- Modal de confirmation de suppression d'utilisateur --}}
<div id="delete-user-modal"
     class="fixed inset-0 z-50 hidden items-center justify-center"
     style="background:rgba(0,0,0,0.55);">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4 overflow-hidden">
        <div style="background:#FEF2F2; border-bottom:1px solid #FECACA;" class="px-6 py-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full flex items-center justify-center shrink-0" style="background:#FEE2E2;">
                <i data-lucide="user-x" class="w-6 h-6" style="color:#DC3545;"></i>
            </div>
            <div>
                <h3 class="font-bold text-lg text-foreground">Supprimer l'<span id="delete-user-type-header">utilisateur</span></h3>
                <p class="text-sm text-muted-foreground">Cette action est irréversible</p>
            </div>
        </div>
        <div class="px-6 py-5">
            <p class="text-foreground mb-2">Vous êtes sur le point de supprimer :</p>
            <p class="font-semibold text-sm rounded-lg px-4 py-2 mb-4" style="color:#1B4F8A; background:#EAF2FB;" id="delete-user-name"></p>
            <div class="flex items-start gap-3 rounded-lg px-4 py-3" style="background:#FFFBEB; border:1px solid #FDE68A;">
                <i data-lucide="alert-triangle" class="w-5 h-5 shrink-0 mt-0.5" style="color:#F5A623;"></i>
                <p class="text-sm text-muted-foreground">
                    Toutes les données de cet <span id="delete-user-type-body">utilisateur</span> seront supprimées définitivement,
                    y compris ses informations de paiement et son historique d'accès.
                </p>
            </div>
        </div>
        <div class="px-6 py-4 flex gap-3 justify-end" style="background:#F9FAFB; border-top:1px solid rgba(0,0,0,0.08);">
            <button type="button" onclick="closeDeleteUserModal()"
                    class="px-5 py-2.5 border border-border rounded-lg text-sm font-medium text-foreground hover:bg-secondary transition">
                Annuler
            </button>
            <button type="button" onclick="confirmDeleteUser()"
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
let pendingDeleteUserId = null;

function openDeleteUserModal(userId, userName, userType) {
    pendingDeleteUserId = userId;
    document.getElementById('delete-user-name').textContent = userName;
    document.getElementById('delete-user-type-header').textContent = userType;
    document.getElementById('delete-user-type-body').textContent = userType;
    const modal = document.getElementById('delete-user-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    lucide.createIcons();
}

function closeDeleteUserModal() {
    pendingDeleteUserId = null;
    const modal = document.getElementById('delete-user-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function confirmDeleteUser() {
    if (pendingDeleteUserId) {
        document.getElementById('delete-user-form-' + pendingDeleteUserId).submit();
    }
}

document.getElementById('delete-user-modal').addEventListener('click', function(e) {
    if (e.target === this) closeDeleteUserModal();
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeDeleteUserModal();
});
</script>
@endpush
