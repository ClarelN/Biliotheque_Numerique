@extends('layouts.app')
@section('title', 'Recherche')
@section('page-title', 'Recherche')

@section('content')
{{-- Hero search --}}
<div class="bg-white border border-blue-50 rounded-2xl p-8 mb-6">
  <h1 class="text-xl font-bold text-slate-800 mb-1">Bibliothèque numérique</h1>
  <p class="text-sm text-slate-400 mb-5">Explorez {{ \App\Models\Memoire::publie()->count() }} mémoire(s) académique(s) disponibles.</p>
  <form action="{{ route('search.index') }}" method="GET" class="flex gap-3">
    @foreach(request()->except('query') as $k => $v)
      @if($v)<input type="hidden" name="{{ $k }}" value="{{ $v }}" />@endif
    @endforeach
    <div class="relative flex-1">
      <input type="text" name="query" value="{{ $query }}" placeholder="Rechercher par titre, auteur, mots-clés..."
        class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-5 py-3.5 pr-12 text-sm text-slate-700 placeholder-blue-200 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition" />
      <svg class="absolute right-4 top-3.5 h-5 w-5 text-blue-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
      </svg>
    </div>
    <button type="submit" class="bg-blue-400 hover:bg-blue-500 text-white font-semibold text-sm px-6 py-3.5 rounded-xl transition shadow-sm shadow-blue-100">
      Rechercher
    </button>
  </form>
</div>

