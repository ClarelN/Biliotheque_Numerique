@extends('layouts.app')
@section('title', $query ? "« $query »" : 'Catalogue')

@php
  $libellesFacettes = [
    'filiere_id' => 'Filière',
    'annee' => 'Année de soutenance',
    'enseignant_id' => 'Encadrement',
    'langue' => 'Langue',
    'mot_cle' => 'Mots-clés',
  ];
  $tris = ['pertinence' => 'Pertinence', 'recents' => 'Les plus récents', 'consultes' => 'Les plus consultés'];
  $lien = fn (array $changements) => route('search.index', array_filter(
      array_merge(request()->except('page'), $changements),
      fn ($v) => $v !== null && $v !== ''
  ));
  $anneeCourante = (int) date('Y');
@endphp

@section('content')
<form action="{{ route('search.index') }}" method="GET" role="search" class="recherche max-w-3xl">
  @foreach(array_merge($filtres, ['tri' => request('tri')]) as $cle => $valeur)
    @if($valeur)<input type="hidden" name="{{ $cle }}" value="{{ $valeur }}" />@endif
  @endforeach
  <label for="query" class="sr-only">Rechercher par titre, auteur, résumé ou mot-clé</label>
  <input id="query" type="search" name="query" value="{{ $query }}" placeholder="Titre, auteur, résumé, mot-clé" />
  <button type="submit" class="m-1 rounded-full bg-blue-400 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-500">Rechercher</button>
</form>

