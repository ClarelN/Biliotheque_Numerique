@extends('layouts.app')
@section('title', $memoire->titre)
@section('page-title', 'Détail mémoire')

@section('content')
@php $user = auth()->user(); @endphp

<div class="max-w-4xl">
  <a href="{{ route('etudiant.memoires.index') }}" class="inline-flex items-center gap-1.5 text-sm text-slate-400 hover:text-blue-500 transition mb-5">
    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
      <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
    </svg>
    Mes mémoires
  </a>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

    {{-- Colonne principale --}}
    <div class="lg:col-span-2 space-y-5">

      {{-- Infos principales --}}
      <div class="bg-white border border-blue-50 rounded-2xl p-6">
        <div class="flex flex-wrap items-center gap-2 mb-4">
          <span class="text-xs font-semibold bg-blue-50 text-blue-400 px-3 py-1 rounded-xl">{{ $memoire->filiere->nom }}</span>
          <span class="text-xs text-slate-400 bg-slate-50 px-3 py-1 rounded-xl">{{ $memoire->annee }}</span>
          <span class="text-xs text-slate-400 bg-slate-50 px-3 py-1 rounded-xl">{{ $memoire->langue }}</span>
          <x-badge-statut :statut="$memoire->statut" />
        </div>
        <h1 class="text-xl font-bold text-slate-800 mb-4 leading-snug">{{ $memoire->titre }}</h1>

        <div class="grid grid-cols-2 gap-4 bg-[#F7F9FC] rounded-xl p-4 mb-4">
          <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1">Encadreur</p>
            <p class="text-sm font-semibold text-slate-700">{{ $memoire->encadreur->user->prenom }} {{ $memoire->encadreur->user->nom }}</p>
          </div>
          <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1">Date de dépôt</p>
            <p class="text-sm text-slate-700">{{ $memoire->date_depot->format('d/m/Y') }}</p>
          </div>
          <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1">Visibilité</p>
            <p class="text-sm text-slate-700 capitalize">{{ $memoire->visibilite }}</p>
          </div>
          <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1">Versions</p>
            <p class="text-sm text-slate-700">{{ $memoire->versions->count() }} version(s)</p>
          </div>
        </div>

        <div class="mb-4">
          <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-2">Résumé</p>
          <p class="text-sm text-slate-600 leading-relaxed">{{ $memoire->resume }}</p>
        </div>

        @if($memoire->motsCles->isNotEmpty())
          <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-2">Mots-clés</p>
            <div class="flex flex-wrap gap-2">
              @foreach($memoire->motsCles as $mc)
                <span class="text-xs bg-blue-50 text-blue-400 px-3 py-1.5 rounded-xl font-medium">{{ $mc->libelle }}</span>
              @endforeach
            </div>
          </div>
        @endif
      </div>

      {{-- Rapport de conformité --}}
      @if($memoire->conformiteRapport)
        @php $rapport = $memoire->conformiteRapport; @endphp
        <div class="bg-white border border-blue-50 rounded-2xl">
          <div class="px-6 py-4 border-b border-blue-50">
            <p class="text-sm font-bold text-slate-700">Rapport de conformité automatique</p>
          </div>
          <div class="px-6 py-5">
            {{-- Score global --}}
            <div class="flex items-center gap-4 mb-5">
              <div class="h-16 w-16 rounded-2xl flex items-center justify-center flex-shrink-0
                {{ $rapport->score_classe === 'success' ? 'bg-emerald-50' : ($rapport->score_classe === 'warning' ? 'bg-amber-50' : 'bg-red-50') }}">
                <span class="text-xl font-bold
                  {{ $rapport->score_classe === 'success' ? 'text-emerald-500' : ($rapport->score_classe === 'warning' ? 'text-amber-500' : 'text-red-500') }}">
                  {{ $rapport->score_total }}
                </span>
              </div>
              <div>
                <p class="text-sm font-bold text-slate-700">Score total : {{ $rapport->score_total }}/100</p>
                <p class="text-xs text-slate-400 mt-0.5">
                  @if($rapport->score_total >= 80) Pré-validé automatiquement
                  @elseif($rapport->score_total >= 50) En attente d'examen manuel
                  @else Rejeté automatiquement
                  @endif
                </p>
                <p class="text-xs text-slate-400">Vérifié le {{ $rapport->created_at->format('d/m/Y à H:i') }}</p>
              </div>
            </div>
            {{-- Critères --}}
            <div class="space-y-3">
              @php
                $criteres = [
                  ['label'=>'Format PDF valide',        'score'=>$rapport->score_pdf,         'max'=>20],
                  ['label'=>'Contenu textuel',           'score'=>$rapport->score_texte,       'max'=>20],
                  ['label'=>'Métadonnées complètes',     'score'=>$rapport->score_metadonnees, 'max'=>20],
                  ['label'=>'Cohérence filière',         'score'=>$rapport->score_filiation,   'max'=>20],
                  ['label'=>'Originalité (similarité)',  'score'=>$rapport->score_similarite_score,  'max'=>20],
                ];
              @endphp
              @foreach($criteres as $c)
                <div>
                  <div class="flex items-center justify-between mb-1">
                    <p class="text-xs text-slate-600 font-medium">{{ $c['label'] }}</p>
                    <span class="text-xs font-bold {{ $c['score'] >= $c['max'] ? 'text-emerald-500' : ($c['score'] > 0 ? 'text-amber-500' : 'text-red-400') }}">
                      {{ $c['score'] }}/{{ $c['max'] }}
                    </span>
                  </div>
                  <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
                    <div class="h-full rounded-full transition-all
                      {{ $c['score'] >= $c['max'] ? 'bg-emerald-400' : ($c['score'] > 0 ? 'bg-amber-400' : 'bg-red-300') }}"
                      style="width: {{ ($c['score'] / $c['max']) * 100 }}%"></div>
                  </div>
                </div>
              @endforeach
            </div>
            @if($rapport->commentaire)
              <div class="mt-4 bg-amber-50 border border-amber-100 rounded-xl px-4 py-3">
                <p class="text-xs text-amber-700 leading-relaxed">{{ $rapport->commentaire }}</p>
              </div>
            @endif
          </div>
        </div>
      @endif

      {{-- Formulaire correction (si rejeté) --}}
      @if($memoire->statut === 'rejete')
        <div class="bg-white border border-red-100 rounded-2xl">
          <div class="px-6 py-4 border-b border-red-100">
            <p class="text-sm font-bold text-slate-700">Soumettre une correction</p>
          </div>
          <form method="POST" action="{{ route('etudiant.memoires.version', $memoire) }}" enctype="multipart/form-data" class="px-6 py-5 space-y-4">
            @csrf
            <div class="bg-red-50 border border-red-100 rounded-xl px-4 py-3 text-xs text-red-600 leading-relaxed">
              Votre mémoire a été rejeté. Vous pouvez déposer une version corrigée ci-dessous pour une nouvelle vérification.
            </div>
            <div>
              <label class="block text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1.5">Note de correction</label>
              <textarea name="note_version" rows="3" placeholder="Décrivez les modifications apportées..."
                class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-3 text-sm text-slate-700 placeholder-blue-200 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition resize-none"></textarea>
            </div>
            <div>
              <label class="block text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1.5">Nouveau fichier PDF <span class="text-red-400">*</span></label>
              <input type="file" name="fichier_pdf" accept=".pdf"
                class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-3 text-sm text-slate-700 outline-none focus:border-blue-300 transition file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-400 hover:file:bg-blue-100" />
            </div>
            <button type="submit" class="bg-blue-400 hover:bg-blue-500 text-white font-semibold text-sm px-6 py-2.5 rounded-xl transition shadow-sm shadow-blue-100">
              Soumettre la correction
            </button>
          </form>
        </div>
      @endif

    </div>

    {{-- Colonne latérale --}}
    <div class="space-y-4">

      {{-- Historique des versions --}}
      <div class="bg-white border border-blue-50 rounded-2xl">
        <div class="px-5 py-4 border-b border-blue-50">
          <p class="text-sm font-bold text-slate-700">Historique des versions</p>
        </div>
        @if($memoire->versions->isEmpty())
          <div class="px-5 py-6 text-center">
            <p class="text-xs text-slate-400">Aucune version enregistrée.</p>
          </div>
        @else
          <div class="divide-y divide-blue-50/50">
            @foreach($memoire->versions->sortByDesc('created_at') as $v)
              <div class="px-5 py-3.5">
                <div class="flex items-center justify-between mb-0.5">
                  <p class="text-xs font-semibold text-slate-700">Version {{ $loop->remaining + 1 }}</p>
                  <span class="text-[10px] text-slate-400">{{ $v->created_at->format('d/m/Y') }}</span>
                </div>
                @if($v->commentaire)
                  <p class="text-xs text-slate-400 leading-snug">{{ $v->commentaire }}</p>
                @endif
              </div>
            @endforeach
          </div>
        @endif
      </div>

      {{-- Validation --}}
      @if($memoire->validation)
        <div class="bg-white border border-blue-50 rounded-2xl">
          <div class="px-5 py-4 border-b border-blue-50">
            <p class="text-sm font-bold text-slate-700">Décision administrative</p>
          </div>
          <div class="px-5 py-4">
            <div class="flex items-center gap-2 mb-2">
              <x-badge-statut :statut="$memoire->validation->decision" />
            </div>
            @if($memoire->validation->commentaire)
              <p class="text-xs text-slate-500 leading-relaxed">{{ $memoire->validation->commentaire }}</p>
            @endif
            <p class="text-[10px] text-slate-400 mt-2">
              Par {{ $memoire->validation->administrateur->prenom ?? 'Admin' }}
              — {{ $memoire->validation->created_at->format('d/m/Y') }}
            </p>
          </div>
        </div>
      @endif

      {{-- Actions --}}
      @if(in_array($memoire->statut, ['en_attente','pre_valide','publie','rejete']))
        <div class="bg-white border border-blue-50 rounded-2xl p-5 space-y-2">
          <a href="{{ route('etudiant.memoires.lire', $memoire) }}"
             class="flex items-center gap-2 bg-blue-400 hover:bg-blue-500 text-white font-semibold text-sm px-4 py-2.5 rounded-xl transition shadow-sm shadow-blue-100 justify-center">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </svg>
            Lire le document complet
          </a>
          @if($memoire->statut === 'publie')
          <a href="{{ route('search.telecharger', $memoire) }}"
             class="flex items-center gap-2 border border-blue-100 text-slate-600 hover:bg-blue-50 font-medium text-sm px-4 py-2.5 rounded-xl transition justify-center">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Télécharger mon PDF
          </a>
          <div class="grid grid-cols-2 gap-2">
            <a href="{{ route('search.exporter', [$memoire, 'apa']) }}"
               class="border border-blue-100 text-slate-500 hover:bg-blue-50 font-medium text-xs px-3 py-2 rounded-xl transition text-center">
              Export APA
            </a>
            <a href="{{ route('search.exporter', [$memoire, 'bibtex']) }}"
               class="border border-blue-100 text-slate-500 hover:bg-blue-50 font-medium text-xs px-3 py-2 rounded-xl transition text-center">
              BibTeX
            </a>
          </div>
          @endif
        </div>
      @endif

    </div>
  </div>
</div>
@endsection
