@extends('layouts.app')
@section('title', 'Notifications')
@section('entete', 'Notifications')

@section('content')
<div class="max-w-3xl">
  <div class="bg-white border border-slate-200 rounded-2xl">
    <div class="flex items-center justify-between px-6 py-4 border-b border-slate-200">
      <p class="text-sm font-bold text-slate-700">Toutes les notifications</p>
      @if($notifications->isNotEmpty())
        <form method="POST" action="{{ route('enseignant.notifications.read-all') }}">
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
            $colors = ['depot'=>'blue','pre_valide'=>'sky','rejete_auto'=>'red','en_attente_admin'=>'amber','valide'=>'emerald','rejete_admin'=>'red','nouvelle_version'=>'blue'];
            $color = $colors[$type] ?? 'blue';
          @endphp
          <div class="flex items-start gap-4 px-6 py-4 {{ $isRead ? '' : 'bg-blue-50/20' }} hover:bg-blue-50/30 transition">
            <div class="h-9 w-9 rounded-xl bg-{{ $color }}-50 flex items-center justify-center flex-shrink-0 mt-0.5">
              <svg class="h-4 w-4 text-{{ $color }}-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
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
