@extends('layouts.app')
@section('title', 'Statistiques')

@php
  $graphiques = [
    ['depots', 'Dépôts par mois', 'Douze derniers mois, mois en cours compris.', $depotsParMois, 'verticale'],
    ['consultations', 'Consultations par mois', 'Lectures en ligne et téléchargements.', $consultationsParMois, 'verticale'],
    ['statuts', 'Où en sont les dépôts', 'Étape atteinte dans le circuit de validation.', $parStatut, 'horizontale'],
    ['profils', 'Qui consulte', 'Consultations par profil de lecteur, toutes périodes.', $parProfil, 'horizontale'],
  ];
  $tableau = fn ($donnees) => is_array($donnees) && isset($donnees['labels'])
    ? collect($donnees['labels'])->map(fn ($l, $i) => [$l, ...array_map(fn ($s) => $s['data'][$i], $donnees['series'])])
    : collect($donnees)->map(fn ($l) => [((array) $l)['label'], ((array) $l)['count']]);
@endphp

@section('content')
<div class="mb-6 flex flex-wrap items-end justify-between gap-4">
  <div>
    <h1 class="text-3xl font-medium text-slate-900">Statistiques</h1>
    <p class="mt-1 text-sm text-slate-600">
      @if($alimenteLe)
        Données de l'entrepôt au {{ $alimenteLe->translatedFormat('j F Y à H:i') }}, mises à jour chaque nuit.
      @else
        L'entrepôt n'a pas encore été alimenté.
      @endif
    </p>
  </div>
  <form method="POST" action="{{ route('admin.statistiques.actualiser') }}">
    @csrf
    <button type="submit" class="rounded-full border border-slate-300 px-4 py-2 text-sm font-medium text-slate-800 hover:bg-slate-50">Actualiser maintenant</button>
  </form>
</div>

<div class="mb-10 grid grid-cols-2 gap-4 lg:grid-cols-5">
  <x-stat-card label="Mémoires déposés" :value="$synthese['deposes']" />
  <x-stat-card label="Publiés" :value="$synthese['publies']" />
  <x-stat-card label="Taux de publication" :value="$synthese['taux_publication'] !== null ? $synthese['taux_publication'].' %' : '–'" detail="sur les dépôts tranchés" />
  <x-stat-card label="Délai de décision" :value="$synthese['delai_moyen_jours'] !== null ? $synthese['delai_moyen_jours'].' j' : '–'" detail="moyenne, dépôt à décision" />
  <x-stat-card label="Consultations" :value="$synthese['consultations']" detail="sur douze mois" />
</div>

<div class="grid gap-x-10 gap-y-12 lg:grid-cols-2">
  @foreach($graphiques as [$cle, $titre, $aide, $donnees, $orientation])
    <section aria-labelledby="graphique-{{ $cle }}">
      <h2 id="graphique-{{ $cle }}" class="text-lg font-medium text-slate-900">{{ $titre }}</h2>
      <p class="text-sm text-slate-500">{{ $aide }}</p>
      <div class="relative mt-4 h-64">
        <canvas data-graphique='@json($donnees)' data-orientation="{{ $orientation }}" role="img" aria-label="{{ $titre }}"></canvas>
      </div>
      <details class="mt-2 text-sm">
        <summary class="cursor-pointer text-slate-600">Voir les chiffres</summary>
        <table class="mt-2 w-full text-left">
          <tbody class="divide-y divide-slate-100">
            @foreach($tableau($donnees) as $ligne)
              <tr>
                <th scope="row" class="py-1 font-normal text-slate-600">{{ $ligne[0] }}</th>
                @foreach(array_slice($ligne, 1) as $valeur)<td class="py-1 text-right tabular-nums">{{ $valeur }}</td>@endforeach
              </tr>
            @endforeach
          </tbody>
        </table>
      </details>
    </section>
  @endforeach
</div>

<div class="mt-14 grid gap-x-10 gap-y-12 lg:grid-cols-2">
  <section aria-labelledby="titre-filieres">
    <h2 id="titre-filieres" class="text-lg font-medium text-slate-900">Par filière</h2>
    <table class="mt-3 w-full text-sm">
      <thead class="text-left text-slate-500">
        <tr class="border-b border-slate-200">
          <th scope="col" class="py-2 font-medium">Filière</th>
          <th scope="col" class="py-2 text-right font-medium">Dépôts</th>
          <th scope="col" class="py-2 text-right font-medium">Publiés</th>
          <th scope="col" class="py-2 text-right font-medium">Délai moyen</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        @foreach($parFiliere as $f)
          <tr class="{{ $f->deposes ? '' : 'text-slate-400' }}">
            <th scope="row" class="py-2 text-left font-normal">{{ $f->nom }}</th>
            <td class="py-2 text-right tabular-nums">{{ $f->deposes }}</td>
            <td class="py-2 text-right tabular-nums">{{ $f->publies }}</td>
            <td class="py-2 text-right tabular-nums">{{ $f->delai !== null ? round($f->delai).' j' : '–' }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </section>

  <section aria-labelledby="titre-consultes">
    <h2 id="titre-consultes" class="text-lg font-medium text-slate-900">Les plus consultés</h2>
    @if($plusConsultes->isEmpty())
      <p class="mt-3 text-sm text-slate-600">Aucune consultation enregistrée pour l'instant.</p>
    @else
      <ol class="mt-3 divide-y divide-slate-100 text-sm">
        @foreach($plusConsultes as $m)
          <li class="flex items-baseline gap-4 py-2">
            <div class="min-w-0 flex-1">
              <a href="{{ route('search.show', $m->memoire_id) }}" class="block truncate text-blue-400 hover:underline">{{ $m->titre }}</a>
              <span class="text-xs text-slate-500">{{ $m->cote }}</span>
            </div>
            <span class="shrink-0 tabular-nums text-slate-700" title="{{ $m->lectures }} lectures, {{ $m->telechargements }} téléchargements">{{ $m->total }}</span>
          </li>
        @endforeach
      </ol>
    @endif
  </section>
</div>
@endsection

@push('scripts')
  @vite('resources/js/statistiques.js')
@endpush
