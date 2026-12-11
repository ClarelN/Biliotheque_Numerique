@auth
@php
  $notifications = auth()->user()->unreadNotifications()->limit(5)->get();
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
      <li class="px-4 py-3">
        <p class="text-sm leading-snug text-slate-700">{{ $notification->data['message'] ?? 'Nouvelle notification' }}</p>
        <p class="mt-1 text-xs text-slate-500">{{ $notification->created_at->diffForHumans() }}</p>
      </li>
    @endforeach
  </ul>
@endif
@endauth
