@extends('layouts.app')
@section('title', 'Catalogue')

@section('content')
<section class="mx-auto max-w-2xl pt-10 pb-14 text-center sm:pt-16">
  <h1 class="font-serif text-5xl font-semibold tracking-tight text-blue-500 sm:text-6xl">Bib<span class="text-slate-800">Num</span></h1>
  <p class="mt-3 text-slate-600">Les mémoires soutenus à {{ config('app.etablissement') }}, en texte intégral.</p>

  <form action="{{ route('search.index') }}" method="GET" role="search" class="recherche mt-8">
    <label for="query" class="sr-only">Rechercher par titre, auteur, résumé ou mot-clé</label>
    <input id="query" type="search" name="query" placeholder="Titre, auteur, résumé, mot-clé" autofocus />
    <button type="submit" class="m-1 rounded-full bg-blue-400 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-500">Rechercher</button>
  </form>
  <p class="mt-4 text-sm text-slate-500">
    {{ $total }} {{ $total > 1 ? 'mémoires consultables' : 'mémoire consultable' }}.
    <a href="{{ route('search.index', ['tri' => 'recents']) }}" class="text-blue-400 hover:underline">Parcourir tout le fonds</a>
  </p>
</section>

<div class="grid gap-12 border-t border-slate-200 pt-10 lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]">
  <section aria-labelledby="titre-recents">
    <h2 id="titre-recents" class="text-xl font-medium text-slate-900">Derniers mémoires publiés</h2>
    @forelse($recents as $m)
      <article class="mt-5">
        <h3 class="titre text-lg leading-snug"><a href="{{ route('search.show', $m) }}" class="text-blue-400 hover:underline">{{ $m->titre }}</a></h3>
        <p class="mt-0.5 text-sm text-meta">{{ $m->etudiant->user->prenom }} {{ $m->etudiant->user->nom }}, {{ $m->filiere->nom }}, {{ $m->annee }}</p>
      </article>
    @empty
      <p class="mt-4 text-slate-600">Aucun mémoire n'est encore publié.</p>
    @endforelse
  </section>

  <section aria-labelledby="titre-filieres">
    <h2 id="titre-filieres" class="text-xl font-medium text-slate-900">Parcourir par filière</h2>
    <ul class="mt-4 space-y-1.5">
      @foreach($filieres as $f)
        <li class="flex justify-between gap-3 text-sm">
          @if($f->memoires_count)
            <a href="{{ route('search.index', ['filiere_id' => $f->id]) }}" class="text-blue-400 hover:underline">{{ $f->nom }}</a>
          @else
            <span class="text-slate-500">{{ $f->nom }}</span>
          @endif
          <span class="tabular-nums text-slate-500">{{ $f->memoires_count }}</span>
        </li>
      @endforeach
    </ul>
  </section>
</div>
@endsection
