@extends('layouts.app')
@section('title', $memoire->titre)
@section('page-title', 'Détail mémoire')

@section('content')
<div class="max-w-4xl">
  <a href="{{ route('search.index') }}" class="inline-flex items-center gap-1.5 text-sm text-slate-400 hover:text-blue-500 transition mb-5">
    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
      <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
    </svg>
    Retour à la recherche
  </a>

  {{-- Card principale --}}
  <div class="bg-white border border-blue-50 rounded-2xl p-8 mb-5">
    <div class="flex flex-wrap items-center gap-2 mb-4">
      <span class="text-xs font-semibold bg-blue-50 text-blue-400 px-3 py-1 rounded-xl">{{ $memoire->filiere->nom }}</span>
      <span class="text-xs text-slate-400 bg-slate-50 px-3 py-1 rounded-xl">{{ $memoire->annee }}</span>
      <span class="text-xs text-slate-400 bg-slate-50 px-3 py-1 rounded-xl">{{ $memoire->langue }}</span>
      <x-badge-statut :statut="$memoire->statut" />
    </div>

    <h1 class="text-2xl font-bold text-slate-800 mb-6 leading-snug">{{ $memoire->titre }}</h1>

    {{-- Grille infos --}}
    <div class="bg-[#F7F9FC] rounded-xl p-5 grid grid-cols-2 gap-5 mb-6">
      <div>
        <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1.5">Auteur</p>
        <p class="text-sm font-semibold text-slate-700">{{ $memoire->etudiant->user->prenom }} {{ $memoire->etudiant->user->nom }}</p>
        <p class="text-xs text-slate-400">{{ $memoire->etudiant->user->email }}</p>
      </div>
      <div>
        <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1.5">Encadreur</p>
        <p class="text-sm font-semibold text-slate-700">{{ $memoire->encadreur->user->prenom }} {{ $memoire->encadreur->user->nom }}</p>
        @if($memoire->encadreur->grade)
          <p class="text-xs text-slate-400">{{ $memoire->encadreur->grade }}</p>
        @endif
      </div>
      <div>
        <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1.5">Date de dépôt</p>
        <p class="text-sm text-slate-700">{{ $memoire->date_depot->format('d/m/Y') }}</p>
      </div>
      <div>
        <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1.5">Versions</p>
        <p class="text-sm text-slate-700">{{ $memoire->versions->count() }} version(s)</p>
      </div>
    </div>

    {{-- Résumé --}}
    <div class="mb-6">
      <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-3">Résumé</p>
      <p class="text-sm text-slate-600 leading-relaxed">{{ $memoire->resume }}</p>
    </div>

    {{-- Mots-clés --}}
    @if($memoire->motsCles->isNotEmpty())
      <div class="mb-6">
        <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-3">Mots-clés</p>
        <div class="flex flex-wrap gap-2">
          @foreach($memoire->motsCles as $mc)
            <a href="{{ route('search.index', ['mot_cle' => $mc->libelle]) }}"
               class="text-xs bg-blue-50 text-blue-400 hover:bg-blue-100 px-3 py-1.5 rounded-xl transition font-medium">
              {{ $mc->libelle }}
            </a>
          @endforeach
        </div>
      </div>
    @endif

    {{-- Jury --}}
    @if($memoire->jury->isNotEmpty())
      <div class="mb-6">
        <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-3">Jury</p>
        <div class="flex flex-wrap gap-2">
          @foreach($memoire->jury as $j)
            <span class="text-xs bg-slate-50 text-slate-500 px-3 py-1.5 rounded-xl">
              {{ $j->user->prenom }} {{ $j->user->nom }}
              <em class="text-slate-400 not-italic"> — {{ ucfirst($j->pivot->role_jury) }}</em>
            </span>
          @endforeach
        </div>
      </div>
    @endif

    {{-- Actions --}}
    <div class="border-t border-blue-50 pt-5 flex flex-wrap items-center gap-3">
      <a href="{{ route('search.lire', $memoire) }}"
         class="inline-flex items-center gap-2 bg-blue-400 hover:bg-blue-500 text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition shadow-sm shadow-blue-100">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
        </svg>
        Lire le document
      </a>
      @auth
        <a href="{{ route('search.telecharger', $memoire) }}"
           class="inline-flex items-center gap-2 border border-blue-100 text-slate-600 hover:bg-blue-50 font-medium text-sm px-5 py-2.5 rounded-xl transition">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
          </svg>
          Télécharger PDF
        </a>
        <a href="{{ route('search.exporter', [$memoire, 'apa']) }}"
           class="inline-flex items-center gap-2 border border-blue-100 text-slate-500 hover:bg-blue-50 font-medium text-sm px-5 py-2.5 rounded-xl transition">
          Export APA
        </a>
        <a href="{{ route('search.exporter', [$memoire, 'bibtex']) }}"
           class="inline-flex items-center gap-2 border border-blue-100 text-slate-500 hover:bg-blue-50 font-medium text-sm px-5 py-2.5 rounded-xl transition">
          Export BibTeX
        </a>
      @else
        <div class="flex items-center gap-3 bg-blue-50 rounded-xl px-5 py-3 text-sm text-slate-500">
          <svg class="h-4 w-4 text-blue-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
          </svg>
          <a href="{{ route('login') }}" class="text-blue-500 font-semibold hover:underline">Connectez-vous</a>
          &nbsp;pour télécharger ce mémoire.
        </div>
      @endauth
    </div>
  </div>

  {{-- Mémoires similaires --}}
  @if($similaires->isNotEmpty())
    <div>
      <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-4">Mémoires similaires</p>
      <div class="grid grid-cols-2 gap-3">
        @foreach($similaires as $s)
          <a href="{{ route('search.show', $s) }}"
             class="bg-white border border-blue-50 rounded-2xl p-4 hover:border-blue-200 hover:shadow-sm transition block">
            <p class="text-sm font-semibold text-slate-700 line-clamp-2 mb-2">{{ $s->titre }}</p>
            <div class="flex items-center gap-2 text-xs text-slate-400">
              <span class="bg-blue-50 text-blue-400 px-2 py-0.5 rounded-lg">{{ $s->filiere->nom }}</span>
              <span>{{ $s->etudiant->user->nom }}</span>
              <span>{{ $s->annee }}</span>
            </div>
          </a>
        @endforeach
      </div>
    </div>
  @endif
</div>
@endsection
