@auth
@php
  $notifs = auth()->user()->unreadNotifications()->limit(5)->get();
  $typeIcons = [
    'depot'            => ['color'=>'blue',    'path'=>'<path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>'],
    'pre_valide'       => ['color'=>'sky',     'path'=>'<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>'],
    'rejete_auto'      => ['color'=>'red',     'path'=>'<path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>'],
    'en_attente_admin' => ['color'=>'amber',   'path'=>'<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>'],
    'valide'           => ['color'=>'emerald', 'path'=>'<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>'],
    'rejete_admin'     => ['color'=>'red',     'path'=>'<path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>'],
    'nouvelle_version' => ['color'=>'blue',    'path'=>'<path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>'],
  ];
@endphp
<div class="p-2">
  <div class="flex items-center justify-between px-3 py-2">
    <p class="text-xs font-bold text-slate-700">Notifications</p>
    @if($notifs->isNotEmpty())
      @php
        $markAllRoute = auth()->user()->isEtudiant() ? route('etudiant.notifications') : (auth()->user()->isEnseignant() ? route('enseignant.notifications') : '#');
      @endphp
      <a href="{{ $markAllRoute }}" class="text-xs text-blue-400 hover:text-blue-500 font-medium">Voir tout</a>
    @endif
  </div>

  @if($notifs->isEmpty())
    <div class="py-8 text-center">
      <div class="h-10 w-10 bg-blue-50 rounded-xl flex items-center justify-center mx-auto mb-3">
        <svg class="h-5 w-5 text-blue-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
        </svg>
      </div>
      <p class="text-xs font-semibold text-slate-400">Aucune nouvelle notification</p>
    </div>
  @else
    <div class="space-y-0.5">
      @foreach($notifs as $notif)
        @php
          $type   = $notif->data['type'] ?? 'depot';
          $icon   = $typeIcons[$type] ?? $typeIcons['depot'];
          $msg    = $notif->data['message'] ?? 'Nouvelle notification';
        @endphp
        <div class="flex items-start gap-3 px-3 py-2.5 rounded-xl hover:bg-blue-50/50 transition cursor-pointer">
          <div class="h-8 w-8 rounded-lg bg-{{ $icon['color'] }}-50 flex items-center justify-center flex-shrink-0">
            <svg class="h-3.5 w-3.5 text-{{ $icon['color'] }}-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              {!! $icon['path'] !!}
            </svg>
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-xs text-slate-600 leading-snug line-clamp-2">{{ $msg }}</p>
            <p class="text-[10px] text-slate-400 mt-0.5">{{ $notif->created_at->diffForHumans() }}</p>
          </div>
          <div class="h-2 w-2 bg-blue-400 rounded-full flex-shrink-0 mt-1.5"></div>
        </div>
      @endforeach
    </div>
  @endif
</div>
@endauth
