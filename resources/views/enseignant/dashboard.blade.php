@extends('layouts.app')
@section('title', 'Tableau de bord')
@section('page-title', 'Tableau de bord')

@section('content')
@php $user = auth()->user(); $enseignant = $user->enseignant; @endphp

<div class="mb-6">
  <h1 class="text-xl font-bold text-slate-800">Bonjour, {{ $user->prenom }}</h1>
  <p class="text-sm text-slate-400 mt-0.5">
    {{ $enseignant->grade ?? 'Enseignant' }}
    @if($enseignant->specialite) &mdash; {{ $enseignant->specialite }}@endif
  </p>
</div>

{{-- Stats --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
  <x-stat-card label="Encadrés" :value="$stats['total_encadres']" color="blue"
    icon='<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>'
  />
  <x-stat-card label="En attente" :value="$stats['en_attente']" color="amber"
    icon='<path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>'
  />
  <x-stat-card label="Publiés" :value="$stats['publies']" color="emerald"
    icon='<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>'
  />
  <x-stat-card label="Dans le jury" :value="$stats['jury']" color="sky"
    icon='<path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>'
  />
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-5">
  {{-- Derniers mémoires encadrés --}}
  <div class="lg:col-span-2 bg-white border border-blue-50 rounded-2xl">
    <div class="flex items-center justify-between px-6 py-4 border-b border-blue-50">
      <p class="text-sm font-bold text-slate-700">Mémoires encadrés récents</p>
      <a href="{{ route('enseignant.encadres') }}" class="text-xs text-blue-400 hover:text-blue-500 font-medium">Voir tout</a>
    </div>
    @if($derniersMemoires->isEmpty())
      <x-empty-state
        title="Aucun mémoire encadré"
        description="Vous n'encadrez aucun mémoire pour le moment."
        icon='<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>'
      />
    @else
      <div class="divide-y divide-blue-50/50">
        @foreach($derniersMemoires as $m)
          <div class="flex items-center gap-4 px-6 py-4 hover:bg-blue-50/20 transition">
            <div class="flex-1 min-w-0">
              <p class="text-sm font-semibold text-slate-700 truncate">{{ $m->titre }}</p>
              <p class="text-xs text-slate-400 mt-0.5">
                {{ $m->etudiant->user->prenom }} {{ $m->etudiant->user->nom }}
                &mdash; {{ $m->date_depot->format('d/m/Y') }}
              </p>
            </div>
            <x-badge-statut :statut="$m->statut" />
            <a href="{{ route('enseignant.memoires.show', $m) }}" class="text-xs text-blue-400 hover:text-blue-500 font-medium flex-shrink-0">Voir</a>
          </div>
        @endforeach
      </div>
      <div class="px-6 py-3 border-t border-blue-50">
        <a href="{{ route('enseignant.encadres') }}" class="text-xs text-blue-400 hover:text-blue-500 font-medium">
          Voir tous les mémoires encadrés →
        </a>
      </div>
    @endif
  </div>

  {{-- Activité récente --}}
  <div class="bg-white border border-blue-50 rounded-2xl">
    <div class="flex items-center justify-between px-6 py-4 border-b border-blue-50">
      <p class="text-sm font-bold text-slate-700">Activité récente</p>
      <a href="{{ route('enseignant.notifications') }}" class="text-xs text-blue-400 hover:text-blue-500 font-medium">Voir tout</a>
    </div>
    @if($notifications->isEmpty())
      <x-empty-state
        title="Aucune activité"
        icon='<path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>'
      />
    @else
      <div class="divide-y divide-blue-50/50">
        @foreach($notifications as $n)
          <div class="flex items-start gap-3 px-6 py-3.5">
            <div class="h-7 w-7 rounded-lg bg-blue-50 flex items-center justify-center flex-shrink-0 mt-0.5">
              <svg class="h-3.5 w-3.5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
              </svg>
            </div>
            <div class="flex-1 min-w-0">
              <p class="text-xs text-slate-600 line-clamp-2 leading-snug">{{ $n->data['message'] ?? 'Nouvelle notification' }}</p>
              <p class="text-[10px] text-slate-400 mt-0.5">{{ $n->created_at->diffForHumans() }}</p>
            </div>
            @if(!$n->read_at)
              <div class="h-2 w-2 bg-blue-400 rounded-full flex-shrink-0 mt-1.5"></div>
            @endif
          </div>
        @endforeach
      </div>
      <div class="px-6 py-3 border-t border-blue-50">
        <a href="{{ route('enseignant.notifications') }}" class="text-xs text-blue-400 hover:text-blue-500 font-medium">
          Voir toutes les notifications →
        </a>
      </div>
    @endif
  </div>
</div>

{{-- Raccourcis --}}
<div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
  <a href="{{ route('enseignant.encadres') }}"
     class="bg-blue-50 hover:bg-blue-100 border border-blue-100 rounded-2xl p-5 flex items-center gap-4 transition">
    <div class="h-10 w-10 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
      <svg class="h-5 w-5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
      </svg>
    </div>
    <div>
      <p class="text-sm font-semibold text-slate-700">Mémoires encadrés</p>
      <p class="text-xs text-slate-400">Suivre les dépôts de vos étudiants</p>
    </div>
  </a>
  <a href="{{ route('enseignant.jury') }}"
     class="bg-slate-50 hover:bg-slate-100 border border-slate-100 rounded-2xl p-5 flex items-center gap-4 transition">
    <div class="h-10 w-10 bg-slate-100 rounded-xl flex items-center justify-center flex-shrink-0">
      <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
      </svg>
    </div>
    <div>
      <p class="text-sm font-semibold text-slate-700">Participations jury</p>
      <p class="text-xs text-slate-400">Mémoires où vous êtes membre du jury</p>
    </div>
  </a>
</div>
@endsection
