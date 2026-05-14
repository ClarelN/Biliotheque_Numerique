@extends('layouts.app')
@section('title', 'Participations jury')
@section('page-title', 'Participations jury')

@section('content')
<p class="text-sm text-slate-500 mb-5">
  <span class="font-semibold text-slate-700">{{ $memoires->total() }}</span> participation(s) en tant que membre de jury
</p>

@if($memoires->isEmpty())
  <x-empty-state
    title="Aucune participation jury"
    description="Vous n'êtes membre d'aucun jury pour le moment."
    icon='<path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>'
  />
@else
  <div class="space-y-3">
    @foreach($memoires as $m)
      @php
        $pivot = $m->jury->where('id', auth()->user()->enseignant->id)->first()?->pivot;
        $role = $pivot?->role_jury ?? 'membre';
      @endphp
      <div class="bg-white border border-blue-50 rounded-2xl p-5 hover:border-blue-200 hover:shadow-sm transition">
        <div class="flex items-start gap-4">
          <div class="flex-1 min-w-0">
            <div class="flex flex-wrap items-center gap-2 mb-2">
              <span class="text-xs font-semibold bg-blue-50 text-blue-400 px-2.5 py-1 rounded-lg">{{ $m->filiere->nom }}</span>
              <span class="text-xs text-slate-400">{{ $m->annee }}</span>
              <span class="text-xs font-semibold bg-slate-50 text-slate-500 px-2.5 py-1 rounded-lg capitalize">{{ $role }}</span>
              <x-badge-statut :statut="$m->statut" />
            </div>
            <p class="text-sm font-semibold text-slate-800 truncate mb-1">{{ $m->titre }}</p>
            <div class="flex items-center gap-4 text-xs text-slate-400">
              <span class="flex items-center gap-1">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                {{ $m->etudiant->user->prenom }} {{ $m->etudiant->user->nom }}
              </span>
              <span class="flex items-center gap-1">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                {{ $m->date_depot->format('d/m/Y') }}
              </span>
            </div>
          </div>
          <div class="flex flex-col gap-2 flex-shrink-0">
            <a href="{{ route('enseignant.memoires.lire', $m) }}"
               class="inline-flex items-center justify-center gap-1.5 bg-blue-400 hover:bg-blue-500 text-white font-semibold text-xs px-4 py-2 rounded-xl transition">
              <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
              Lire
            </a>
            <a href="{{ route('enseignant.memoires.show', $m) }}"
               class="border border-blue-100 text-slate-500 hover:bg-blue-50 font-medium text-xs px-4 py-2 rounded-xl transition text-center">
              Consulter
            </a>
          </div>
        </div>
      </div>
    @endforeach
  </div>
  <div class="mt-6">{{ $memoires->links() }}</div>
@endif
@endsection
