@auth
@php
  $notifications = auth()->user()->unreadNotifications()->limit(5)->get();
  $teintes = [
    'valide' => 'border-emerald-700',
    'pre_valide' => 'border-sky-700',
    'rejete_auto' => 'border-red-700',
    'rejete_admin' => 'border-red-700',
    'en_attente_admin' => 'border-amber-600',
  ];
  $toutes = match (true) {
    auth()->user()->isEtudiant() => route('etudiant.notifications'),
    auth()->user()->isEnseignant() => route('enseignant.notifications'),
    default => null,
  };
@endphp
<div class="flex items-center justify-between border-b border-slate-100 px-4 py-2.5">
  <p class="text-sm font-semibold text-slate-800">Notifications</p>
  @if($toutes)
    <a href="{{ $toutes }}" class="text-xs font-medium text-blue-400 hover:underline">Tout afficher</a>
  @endif
</div>

@if($notifications->isEmpty())
  <p class="px-4 py-8 text-center text-sm text-slate-500">Rien de nouveau depuis votre dernière visite.</p>
@else
  <ul class="max-h-80 divide-y divide-slate-100 overflow-y-auto">
    @foreach($notifications as $notification)
      <li class="border-l-2 px-4 py-3 {{ $teintes[$notification->data['type'] ?? ''] ?? 'border-blue-300' }}">
        <p class="text-sm leading-snug text-slate-700">{{ $notification->data['message'] ?? 'Nouvelle notification' }}</p>
        <p class="mt-1 text-xs text-slate-500">{{ $notification->created_at->diffForHumans() }}</p>
      </li>
    @endforeach
  </ul>
@endif
@endauth