<div class="mt-6 grid gap-x-12 gap-y-6 lg:grid-cols-[13rem_minmax(0,1fr)]">

  {{-- Facettes : liens texte avec effectifs, comme sur HAL. --}}
  <aside aria-label="Affiner les résultats" class="text-sm">
    <details data-ouvert-sur-bureau @if($filtres) open @endif>
      <summary class="cursor-pointer py-1 text-slate-700 lg:hidden">Affiner les résultats @if($filtres)({{ count($filtres) }})@endif</summary>

      <div class="space-y-7 pt-3 lg:pt-0">
        <section>
          <h2 class="mb-1.5 font-sans text-sm font-semibold text-slate-900">Période</h2>
          <ul class="space-y-1">
            @foreach([null => 'Toutes les années', $anneeCourante => "Depuis $anneeCourante", $anneeCourante - 1 => 'Depuis '.($anneeCourante - 1), $anneeCourante - 4 => 'Depuis '.($anneeCourante - 4)] as $depuis => $libelle)
              <li>
                @if((string) request('depuis') === (string) $depuis && !request('annee'))
                  <span class="font-semibold text-slate-900">{{ $libelle }}</span>
                @else
                  <a href="{{ $lien(['depuis' => $depuis, 'annee' => null]) }}" class="text-blue-400 hover:underline">{{ $libelle }}</a>
                @endif
              </li>
            @endforeach
          </ul>
        </section>

        @foreach($libellesFacettes as $cle => $titre)
          @continue($facettes[$cle]->isEmpty())
          <section>
            <h2 class="mb-1.5 font-sans text-sm font-semibold text-slate-900">{{ $titre }}</h2>
            <ul class="space-y-1">
              @foreach($facettes[$cle] as $valeur => $facette)
                @php $actif = (string) request($cle) === (string) $valeur; @endphp
                <li class="flex justify-between gap-3">
                  @if($actif)
                    <span class="font-semibold text-slate-900">{{ $facette['libelle'] }}</span>
                    <a href="{{ $lien([$cle => null]) }}" class="text-slate-500 hover:text-blue-400" aria-label="Retirer le filtre {{ $facette['libelle'] }}">×</a>
                  @else
                    <a href="{{ $lien([$cle => $valeur]) }}" class="min-w-0 truncate text-blue-400 hover:underline">{{ $facette['libelle'] }}</a>
                    <span class="tabular-nums text-slate-500">{{ $facette['total'] }}</span>
                  @endif
                </li>
              @endforeach
            </ul>
          </section>
        @endforeach

        @if($filtres)
          <a href="{{ route('search.index', array_filter(['query' => $query])) }}" class="inline-block text-slate-600 underline hover:text-blue-400">Effacer tous les filtres</a>
        @endif
      </div>
    </details>
  </aside>

  <section aria-labelledby="titre-resultats" class="min-w-0">
    <div class="flex flex-wrap items-baseline justify-between gap-3 border-b border-slate-200 pb-3 text-sm">
      <h2 id="titre-resultats" class="font-sans text-slate-600" aria-live="polite">
        @if($memoires->total() === 0)
          Aucun résultat
        @else
          {{ $memoires->firstItem() }} à {{ $memoires->lastItem() }} sur {{ $memoires->total() }} {{ $memoires->total() > 1 ? 'résultats' : 'résultat' }}
        @endif
        @if($query) pour <span class="font-medium text-slate-900">{{ $query }}</span>@endif
      </h2>
      <p class="flex gap-3 text-slate-600">
        <span>Trier :</span>
        @foreach($tris as $cle => $libelle)
          @continue($cle === 'pertinence' && !$query)
          @if($tri === $cle)
            <span class="font-semibold text-slate-900" aria-current="true">{{ $libelle }}</span>
          @else
            <a href="{{ $lien(['tri' => $cle]) }}" class="text-blue-400 hover:underline">{{ $libelle }}</a>
          @endif
        @endforeach
      </p>
    </div>

    @if($memoires->isEmpty())
      <div class="max-w-xl py-10 text-slate-700">
        <p>Aucun mémoire ne correspond à votre recherche.</p>
        <ul class="mt-3 list-disc space-y-1 pl-5 text-sm text-slate-600">
          <li>Vérifiez l'orthographe des mots saisis.</li>
          <li>Essayez des termes plus généraux ou des synonymes.</li>
          @if($filtres)<li><a href="{{ route('search.index', array_filter(['query' => $query])) }}" class="text-blue-400 hover:underline">Retirez les filtres</a> pour élargir la recherche.</li>@endif
        </ul>
      </div>
    @else
      <ol class="divide-y divide-slate-100">
        @foreach($memoires as $m)
          <li class="flex gap-6 py-5">
            <article class="min-w-0 flex-1">
              <h3 class="titre text-lg leading-snug">
                <a href="{{ route('search.show', $m) }}" class="text-blue-400 hover:underline">{{ $m->titre }}</a>
              </h3>
              <p class="mt-1 text-sm text-meta">
                <a href="{{ $lien(['query' => $m->etudiant->user->nom, 'page' => null]) }}" class="hover:underline">{{ $m->etudiant->user->prenom }} {{ $m->etudiant->user->nom }}</a>@if($m->encadreur), dir. {{ $m->encadreur->user->prenom }} {{ $m->encadreur->user->nom }}@endif<span class="text-slate-500">. {{ $m->filiere->nom }}, {{ $m->annee }}</span>
              </p>
              <p class="mt-1.5 line-clamp-2 text-sm leading-relaxed text-slate-700">{{ $m->resume }}</p>
              <div class="actions-resultat mt-2">
                <button type="button" data-ouvrir="citer-{{ $m->id }}">Citer</button>
                <a href="{{ route('search.lire', $m) }}">Lire en ligne</a>
                <a href="{{ route('search.index', ['filiere_id' => $m->filiere_id, 'mot_cle' => $m->motsCles->first()?->libelle]) }}">Mémoires proches</a>
                <span>Consulté {{ $m->lectures_count }} fois</span>
                @if($m->visibilite === 'restreint')<span>Accès réservé aux membres</span>@endif
              </div>
              <x-citer :id="$m->id" :memoire="$m" :apa="$citations[$m->id]['apa']" :bibtex="$citations[$m->id]['bibtex']" />
            </article>
            <a href="{{ route('search.lire', $m) }}" class="hidden shrink-0 self-start pt-1 text-sm text-blue-400 hover:underline sm:block">
              <span class="text-slate-500">[PDF]</span> {{ $m->cote }}
            </a>
          </li>
        @endforeach
      </ol>
      <div class="mt-6">{{ $memoires->links() }}</div>
    @endif
  </section>
</div>
@endsection
