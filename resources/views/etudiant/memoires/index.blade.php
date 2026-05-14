@extends('layouts.app')
@section('title', 'Mes mémoires')
@section('page-title', 'Mes mémoires')

@section('content')
<div class="flex items-center justify-between mb-5">
  <p class="text-sm text-slate-500">
    <span class="font-semibold text-slate-700">{{ $memoires->total() }}</span> mémoire(s) déposé(s)
  </p>
  <a href="{{ route('etudiant.memoires.create') }}"
     class="inline-flex items-center gap-2 bg-blue-400 hover:bg-blue-500 text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition shadow-sm shadow-blue-100">
    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
      <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
    </svg>
    Déposer un mémoire
  </a>
</div>

{{-- Filtres statut --}}
<div class="flex items-center gap-2 mb-5 flex-wrap">
  @php
    $statuts = ['' => 'Tous', 'en_attente' => 'En attente', 'pre_valide' => 'Pré-validés', 'publie' => 'Publiés', 'rejete' => 'Rejetés'];
    $current = request('statut', '');
  @endphp
  @foreach($statuts as $val => $label)
    <a href="{{ route('etudiant.memoires.index', array_merge(request()->query(), ['statut' => $val])) }}"
       class="text-xs font-semibold px-3.5 py-2 rounded-xl transition {{ $current === $val ? 'bg-blue-400 text-white shadow-sm shadow-blue-100' : 'bg-white border border-blue-100 text-slate-500 hover:bg-blue-50' }}">
      {{ $label }}
    </a>
  @endforeach
</div>

@if($memoires->isEmpty())
  <x-empty-state
    title="Aucun mémoire trouvé"
    description="Vous n'avez pas encore déposé de mémoire."
    icon='<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>'
    :action="route('etudiant.memoires.create')"
    actionLabel="Déposer un mémoire"
  />
@else
  <div class="space-y-3">
    @foreach($memoires as $m)
      <div class="bg-white border border-blue-50 rounded-2xl p-5 hover:border-blue-200 hover:shadow-sm transition">
        <div class="flex items-start gap-4">
          <div class="flex-1 min-w-0">
            <div class="flex flex-wrap items-center gap-2 mb-2">
              <span class="text-xs font-semibold bg-blue-50 text-blue-400 px-2.5 py-1 rounded-lg">{{ $m->filiere->nom }}</span>
              <span class="text-xs text-slate-400">{{ $m->annee }}</span>
              <x-badge-statut :statut="$m->statut" />
            </div>
            <p class="text-sm font-semibold text-slate-800 truncate mb-1">{{ $m->titre }}</p>
            <p class="text-xs text-slate-400 line-clamp-2 mb-3 leading-relaxed">{{ $m->resume }}</p>
            <div class="flex items-center gap-4 text-xs text-slate-400">
              <span class="flex items-center gap-1">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                Déposé le {{ $m->date_depot->format('d/m/Y') }}
              </span>
              <span class="flex items-center gap-1">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                {{ $m->versions->count() }} version(s)
              </span>
              @if($m->encadreur)
                <span class="flex items-center gap-1">
                  <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                  </svg>
                  {{ $m->encadreur->user->prenom }} {{ $m->encadreur->user->nom }}
                </span>
              @endif
            </div>
          </div>
          <div class="flex-shrink-0 flex flex-col gap-2">
            <a href="{{ route('etudiant.memoires.lire', $m) }}"
               class="inline-flex items-center justify-center gap-1.5 bg-blue-400 hover:bg-blue-500 text-white font-semibold text-xs px-4 py-2 rounded-xl transition">
              <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
              </svg>
              Lire
            </a>
            <a href="{{ route('etudiant.memoires.show', $m) }}"
               class="border border-blue-100 text-slate-500 hover:bg-blue-50 font-medium text-xs px-4 py-2 rounded-xl transition text-center">
              Détails
            </a>
          </div>
        </div>
      </div>
    @endforeach
  </div>
  <div class="mt-6">{{ $memoires->links() }}</div>
@endif
@endsection
