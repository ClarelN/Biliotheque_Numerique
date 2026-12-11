@extends('layouts.app')
@section('title', 'Lecture : '.$memoire->titre)

@php
  $telechargement = match (true) {
    request()->routeIs('etudiant.*') => route('etudiant.memoires.telecharger', $memoire),
    request()->routeIs('enseignant.*') => route('enseignant.memoires.telecharger', $memoire),
    request()->routeIs('admin.*') => route('admin.validations.telecharger', $memoire),
    auth()->check() => route('search.telecharger', $memoire),
    default => null,
  };
  $retour = url()->previous() !== url()->current() ? url()->previous() : route('search.index');
@endphp

@section('content')
<div class="grid gap-6 lg:grid-cols-[17rem_minmax(0,1fr)]">

  <aside class="lg:sticky lg:top-24 lg:self-start">
    <a href="{{ $retour }}" class="text-sm text-slate-600 hover:text-blue-400 hover:underline">Retour</a>

    <div class="mt-3 rounded-xl bg-papier px-5 py-4">
      <p class="cote">{{ $memoire->cote }}</p>
      <h1 class="mt-2 text-lg leading-snug font-medium text-slate-900">{{ $memoire->titre }}</h1>
      <dl class="mt-3 grid grid-cols-[auto_1fr] gap-x-3 text-sm leading-7">
        <dt class="text-slate-500">Auteur</dt><dd>{{ $memoire->etudiant->user->prenom }} {{ $memoire->etudiant->user->nom }}</dd>
        @if($memoire->encadreur)
          <dt class="text-slate-500">Encadreur</dt><dd>{{ $memoire->encadreur->user->prenom }} {{ $memoire->encadreur->user->nom }}</dd>
        @endif
        <dt class="text-slate-500">Année</dt><dd>{{ $memoire->annee }}</dd>
        <dt class="text-slate-500">Langue</dt><dd>{{ $memoire->langue }}</dd>
      </dl>
      @auth
        @if($memoire->statut !== 'publie')
          <x-badge-statut :statut="$memoire->statut" class="mt-3" />
        @endif
      @endauth
    </div>

    @if($telechargement)
      <a href="{{ $telechargement }}" class="mt-4 flex justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-800 hover:border-blue-300">
        Télécharger le PDF
      </a>
    @endif
  </aside>

  <section data-lecteur="{{ $streamUrl }}" data-echelle="1.2" aria-label="Lecteur du document"
    class="flex min-w-0 flex-col overflow-hidden rounded-xl border border-slate-200 bg-slate-100 fullscreen:bg-slate-800">

    <div class="flex h-12 shrink-0 items-center gap-3 border-b border-slate-300 bg-papier px-3 text-sm text-slate-700">
      <div class="flex items-center gap-1">
        <button type="button" data-lecteur-action="precedente" class="grid h-8 w-8 place-items-center rounded-lg hover:bg-slate-200" aria-label="Page précédente">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        </button>
        <label class="flex items-center gap-1.5">
          <span class="sr-only">Aller à la page</span>
          <input data-lecteur-page type="number" value="1" min="1" inputmode="numeric"
            class="w-14 rounded-lg border border-slate-300 bg-white py-0.5 text-center tabular-nums" />
        </label>
        <span class="tabular-nums">sur <span data-lecteur-total>…</span></span>
        <button type="button" data-lecteur-action="suivante" class="grid h-8 w-8 place-items-center rounded-lg hover:bg-slate-200" aria-label="Page suivante">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </button>
      </div>

      <div class="ml-auto flex items-center gap-1">
        <button type="button" data-lecteur-action="zoom-moins" class="grid h-8 w-8 place-items-center rounded-lg text-lg hover:bg-slate-200" aria-label="Réduire">−</button>
        <span data-lecteur-zoom class="w-14 text-center tabular-nums" aria-live="polite">120 %</span>
        <button type="button" data-lecteur-action="zoom-plus" class="grid h-8 w-8 place-items-center rounded-lg text-lg hover:bg-slate-200" aria-label="Agrandir">+</button>
        <button type="button" data-lecteur-action="plein-ecran" class="ml-1 grid h-8 w-8 place-items-center rounded-lg hover:bg-slate-200" aria-label="Plein écran">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/></svg>
        </button>
      </div>
    </div>

    <div data-lecteur-pages tabindex="0" aria-label="Pages du document, flèches gauche et droite pour changer de page"
      class="relative flex h-[calc(100vh-12rem)] min-h-[32rem] flex-col items-center gap-4 overflow-auto p-4 [&_.page-pdf]:shrink-0 [&_.page-pdf]:bg-white [&_.page-pdf]:shadow [&_canvas]:h-full [&_canvas]:w-full">
      <p data-lecteur-chargement class="m-auto text-sm text-slate-600">Ouverture du document…</p>
      <div data-lecteur-erreur hidden class="m-auto max-w-sm text-center">
        <p class="font-serif text-lg text-slate-800">Ce document ne peut pas s'afficher ici.</p>
        <p class="mt-1 text-sm text-slate-600">Le fichier est peut-être endommagé ou dans un format non pris en charge.</p>
        @if($telechargement)
          <a href="{{ $telechargement }}" class="mt-4 inline-block rounded-xl bg-blue-400 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-500">Télécharger le PDF</a>
        @endif
      </div>
    </div>
  </section>
</div>
@endsection

@push('scripts')
  @vite('resources/js/lecteur.js')
@endpush