<div class="flex gap-5 items-start">

  {{-- Filtres --}}
  <form action="{{ route('search.index') }}" method="GET" class="w-56 flex-shrink-0 sticky top-20">
    @if($query)<input type="hidden" name="query" value="{{ $query }}" />@endif
    <div class="bg-white border border-blue-50 rounded-2xl p-5">
      <div class="flex items-center justify-between mb-4">
        <p class="text-xs font-bold text-slate-700 uppercase tracking-widest">Filtres</p>
        <a href="{{ route('search.index') }}" class="text-xs text-blue-400 hover:text-blue-500 font-medium">Réinitialiser</a>
      </div>
      @php
        $selFiliere    = request('filiere_id') ? $filieres->firstWhere('id', request('filiere_id')) : null;
        $selAnnee      = request('annee', '');
        $selEnseignant = request('enseignant_id') ? $enseignants->firstWhere('id', request('enseignant_id')) : null;
        $selLangue     = request('langue', '');
        $selMotCle     = request('mot_cle', '');
      @endphp

      {{-- macro locale : dropdown animé --}}
      @php
        function cselArrow() {
          return '<svg class="csel-arr flex-shrink-0 h-4 w-4 text-slate-400 mr-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>';
        }
      @endphp

      <div class="space-y-3">

        {{-- Filière --}}
        <div>
          <label class="block text-xs text-slate-400 mb-1">Filière</label>
          <div class="csel relative">
            <button type="button" class="csel-btn w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-3 py-2.5 text-sm text-slate-700 flex items-center justify-between gap-2 text-left focus:border-blue-300 focus:ring-2 focus:ring-blue-50 outline-none transition">
              <span class="csel-lbl truncate">{{ $selFiliere ? $selFiliere->nom : 'Toutes les filières' }}</span>
              {!! cselArrow() !!}
            </button>
            <div class="csel-panel bg-white border border-blue-100 rounded-xl shadow-lg overflow-hidden max-h-48 overflow-y-auto">
              <div class="csel-opt py-2 px-3 text-sm text-slate-500 cursor-pointer hover:bg-blue-50 hover:text-blue-500 transition-colors {{ !$selFiliere ? 'text-blue-500 font-semibold' : '' }}" data-value="">Toutes les filières</div>
              @foreach($filieres as $f)
                <div class="csel-opt py-2 px-3 text-sm text-slate-600 cursor-pointer hover:bg-blue-50 hover:text-blue-500 transition-colors {{ request('filiere_id') == $f->id ? 'text-blue-500 font-semibold' : '' }}" data-value="{{ $f->id }}">{{ $f->nom }}</div>
              @endforeach
            </div>
            <input type="hidden" name="filiere_id" value="{{ request('filiere_id', '') }}" />
          </div>
        </div>

        {{-- Année --}}
        <div>
          <label class="block text-xs text-slate-400 mb-1">Année</label>
          <div class="csel relative">
            <button type="button" class="csel-btn w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-3 py-2.5 text-sm text-slate-700 flex items-center justify-between gap-2 text-left focus:border-blue-300 focus:ring-2 focus:ring-blue-50 outline-none transition">
              <span class="csel-lbl truncate">{{ $selAnnee ?: 'Toutes les années' }}</span>
              {!! cselArrow() !!}
            </button>
            <div class="csel-panel bg-white border border-blue-100 rounded-xl shadow-lg overflow-hidden max-h-48 overflow-y-auto">
              <div class="csel-opt py-2 px-3 text-sm text-slate-500 cursor-pointer hover:bg-blue-50 hover:text-blue-500 transition-colors {{ !$selAnnee ? 'text-blue-500 font-semibold' : '' }}" data-value="">Toutes les années</div>
              @foreach($annees as $a)
                <div class="csel-opt py-2 px-3 text-sm text-slate-600 cursor-pointer hover:bg-blue-50 hover:text-blue-500 transition-colors {{ $selAnnee == $a ? 'text-blue-500 font-semibold' : '' }}" data-value="{{ $a }}">{{ $a }}</div>
              @endforeach
            </div>
            <input type="hidden" name="annee" value="{{ $selAnnee }}" />
          </div>
        </div>

        {{-- Encadreur --}}
        <div>
          <label class="block text-xs text-slate-400 mb-1">Encadreur</label>
          <div class="csel relative">
            <button type="button" class="csel-btn w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-3 py-2.5 text-sm text-slate-700 flex items-center justify-between gap-2 text-left focus:border-blue-300 focus:ring-2 focus:ring-blue-50 outline-none transition">
              <span class="csel-lbl truncate">{{ $selEnseignant ? $selEnseignant->user->prenom.' '.$selEnseignant->user->nom : 'Tous les encadreurs' }}</span>
              {!! cselArrow() !!}
            </button>
            <div class="csel-panel bg-white border border-blue-100 rounded-xl shadow-lg overflow-hidden max-h-48 overflow-y-auto">
              <div class="csel-opt py-2 px-3 text-sm text-slate-500 cursor-pointer hover:bg-blue-50 hover:text-blue-500 transition-colors {{ !$selEnseignant ? 'text-blue-500 font-semibold' : '' }}" data-value="">Tous les encadreurs</div>
              @foreach($enseignants as $e)
                <div class="csel-opt py-2 px-3 text-sm text-slate-600 cursor-pointer hover:bg-blue-50 hover:text-blue-500 transition-colors {{ request('enseignant_id') == $e->id ? 'text-blue-500 font-semibold' : '' }}" data-value="{{ $e->id }}">{{ $e->user->prenom }} {{ $e->user->nom }}</div>
              @endforeach
            </div>
            <input type="hidden" name="enseignant_id" value="{{ request('enseignant_id', '') }}" />
          </div>
        </div>

        {{-- Langue --}}
        <div>
          <label class="block text-xs text-slate-400 mb-1">Langue</label>
          <div class="csel relative">
            <button type="button" class="csel-btn w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-3 py-2.5 text-sm text-slate-700 flex items-center justify-between gap-2 text-left focus:border-blue-300 focus:ring-2 focus:ring-blue-50 outline-none transition">
              <span class="csel-lbl truncate">{{ $selLangue ?: 'Toutes les langues' }}</span>
              {!! cselArrow() !!}
            </button>
            <div class="csel-panel bg-white border border-blue-100 rounded-xl shadow-lg overflow-hidden max-h-48 overflow-y-auto">
              <div class="csel-opt py-2 px-3 text-sm text-slate-500 cursor-pointer hover:bg-blue-50 hover:text-blue-500 transition-colors {{ !$selLangue ? 'text-blue-500 font-semibold' : '' }}" data-value="">Toutes les langues</div>
              @foreach($langues as $l)
                <div class="csel-opt py-2 px-3 text-sm text-slate-600 cursor-pointer hover:bg-blue-50 hover:text-blue-500 transition-colors {{ $selLangue === $l ? 'text-blue-500 font-semibold' : '' }}" data-value="{{ $l }}">{{ $l }}</div>
              @endforeach
            </div>
            <input type="hidden" name="langue" value="{{ $selLangue }}" />
          </div>
        </div>

        {{-- Mot-clé --}}
        <div>
          <label class="block text-xs text-slate-400 mb-1">Mot-clé</label>
          <div class="csel relative">
            <button type="button" class="csel-btn w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-3 py-2.5 text-sm text-slate-700 flex items-center justify-between gap-2 text-left focus:border-blue-300 focus:ring-2 focus:ring-blue-50 outline-none transition">
              <span class="csel-lbl truncate">{{ $selMotCle ?: 'Tous les mots-clés' }}</span>
              {!! cselArrow() !!}
            </button>
            <div class="csel-panel bg-white border border-blue-100 rounded-xl shadow-lg overflow-hidden max-h-48 overflow-y-auto">
              <div class="csel-opt py-2 px-3 text-sm text-slate-500 cursor-pointer hover:bg-blue-50 hover:text-blue-500 transition-colors {{ !$selMotCle ? 'text-blue-500 font-semibold' : '' }}" data-value="">Tous les mots-clés</div>
              @foreach($motsCles as $mc)
                <div class="csel-opt py-2 px-3 text-sm text-slate-600 cursor-pointer hover:bg-blue-50 hover:text-blue-500 transition-colors {{ $selMotCle === $mc->libelle ? 'text-blue-500 font-semibold' : '' }}" data-value="{{ $mc->libelle }}">{{ $mc->libelle }}</div>
              @endforeach
            </div>
            <input type="hidden" name="mot_cle" value="{{ $selMotCle }}" />
          </div>
        </div>
        <button type="submit" class="w-full bg-blue-400 hover:bg-blue-500 text-white font-semibold text-sm py-2.5 rounded-xl transition shadow-sm shadow-blue-100 mt-2">
          Appliquer
        </button>
      </div>
    </div>
  </form>

  {{-- Résultats --}}
  <div class="flex-1 min-w-0">
    <div class="flex items-center justify-between mb-4">
      <p class="text-sm text-slate-500">
        <span class="font-semibold text-slate-700">{{ $memoires->total() }}</span> résultat(s)
        @if($query) pour <span class="text-blue-400 font-semibold">« {{ $query }} »</span>@endif
      </p>
    </div>

    @if($memoires->isEmpty())
      <x-empty-state
        title="Aucun mémoire trouvé"
        description="Essayez d'autres mots-clés ou réinitialisez les filtres."
        icon='<path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>'
      />
    @else
      <div class="space-y-3">
        @foreach($memoires as $m)
        <div class="bg-white border border-blue-50 rounded-2xl p-5 hover:border-blue-200 hover:shadow-sm transition">
          <div class="flex items-start gap-4">
            <div class="flex-1 min-w-0">
              <div class="flex flex-wrap items-center gap-2 mb-2">
                <span class="text-xs font-semibold bg-blue-50 text-blue-400 px-2.5 py-1 rounded-lg">{{ $m->filiere->nom }}</span>
                <span class="text-xs text-slate-400">{{ $m->annee }}</span>
                <span class="text-xs text-slate-400">{{ $m->langue }}</span>
                @if($m->visibilite === 'restreint')
                  <span class="text-xs font-semibold bg-amber-50 text-amber-500 px-2.5 py-1 rounded-lg">Restreint</span>
                @endif
              </div>
              <a href="{{ route('search.show', $m) }}" class="block text-sm font-semibold text-slate-800 hover:text-blue-500 transition line-clamp-1 mb-1">
                {{ $m->titre }}
              </a>
              <p class="text-xs text-slate-400 line-clamp-2 mb-3 leading-relaxed">{{ $m->resume }}</p>
              <div class="flex items-center gap-4 text-xs text-slate-400 mb-3">
                <span class="flex items-center gap-1">
                  <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                  {{ $m->etudiant->user->prenom }} {{ $m->etudiant->user->nom }}
                </span>
                <span class="flex items-center gap-1">
                  <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                  {{ $m->encadreur->user->prenom }} {{ $m->encadreur->user->nom }}
                </span>
              </div>
              @if($m->motsCles->isNotEmpty())
                <div class="flex flex-wrap gap-1.5">
                  @foreach($m->motsCles->take(5) as $mc)
                    <span class="text-xs bg-slate-50 text-slate-400 px-2.5 py-1 rounded-lg">{{ $mc->libelle }}</span>
                  @endforeach
                </div>
              @endif
            </div>
            <div class="flex-shrink-0 flex flex-col gap-2">
              <a href="{{ route('search.lire', $m) }}"
                 class="inline-flex items-center justify-center gap-1.5 bg-blue-400 hover:bg-blue-500 text-white font-semibold text-xs px-4 py-2 rounded-xl transition">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                Lire
              </a>
              <a href="{{ route('search.show', $m) }}" class="border border-blue-100 text-slate-500 hover:bg-blue-50 font-medium text-xs px-4 py-2 rounded-xl transition text-center">
                Détails
              </a>
            </div>
          </div>
        </div>
        @endforeach
      </div>
      <div class="mt-6">{{ $memoires->links() }}</div>
    @endif
  </div>
</div>
@endsection
