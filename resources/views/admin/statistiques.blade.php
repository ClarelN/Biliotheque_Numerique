@extends('layouts.app')
@section('title', 'Statistiques')

@section('content')
<h1 class="mb-6 text-3xl font-medium text-slate-900">Statistiques</h1>
<div class="mb-8 grid grid-cols-2 gap-4 md:grid-cols-4">
  <x-stat-card label="Total mémoires" :value="$stats['total']" color="blue"
    icon='<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>'
  />
  <x-stat-card label="Publiés" :value="$stats['publies']" color="emerald"
    icon='<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>'
  />
  <x-stat-card label="Étudiants" :value="$stats['etudiants']" color="sky"
    icon='<path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>'
  />
  <x-stat-card label="Enseignants" :value="$stats['enseignants']" color="amber"
    icon='<path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>'
  />
</div>

@php
  $graphiques = [
    ['depots', 'Dépôts par mois', 'Les douze derniers mois, mois en cours compris.', $depotsParMois, 'verticale'],
    ['filieres', 'Mémoires par filière', 'Tous statuts confondus.', $parFiliere, 'horizontale'],
    ['statuts', 'Où en sont les dépôts', 'Répartition par étape du circuit de validation.', $parStatut, 'horizontale'],
  ];
@endphp

<div class="grid gap-6 lg:grid-cols-2">
  @foreach($graphiques as [$cle, $titre, $aide, $donnees, $orientation])
    <section class="border border-slate-200 bg-white p-5" aria-labelledby="graphique-{{ $cle }}">
      <h2 id="graphique-{{ $cle }}" class="text-lg font-medium text-slate-900">{{ $titre }}</h2>
      <p class="text-sm text-slate-500">{{ $aide }}</p>
      <div class="relative mt-4 h-64">
        <canvas data-graphique='@json($donnees)' data-orientation="{{ $orientation }}" role="img"
          aria-label="{{ $titre }} : {{ collect($donnees)->map(fn ($l) => $l['label'].' '.$l['count'])->join(', ') }}"></canvas>
      </div>
      <details class="mt-3 text-sm">
        <summary class="cursor-pointer text-slate-600">Voir les chiffres</summary>
        <table class="mt-2 w-full text-left">
          <tbody class="divide-y divide-slate-100">
            @foreach($donnees as $ligne)
              <tr><th scope="row" class="py-1 font-normal text-slate-600">{{ $ligne['label'] }}</th><td class="py-1 text-right tabular-nums">{{ $ligne['count'] }}</td></tr>
            @endforeach
          </tbody>
        </table>
      </details>
    </section>
  @endforeach

  <section class="border border-slate-200 bg-white p-5" aria-labelledby="graphique-mots-cles">
    <h2 id="graphique-mots-cles" class="text-lg font-medium text-slate-900">Mots-clés les plus cités</h2>
    <p class="text-sm text-slate-500">Nombre de mémoires indexés sous chaque mot-clé.</p>
    @if($topMotsCles->isNotEmpty())
      @php $maximum = $topMotsCles->max('memoires_count'); @endphp
      <ol class="mt-4 space-y-2.5">
        @foreach($topMotsCles as $mc)
          <li class="grid grid-cols-[9rem_1fr_2rem] items-center gap-3 text-sm">
            <span class="truncate text-slate-700">{{ $mc->libelle }}</span>
            <span class="h-2 bg-slate-100"><span class="block h-full rounded-r bg-[#9e2f48]" style="width: {{ round($mc->memoires_count / $maximum * 100) }}%"></span></span>
            <span class="text-right tabular-nums text-slate-600">{{ $mc->memoires_count }}</span>
          </li>
        @endforeach
      </ol>
    @else
      <p class="mt-6 text-sm text-slate-500">Aucun mot-clé n'est encore rattaché à un mémoire.</p>
    @endif
  </section>
</div>
@endsection

@push('scripts')
  @vite('resources/js/statistiques.js')
@endpush
