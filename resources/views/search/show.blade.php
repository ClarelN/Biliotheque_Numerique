@extends('layouts.app')
@section('title', $memoire->titre)

@section('content')
<nav aria-label="Fil d'Ariane" class="mb-6 text-sm text-slate-600">
  <a href="{{ route('search.index') }}" class="hover:text-blue-400 hover:underline">Catalogue</a>
  <span aria-hidden="true" class="mx-1.5 text-slate-400">/</span>
  <a href="{{ route('search.index', ['filiere_id' => $memoire->filiere_id]) }}" class="hover:text-blue-400 hover:underline">{{ $memoire->filiere->nom }}</a>
</nav>

<div class="grid gap-10 lg:grid-cols-[minmax(0,1fr)_20rem]">
  <article>
    <p class="cote">{{ $memoire->cote }}</p>
    <h1 class="mt-2 text-3xl leading-tight font-medium text-slate-900 sm:text-4xl">{{ $memoire->titre }}</h1>
    <p class="mt-4 text-lg text-slate-700">
      {{ $memoire->etudiant->user->prenom }} {{ $memoire->etudiant->user->nom }}
    </p>
    <p class="mt-1 text-sm text-slate-600">
      Mémoire de {{ $memoire->filiere->nom }}, soutenu en {{ $memoire->annee }}@if($memoire->encadreur), sous la direction de {{ $memoire->encadreur->user->prenom }} {{ $memoire->encadreur->user->nom }}@endif
    </p>

    <div class="mt-8 flex flex-wrap gap-3">
      <a href="{{ route('search.lire', $memoire) }}" class="inline-flex items-center rounded-xl bg-blue-400 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-500">
        Lire en ligne
      </a>
      @auth
        <a href="{{ route('search.telecharger', $memoire) }}" class="inline-flex items-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-medium text-slate-800 hover:border-blue-300">
          Télécharger le PDF
        </a>
      @endauth
    </div>
    @guest
      <p class="mt-3 text-sm text-slate-600">
        <a href="{{ route('login') }}" class="font-medium text-blue-400 hover:underline">Connectez-vous</a> pour télécharger le PDF ou exporter la référence.
      </p>
    @endguest

    <section class="mt-10 border-t border-slate-200 pt-6" aria-labelledby="titre-resume">
      <h2 id="titre-resume" class="text-xl font-medium text-slate-900">Résumé</h2>
      <p class="mt-3 max-w-prose font-serif text-[1.0625rem] leading-8 text-slate-800">{{ $memoire->resume }}</p>
    </section>

    @if($memoire->motsCles->isNotEmpty())
      <section class="mt-8" aria-labelledby="titre-mots-cles">
        <h2 id="titre-mots-cles" class="text-xl font-medium text-slate-900">Mots-clés</h2>
        <ul class="mt-3 flex flex-wrap gap-2">
          @foreach($memoire->motsCles as $mc)
            <li>
              <a href="{{ route('search.index', ['mot_cle' => $mc->libelle]) }}"
                class="inline-block border border-slate-300 bg-white px-3 py-1 text-sm text-slate-700 hover:border-blue-400 hover:text-blue-500">{{ $mc->libelle }}</a>
            </li>
          @endforeach
        </ul>
      </section>
    @endif
  </article>

  <aside class="space-y-6">
    <section class="fiche px-5 pb-10 pt-4" aria-labelledby="titre-notice">
      <h2 id="titre-notice" class="font-sans text-sm font-semibold text-slate-900">Notice</h2>
      <dl class="mt-2 grid grid-cols-[auto_1fr] gap-x-3 text-sm leading-7">
        <dt class="text-slate-500">Cote</dt><dd class="cote leading-7">{{ $memoire->cote }}</dd>
        <dt class="text-slate-500">Filière</dt><dd>{{ $memoire->filiere->nom }}</dd>
        <dt class="text-slate-500">Soutenance</dt><dd>{{ $memoire->annee }}</dd>
        <dt class="text-slate-500">Langue</dt><dd>{{ $memoire->langue }}</dd>
        <dt class="text-slate-500">Dépôt</dt><dd>{{ $memoire->date_depot?->translatedFormat('j F Y') }}</dd>
        @if($memoire->date_validation)
          <dt class="text-slate-500">Validation</dt><dd>{{ $memoire->date_validation->translatedFormat('j F Y') }}</dd>
        @endif
        <dt class="text-slate-500">Versions</dt><dd>{{ $memoire->versions->count() }}</dd>
        @if($memoire->encadreur)
          <dt class="text-slate-500">Encadreur</dt>
          <dd>{{ $memoire->encadreur->user->prenom }} {{ $memoire->encadreur->user->nom }}@if($memoire->encadreur->grade), {{ Str::lcfirst($memoire->encadreur->grade) }}@endif</dd>
        @endif
      </dl>
    </section>

    @if($memoire->jury->isNotEmpty())
      <section aria-labelledby="titre-jury">
        <h2 id="titre-jury" class="text-lg font-medium text-slate-900">Jury</h2>
        <ul class="mt-2 divide-y divide-slate-200 border-y border-slate-200 text-sm">
          @foreach($memoire->jury as $membre)
            <li class="flex justify-between gap-3 py-2">
              <span class="text-slate-800">{{ $membre->user->prenom }} {{ $membre->user->nom }}</span>
              <span class="text-slate-500">{{ ucfirst($membre->pivot->role_jury) }}</span>
            </li>
          @endforeach
        </ul>
      </section>
    @endif

    @auth
      <section aria-labelledby="titre-citer">
        <h2 id="titre-citer" class="text-lg font-medium text-slate-900">Citer ce mémoire</h2>
        <p class="mt-2 text-sm text-slate-600">Téléchargez la référence pour votre bibliographie.</p>
        <div class="mt-3 flex gap-2">
          <a href="{{ route('search.exporter', [$memoire, 'apa']) }}" class="rounded-xl border border-slate-300 bg-white px-3 py-1.5 text-sm text-slate-800 hover:border-blue-300">Format APA</a>
          <a href="{{ route('search.exporter', [$memoire, 'bibtex']) }}" class="rounded-xl border border-slate-300 bg-white px-3 py-1.5 text-sm text-slate-800 hover:border-blue-300">BibTeX</a>
        </div>
      </section>
    @endauth
  </aside>
</div>

@if($similaires->isNotEmpty())
  <section class="mt-14 border-t-2 border-slate-800 pt-5" aria-labelledby="titre-voisins">
    <h2 id="titre-voisins" class="text-xl font-medium text-slate-900">Sur la même étagère</h2>
    <ul class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
      @foreach($similaires as $voisin)
        <li class="relative border-t-2 border-blue-400 bg-white px-4 py-3">
          <p class="cote">{{ $voisin->cote }}</p>
          <a href="{{ route('search.show', $voisin) }}" class="titre mt-1 block leading-snug text-slate-900 after:absolute after:inset-0 hover:text-blue-500">{{ $voisin->titre }}</a>
          <p class="mt-1 text-sm text-slate-600">{{ $voisin->etudiant->user->prenom }} {{ $voisin->etudiant->user->nom }}, {{ $voisin->annee }}</p>
        </li>
      @endforeach
    </ul>
  </section>
@endif
@endsection
