@extends('layouts.app')
@section('title', $memoire->titre)
@section('page-title', 'Détail mémoire')

@section('content')
<div class="max-w-4xl">
  <a href="{{ route('enseignant.encadres') }}" class="inline-flex items-center gap-1.5 text-sm text-slate-400 hover:text-blue-500 transition mb-5">
    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
      <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
    </svg>
    Retour
  </a>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    <div class="lg:col-span-2 space-y-5">

      {{-- Infos principales --}}
      <div class="bg-white border border-blue-50 rounded-2xl p-6">
        <div class="flex flex-wrap items-center gap-2 mb-4">
          <span class="text-xs font-semibold bg-blue-50 text-blue-400 px-3 py-1 rounded-xl">{{ $memoire->filiere->nom }}</span>
          <span class="text-xs text-slate-400 bg-slate-50 px-3 py-1 rounded-xl">{{ $memoire->annee }}</span>
          <span class="text-xs text-slate-400 bg-slate-50 px-3 py-1 rounded-xl">{{ $memoire->langue }}</span>
          <x-badge-statut :statut="$memoire->statut" />
        </div>
        <h1 class="text-xl font-bold text-slate-800 mb-4 leading-snug">{{ $memoire->titre }}</h1>

        <div class="grid grid-cols-2 gap-4 bg-[#F7F9FC] rounded-xl p-4 mb-4">
          <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1">Étudiant</p>
            <p class="text-sm font-semibold text-slate-700">{{ $memoire->etudiant->user->prenom }} {{ $memoire->etudiant->user->nom }}</p>
            <p class="text-xs text-slate-400">{{ $memoire->etudiant->matricule }}</p>
          </div>
          <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1">Date de dépôt</p>
            <p class="text-sm text-slate-700">{{ $memoire->date_depot->format('d/m/Y') }}</p>
          </div>
          <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1">Visibilité</p>
            <p class="text-sm text-slate-700 capitalize">{{ $memoire->visibilite }}</p>
          </div>
          <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1">Versions</p>
            <p class="text-sm text-slate-700">{{ $memoire->versions->count() }} version(s)</p>
          </div>
        </div>

        <div class="mb-4">
          <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-2">Résumé</p>
          <p class="text-sm text-slate-600 leading-relaxed">{{ $memoire->resume }}</p>
        </div>

        @if($memoire->motsCles->isNotEmpty())
          <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-2">Mots-clés</p>
            <div class="flex flex-wrap gap-2">
              @foreach($memoire->motsCles as $mc)
                <span class="text-xs bg-blue-50 text-blue-400 px-3 py-1.5 rounded-xl font-medium">{{ $mc->libelle }}</span>
              @endforeach
            </div>
          </div>
        @endif
      </div>

      {{-- Jury --}}
      @if($memoire->jury->isNotEmpty())
        <div class="bg-white border border-blue-50 rounded-2xl p-6">
          <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-3">Composition du jury</p>
          <div class="space-y-2">
            @foreach($memoire->jury as $j)
              <div class="flex items-center justify-between bg-[#F7F9FC] rounded-xl px-4 py-3">
                <div>
                  <p class="text-sm font-semibold text-slate-700">{{ $j->user->prenom }} {{ $j->user->nom }}</p>
                  @if($j->grade)<p class="text-xs text-slate-400">{{ $j->grade }}</p>@endif
                </div>
                <span class="text-xs font-semibold bg-slate-100 text-slate-500 px-3 py-1 rounded-lg capitalize">
                  {{ $j->pivot->role_jury }}
                </span>
              </div>
            @endforeach
          </div>
        </div>
      @endif

      {{-- Rapport conformité --}}
      @if($memoire->conformiteRapport)
        @php $rapport = $memoire->conformiteRapport; @endphp
        <div class="bg-white border border-blue-50 rounded-2xl p-6">
          <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-4">Rapport de conformité</p>
          <div class="flex items-center gap-4 mb-4">
            <div class="h-14 w-14 rounded-2xl flex items-center justify-center
              {{ $rapport->score_classe === 'success' ? 'bg-emerald-50' : ($rapport->score_classe === 'warning' ? 'bg-amber-50' : 'bg-red-50') }}">
              <span class="text-lg font-bold
                {{ $rapport->score_classe === 'success' ? 'text-emerald-500' : ($rapport->score_classe === 'warning' ? 'text-amber-500' : 'text-red-500') }}">
                {{ $rapport->score_total }}
              </span>
            </div>
            <div>
              <p class="text-sm font-bold text-slate-700">{{ $rapport->score_total }}/100</p>
              <p class="text-xs text-slate-400">Vérifié le {{ $rapport->created_at->format('d/m/Y') }}</p>
            </div>
          </div>
          @if($rapport->commentaire)
            <p class="text-xs text-slate-500 leading-relaxed bg-[#F7F9FC] rounded-xl px-4 py-3">{{ $rapport->commentaire }}</p>
          @endif
        </div>
      @endif

    </div>

    {{-- Colonne latérale --}}
    <div class="space-y-4">

      {{-- Actions --}}
      <div class="bg-white border border-blue-50 rounded-2xl p-5 space-y-2">
        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Actions</p>
        <a href="{{ route('enseignant.memoires.lire', $memoire) }}"
           class="flex items-center gap-2 bg-blue-400 hover:bg-blue-500 text-white font-semibold text-sm px-4 py-2.5 rounded-xl transition shadow-sm shadow-blue-100 justify-center">
          <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
          </svg>
          Lire le document
        </a>
        @if($memoire->statut === 'publie')
          <a href="{{ route('search.telecharger', $memoire) }}"
             class="flex items-center gap-2 border border-blue-100 text-slate-600 hover:bg-blue-50 font-medium text-sm px-4 py-2.5 rounded-xl transition justify-center">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Télécharger PDF
          </a>
        @endif
      </div>

      {{-- Versions --}}
      <div class="bg-white border border-blue-50 rounded-2xl">
        <div class="px-5 py-4 border-b border-blue-50">
          <p class="text-sm font-bold text-slate-700">Versions</p>
        </div>
        @if($memoire->versions->isEmpty())
          <div class="px-5 py-5 text-center">
            <p class="text-xs text-slate-400">Aucune version.</p>
          </div>
        @else
          <div class="divide-y divide-blue-50/50">
            @foreach($memoire->versions->sortByDesc('created_at') as $v)
              <div class="px-5 py-3.5">
                <div class="flex items-center justify-between mb-0.5">
                  <p class="text-xs font-semibold text-slate-700">Version {{ $loop->remaining + 1 }}</p>
                  <span class="text-[10px] text-slate-400">{{ $v->created_at->format('d/m/Y') }}</span>
                </div>
                @if($v->commentaire)<p class="text-xs text-slate-400">{{ $v->commentaire }}</p>@endif
              </div>
            @endforeach
          </div>
        @endif
      </div>

    </div>
  </div>
</div>
@endsection
