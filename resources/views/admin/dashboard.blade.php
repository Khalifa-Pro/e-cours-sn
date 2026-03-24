@extends('layouts.app')

@section('title', 'Tableau de bord Admin')

@section('content')
<div class="min-h-screen bg-background">
    <div class="flex">
        @include('partials.sidebar-admin')

        <main class="flex-1 p-6 lg:p-8">
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-foreground">Tableau de bord Admin</h1>
                <p class="text-muted-foreground">{{ now()->format('d/m/Y') }}</p>
            </div>

            {{-- Stats --}}
            <div class="grid grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
                @foreach([
                    ['icon'=>'users',       'label'=>'Élèves inscrits',    'value'=>$stats['total_students'],    'bg'=>'bg-secondary',    'text'=>'text-primary'],
                    ['icon'=>'user-check',  'label'=>'Professeurs',         'value'=>$stats['total_teachers'],    'bg'=>'bg-green-50',     'text'=>'text-success'],
                    ['icon'=>'book-open',   'label'=>'Cours publiés',       'value'=>$stats['total_courses'],     'bg'=>'bg-blue-50',      'text'=>'text-blue-600'],
                    ['icon'=>'clock',       'label'=>'Paiements en attente','value'=>$stats['pending_payments'],  'bg'=>'bg-yellow-50',    'text'=>'text-accent'],
                    ['icon'=>'check-circle','label'=>'Paiements validés',   'value'=>$stats['validated_payments'],'bg'=>'bg-emerald-50',   'text'=>'text-success'],
                    ['icon'=>'dollar-sign', 'label'=>'Revenus validés',     'value'=>number_format($stats['total_revenue'], 0, ',', ' ').' FCFA', 'bg'=>'bg-indigo-50', 'text'=>'text-indigo-600'],
                ] as $stat)
                <div class="bg-white rounded-xl border border-border p-5 shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 {{ $stat['bg'] }} rounded-xl flex items-center justify-center shrink-0">
                            <i data-lucide="{{ $stat['icon'] }}" class="w-6 h-6 {{ $stat['text'] }}"></i>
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
                {{-- Paiements en attente --}}
                <div class="bg-white rounded-xl border border-border shadow-sm">
                    <div class="p-5 border-b border-border flex items-center justify-between">
                        <h2 class="font-bold text-foreground flex items-center gap-2">
                            <i data-lucide="credit-card" class="w-5 h-5 text-accent"></i>
                            Paiements en attente
                            @if($stats['pending_payments'] > 0)
                            <span class="bg-destructive text-white text-xs px-2 py-0.5 rounded-full">{{ $stats['pending_payments'] }}</span>
                            @endif
                        </h2>
                        <a href="{{ route('admin.payment.index') }}" class="text-primary text-sm hover:underline">Voir tout</a>
                    </div>
                    @forelse($pendingPayments as $payment)
                    <div class="p-4 border-b border-border last:border-0 flex items-center justify-between gap-4">
                        <div>
                            <p class="font-medium text-sm text-foreground">{{ $payment->user->full_name }}</p>
                            <p class="text-xs text-muted-foreground">{{ $payment->niveau->name }} • {{ $payment->operator_label }}</p>
                            <p class="text-xs text-muted-foreground">{{ $payment->created_at->diffForHumans() }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-bold text-foreground">{{ $payment->formatted_amount }}</span>
                            <a href="{{ route('admin.payment.index') }}"
                               class="text-xs bg-secondary text-primary px-3 py-1.5 rounded-lg hover:bg-blue-100 transition">
                                Traiter
                            </a>
                        </div>
                    </div>
                    @empty
                    <div class="p-8 text-center text-muted-foreground">
                        <i data-lucide="check-circle" class="w-10 h-10 text-success mx-auto mb-2"></i>
                        <p class="text-sm">Aucun paiement en attente</p>
                    </div>
                    @endforelse
                </div>

                {{-- Derniers élèves --}}
                <div class="bg-white rounded-xl border border-border shadow-sm">
                    <div class="p-5 border-b border-border flex items-center justify-between">
                        <h2 class="font-bold text-foreground flex items-center gap-2">
                            <i data-lucide="users" class="w-5 h-5 text-primary"></i>
                            Derniers élèves inscrits
                        </h2>
                        <a href="{{ route('admin.user.students') }}" class="text-primary text-sm hover:underline">Voir tout</a>
                    </div>
                    @forelse($recentStudents as $student)
                    <div class="p-4 border-b border-border last:border-0 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-primary flex items-center justify-center text-white text-sm font-bold shrink-0">
                            {{ $student->initials }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-medium text-sm text-foreground truncate">{{ $student->full_name }}</p>
                            <p class="text-xs text-muted-foreground">{{ $student->niveau?->name }} • {{ $student->email }}</p>
                        </div>
                        <span class="text-xs px-2 py-1 rounded-full font-medium shrink-0
                            {{ $student->payment_status === 'validated' ? 'bg-green-100 text-success' :
                               ($student->payment_status === 'rejected' ? 'bg-red-100 text-destructive' : 'bg-yellow-100 text-accent') }}">
                            {{ $student->payment_status === 'validated' ? 'Validé' : ($student->payment_status === 'rejected' ? 'Rejeté' : 'En attente') }}
                        </span>
                    </div>
                    @empty
                    <div class="p-8 text-center text-muted-foreground">
                        <i data-lucide="users" class="w-10 h-10 mx-auto mb-2"></i>
                        <p class="text-sm">Aucun élève inscrit</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </main>
    </div>
</div>
@endsection
