@extends('layouts.app')
@section('title', 'Notifications')
@section('entete', 'Notifications')

@section('content')
<div class="max-w-3xl">
  <div class="bg-white border border-slate-200 rounded-2xl">
    <div class="flex items-center justify-between px-6 py-4 border-b border-slate-200">
      <p class="text-sm font-bold text-slate-700">Toutes les notifications</p>
      @if($notifications->isNotEmpty())
        <form method="POST" action="{{ route('etudiant.notifications.read-all') }}">
          @csrf
          <button type="submit" class="text-xs text-blue-400 hover:text-blue-500 font-medium">
            Tout marquer comme lu
          </button>
        </form>
      @endif
    </div>

    @if($notifications->isEmpty())
      <x-empty-state
        title="Aucune notification"
        description="Vous n'avez reçu aucune notification pour le moment."
        icon='<path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>'
      />
    @else
      <div class="divide-y divide-slate-100/50">
        @foreach($notifications as $n)
          @php
            $isRead = !is_null($n->read_at);
            $type = $n->data['type'] ?? 'depot';
            $colors = [
              'depot'            => 'blue',
              'pre_valide'       => 'sky',
              'rejete_auto'      => 'red',
              'en_attente_admin' => 'amber',
              'valide'           => 'emerald',
              'rejete_admin'     => 'red',
              'nouvelle_version' => 'blue',
            ];
            $color = $colors[$type] ?? 'blue';
          @endphp
          <div class="flex items-start gap-4 px-6 py-4 {{ $isRead ? '' : 'bg-blue-50/20' }} hover:bg-blue-50/30 transition">
            <div class="h-9 w-9 rounded-xl bg-{{ $color }}-50 flex items-center justify-center flex-shrink-0 mt-0.5">
              <svg class="h-4 w-4 text-{{ $color }}-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                @if($type === 'depot' || $type === 'nouvelle_version')
                  <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                @elseif($type === 'pre_valide' || $type === 'valide')
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                @elseif($type === 'rejete_auto' || $type === 'rejete_admin')
                  <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                @elseif($type === 'en_attente_admin')
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                @else
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                @endif
              </svg>
            </div>
            <div class="flex-1 min-w-0">
              <p class="text-sm text-slate-700 leading-snug {{ $isRead ? '' : 'font-semibold' }}">{{ $n->data['message'] ?? 'Nouvelle notification' }}</p>
              <p class="text-xs text-slate-400 mt-0.5"><time datetime="{{ $n->created_at->toIso8601String() }}" title="{{ $n->created_at->format('d/m/Y à H:i') }}">{{ $n->created_at->diffForHumans() }}</time></p>
            </div>
            @if(!$isRead)
              <div class="h-2.5 w-2.5 bg-blue-400 rounded-full flex-shrink-0 mt-1.5"></div>
            @endif
          </div>
        @endforeach
      </div>
      <div class="px-6 py-4 border-t border-slate-200">
        {{ $notifications->links() }}
      </div>
    @endif
  </div>
</div>
@endsection
