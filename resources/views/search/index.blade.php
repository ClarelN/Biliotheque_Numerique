@extends('layouts.app')
@section('title', $query ? "« $query »" : 'Catalogue')

@section('content')
@php
  $filtresActifs = collect(request()->only(['filiere_id', 'annee', 'enseignant_id', 'langue', 'mot_cle']))->filter()->count();
  $totalPublies = \App\Models\Memoire::publie()->count();
@endphp

<section class="mb-8 grid gap-6 lg:grid-cols-[minmax(0,1fr)_auto] lg:items-end">
  <div>
    <h1 class="text-3xl font-medium text-slate-900 sm:text-4xl">Catalogue des mémoires</h1>
    <p class="mt-2 max-w-2xl text-slate-600">
      {{ $totalPublies }} {{ $totalPublies > 1 ? 'mémoires soutenus et publiés' : 'mémoire soutenu et publié' }}
      par les étudiants de l'établissement, en lecture libre.
    </p>
  </div>
</section>

<form action="{{ route('search.index') }}" method="GET" role="search" data-soumission-auto
  class="grid gap-x-6 gap-y-4 lg:grid-cols-[16rem_minmax(0,1fr)]">

  <div class="lg:col-start-2">
    <label for="query" class="sr-only">Rechercher par titre, auteur ou mot-clé</label>
    <div class="flex gap-2">
      <input id="query" type="search" name="query" value="{{ $query }}" placeholder="Titre, auteur, résumé, mot-clé…"
        class="champ py-3 text-base" />
      <button type="submit" class="shrink-0 rounded-xl bg-blue-400 px-6 text-sm font-semibold text-white hover:bg-blue-500">Rechercher</button>
    </div>
  </div>

  {{-- Filtres --}}
  <aside class="lg:row-span-2 lg:row-start-1" aria-labelledby="titre-filtres">
    <details class="group border-t-2 border-slate-800 pt-3" data-ouvert-sur-bureau @if($filtresActifs) open @endif>
      <summary class="flex cursor-pointer list-none items-baseline justify-between [&::-webkit-details-marker]:hidden">
        <h2 id="titre-filtres" class="text-lg font-medium text-slate-900">
          Affiner
          @if($filtresActifs)<span class="font-sans text-sm text-slate-500">({{ $filtresActifs }})</span>@endif
        </h2>
        @if($filtresActifs)
          <a href="{{ route('search.index', array_filter(['query' => $query])) }}" class="text-sm text-blue-400 hover:underline">Tout effacer</a>
        @endif
      </summary>

      <div class="mt-4 space-y-4">
        @php
          $listes = [
            'filiere_id' => ['Filière', 'Toutes les filières', $filieres->mapWithKeys(fn ($f) => [$f->id => $f->nom])],
            'annee' => ['Année de soutenance', 'Toutes les années', collect($annees)->mapWithKeys(fn ($a) => [$a => $a])],
            'enseignant_id' => ['Encadreur', 'Tous les encadreurs', $enseignants->mapWithKeys(fn ($e) => [$e->id => $e->user->prenom.' '.$e->user->nom])],
            'langue' => ['Langue', 'Toutes les langues', collect($langues)->mapWithKeys(fn ($l) => [$l => $l])],
            'mot_cle' => ['Mot-clé', 'Tous les mots-clés', $motsCles->mapWithKeys(fn ($m) => [$m->libelle => $m->libelle])],
          ];
        @endphp
        @foreach($listes as $nom => [$libelle, $tous, $options])
          <div>
            <label for="filtre-{{ $nom }}" class="mb-1 block text-sm text-slate-600">{{ $libelle }}</label>
            <select id="filtre-{{ $nom }}" name="{{ $nom }}" class="champ py-2">
              <option value="">{{ $tous }}</option>
              @foreach($options as $valeur => $texte)
                <option value="{{ $valeur }}" @selected((string) request($nom) === (string) $valeur)>{{ $texte }}</option>
              @endforeach
            </select>
          </div>
        @endforeach
        <noscript>
          <button type="submit" class="w-full rounded-xl border border-slate-300 py-2 text-sm">Appliquer les filtres</button>
        </noscript>
      </div>
    </details>
  </aside>

  {{-- Résultats --}}
  <section class="lg:col-start-2" aria-labelledby="titre-resultats">
    <h2 id="titre-resultats" class="mb-4 font-sans text-sm text-slate-600" aria-live="polite">
      @if($memoires->total() === 0)
        Aucun mémoire ne correspond
      @else
        {{ $memoires->total() }} {{ $memoires->total() > 1 ? 'notices' : 'notice' }}
      @endif
      @if($query) pour « <span class="text-slate-900">{{ $query }}</span> »@endif
    </h2>

    @if($memoires->isEmpty())
      <x-empty-state
        title="Rien dans les tiroirs pour cette recherche"
        description="Vérifiez l'orthographe, essayez un terme plus général ou retirez un filtre."
        :action="route('search.index')"
        action-label="Voir tout le catalogue" />
    @else
      <ol class="grid gap-5 xl:grid-cols-2">
        @foreach($memoires as $m)
          <li>
            <article class="fiche flex h-full flex-col px-6 pb-9 pt-4">
              <header class="flex items-baseline justify-between gap-3">
                <p class="cote">{{ $m->cote }}</p>
                @if($m->visibilite === 'restreint')
                  <span class="tampon text-amber-700">Accès restreint</span>
                @endif
              </header>

              <h3 class="titre mt-3 text-lg leading-snug text-slate-900">
                <a href="{{ route('search.show', $m) }}" class="after:absolute after:inset-0 hover:text-blue-500">{{ $m->titre }}</a>
              </h3>
              <p class="mt-1 text-sm text-slate-700">
                {{ $m->etudiant->user->prenom }} {{ $m->etudiant->user->nom }}
              </p>

              <dl class="mt-3 grid grid-cols-[auto_1fr] gap-x-3 gap-y-0.5 text-sm leading-7">
                <dt class="text-slate-500">Filière</dt><dd class="text-slate-800">{{ $m->filiere->nom }}</dd>
                <dt class="text-slate-500">Encadrement</dt><dd class="text-slate-800">{{ $m->encadreur?->user->prenom }} {{ $m->encadreur?->user->nom }}</dd>
                <dt class="text-slate-500">Soutenance</dt><dd class="text-slate-800">{{ $m->annee }}, en {{ Str::lower($m->langue) }}</dd>
              </dl>

              @if($m->motsCles->isNotEmpty())
                <p class="mt-3 text-sm italic text-slate-600">
                  {{ $m->motsCles->take(5)->pluck('libelle')->join(', ', ' et ') }}
                </p>
              @endif
            </article>
          </li>
        @endforeach
      </ol>
      <div class="mt-8">{{ $memoires->links() }}</div>
    @endif
  </section>
</form>
@endsection
