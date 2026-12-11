@extends('layouts.app')
@section('title', $memoire->titre)

@php
  $lectures = (int) ($consultations['lecture'] ?? 0);
  $telechargements = (int) ($consultations['telechargement'] ?? 0);
@endphp

@section('content')
<nav aria-label="Fil d'Ariane" class="mb-6 text-sm text-slate-600">
  <a href="{{ route('search.index') }}" class="text-blue-400 hover:underline">Catalogue</a>
  <span aria-hidden="true" class="mx-1.5 text-slate-400">›</span>
  <a href="{{ route('search.index', ['filiere_id' => $memoire->filiere_id]) }}" class="text-blue-400 hover:underline">{{ $memoire->filiere->nom }}</a>
  <span aria-hidden="true" class="mx-1.5 text-slate-400">›</span>
  <span>{{ $memoire->cote }}</span>
</nav>

<div class="grid gap-12 lg:grid-cols-[minmax(0,1fr)_18rem]">
  <article class="min-w-0">
    <p class="text-sm text-slate-500">Mémoire de fin d'études, {{ $memoire->annee }}</p>
    <h1 class="mt-1 text-3xl leading-tight font-medium text-slate-900 sm:text-[2.1rem]">{{ $memoire->titre }}</h1>

    <p class="mt-4 text-lg text-meta">{{ $memoire->etudiant->user->prenom }} {{ $memoire->etudiant->user->nom }}</p>
    @if($memoire->encadreur)
      <p class="text-sm text-slate-600">
        Sous la direction de
        <a href="{{ route('search.index', ['enseignant_id' => $memoire->enseignant_id]) }}" class="text-blue-400 hover:underline">{{ $memoire->encadreur->user->prenom }} {{ $memoire->encadreur->user->nom }}</a>
      </p>
    @endif

    <div class="mt-7 flex flex-wrap items-center gap-3">
      <a href="{{ route('search.lire', $memoire) }}" class="rounded-full bg-blue-400 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-500">Lire le texte intégral</a>
      @auth
        <a href="{{ route('search.telecharger', $memoire) }}" class="rounded-full border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-800 hover:bg-slate-50">Télécharger le PDF</a>
      @endauth
      <button type="button" data-ouvrir="citer-{{ $memoire->id }}" class="rounded-full border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-800 hover:bg-slate-50">Citer</button>
    </div>
    @guest
      <p class="mt-3 text-sm text-slate-600"><a href="{{ route('login') }}" class="text-blue-400 hover:underline">Connectez-vous</a> pour télécharger le PDF.</p>
    @endguest
    <x-citer :id="$memoire->id" :memoire="$memoire" :apa="$apa" :bibtex="$bibtex" />

    <section class="mt-10" aria-labelledby="titre-resume">
      <h2 id="titre-resume" class="text-xl font-medium text-slate-900">Résumé</h2>
      <p class="mt-3 max-w-prose font-serif text-[1.0625rem] leading-8 text-slate-800">{{ $memoire->resume }}</p>
    </section>

    @if($memoire->motsCles->isNotEmpty())
      <section class="mt-8" aria-labelledby="titre-mots-cles">
        <h2 id="titre-mots-cles" class="text-xl font-medium text-slate-900">Mots-clés</h2>
        <p class="mt-2 leading-relaxed">
          @foreach($memoire->motsCles as $mc)
            <a href="{{ route('search.index', ['mot_cle' => $mc->libelle]) }}" class="text-blue-400 hover:underline">{{ $mc->libelle }}</a>@if(!$loop->last)<span class="text-slate-400">, </span>@endif
          @endforeach
        </p>
      </section>
    @endif

    <section class="mt-8" aria-labelledby="titre-reference">
      <h2 id="titre-reference" class="text-xl font-medium text-slate-900">Référence</h2>
      <p class="mt-2 max-w-prose rounded-lg bg-papier px-4 py-3 font-serif leading-relaxed text-slate-800">{{ $apa }}</p>
    </section>
  </article>

  <aside class="space-y-8 text-sm">
    <section aria-labelledby="titre-notice">
      <h2 id="titre-notice" class="font-sans text-sm font-semibold text-slate-900">Notice</h2>
      <dl class="mt-2 divide-y divide-slate-100">
        @foreach(array_filter([
          'Cote' => $memoire->cote,
          'Filière' => $memoire->filiere->nom,
          'Soutenance' => $memoire->annee,
          'Langue' => $memoire->langue,
          'Déposé le' => $memoire->date_depot?->translatedFormat('j F Y'),
          'Publié le' => $memoire->date_validation?->translatedFormat('j F Y'),
          'Versions' => $memoire->versions->count(),
          'Accès' => ['public' => 'Libre', 'restreint' => 'Membres connectés', 'prive' => 'Privé'][$memoire->visibilite] ?? null,
        ]) as $terme => $valeur)
          <div class="flex justify-between gap-4 py-1.5">
            <dt class="text-slate-500">{{ $terme }}</dt>
            <dd class="text-right text-slate-800">{{ $valeur }}</dd>
          </div>
        @endforeach
      </dl>
    </section>

    <section aria-labelledby="titre-audience">
      <h2 id="titre-audience" class="font-sans text-sm font-semibold text-slate-900">Audience</h2>
      <p class="mt-2 text-slate-700"><span class="font-serif text-2xl text-slate-900">{{ $lectures }}</span> {{ $lectures > 1 ? 'lectures' : 'lecture' }} en ligne</p>
      <p class="text-slate-700"><span class="font-serif text-2xl text-slate-900">{{ $telechargements }}</span> {{ $telechargements > 1 ? 'téléchargements' : 'téléchargement' }}</p>
    </section>

    @if($memoire->jury->isNotEmpty())
      <section aria-labelledby="titre-jury">
        <h2 id="titre-jury" class="font-sans text-sm font-semibold text-slate-900">Jury</h2>
        <ul class="mt-2 space-y-1">
          @foreach($memoire->jury as $membre)
            <li class="flex justify-between gap-3"><span>{{ $membre->user->prenom }} {{ $membre->user->nom }}</span><span class="text-slate-500">{{ ['president' => 'Président', 'rapporteur' => 'Rapporteur', 'membre' => 'Membre'][$membre->pivot->role_jury] ?? $membre->pivot->role_jury }}</span></li>
          @endforeach
        </ul>
      </section>
    @endif
  </aside>
</div>

@if($similaires->isNotEmpty())
  <section class="mt-14 border-t border-slate-200 pt-8" aria-labelledby="titre-voisins">
    <h2 id="titre-voisins" class="text-xl font-medium text-slate-900">Mémoires proches</h2>
    <ul class="mt-4 grid gap-x-10 gap-y-5 md:grid-cols-2">
      @foreach($similaires as $voisin)
        <li>
          <a href="{{ route('search.show', $voisin) }}" class="titre leading-snug text-blue-400 hover:underline">{{ $voisin->titre }}</a>
          <p class="mt-0.5 text-sm text-meta">{{ $voisin->etudiant->user->prenom }} {{ $voisin->etudiant->user->nom }}, {{ $voisin->filiere->nom }}, {{ $voisin->annee }}</p>
        </li>
      @endforeach
    </ul>
  </section>
@endif
@endsection
