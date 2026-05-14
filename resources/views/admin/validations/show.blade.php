@extends('layouts.app')
@section('title', 'Valider un mémoire')
@section('page-title', 'Valider un mémoire')

@section('content')
<div class="max-w-4xl">
  <a href="{{ route('admin.validations.index') }}" class="inline-flex items-center gap-1.5 text-sm text-slate-400 hover:text-blue-500 transition mb-5">
    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
      <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
    </svg>
    Retour aux validations
  </a>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

    {{-- Détails mémoire --}}
    <div class="lg:col-span-2 space-y-5">
      <div class="bg-white border border-blue-50 rounded-2xl p-6">
        <div class="flex flex-wrap items-center gap-2 mb-4">
          <span class="text-xs font-semibold bg-blue-50 text-blue-400 px-3 py-1 rounded-xl">{{ $memoire->filiere->nom }}</span>
          <span class="text-xs text-slate-400 bg-slate-50 px-3 py-1 rounded-xl">{{ $memoire->annee }}</span>
          <x-badge-statut :statut="$memoire->statut" />
        </div>
        <h1 class="text-xl font-bold text-slate-800 mb-4 leading-snug">{{ $memoire->titre }}</h1>
        <div class="grid grid-cols-2 gap-4 bg-[#F7F9FC] rounded-xl p-4 mb-4">
          <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1">Étudiant</p>
            <p class="text-sm font-semibold text-slate-700">{{ $memoire->etudiant->user->prenom }} {{ $memoire->etudiant->user->nom }}</p>
            <p class="text-xs text-slate-400">{{ $memoire->etudiant->matricule }}</p>
          </div>
          <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1">Encadreur</p>
            <p class="text-sm font-semibold text-slate-700">{{ $memoire->encadreur->user->prenom }} {{ $memoire->encadreur->user->nom }}</p>
          </div>
          <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1">Date de dépôt</p>
            <p class="text-sm text-slate-700">{{ $memoire->date_depot->format('d/m/Y') }}</p>
          </div>
          <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1">Langue</p>
            <p class="text-sm text-slate-700">{{ $memoire->langue }}</p>
          </div>
        </div>
        <div>
          <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-2">Résumé</p>
          <p class="text-sm text-slate-600 leading-relaxed">{{ $memoire->resume }}</p>
        </div>
      </div>

      {{-- Rapport conformité --}}
      @if($memoire->conformiteRapport)
        @php $rapport = $memoire->conformiteRapport; @endphp
        <div class="bg-white border border-blue-50 rounded-2xl p-6">
          <div class="flex items-center gap-4 mb-5">
            <div class="h-14 w-14 rounded-2xl flex items-center justify-center
              {{ $rapport->score_classe === 'success' ? 'bg-emerald-50' : ($rapport->score_classe === 'warning' ? 'bg-amber-50' : 'bg-red-50') }}">
              <span class="text-xl font-bold
                {{ $rapport->score_classe === 'success' ? 'text-emerald-500' : ($rapport->score_classe === 'warning' ? 'text-amber-500' : 'text-red-500') }}">
                {{ $rapport->score_total }}
              </span>
            </div>
            <div>
              <p class="text-sm font-bold text-slate-700">Score de conformité : {{ $rapport->score_total }}/100</p>
              <p class="text-xs text-slate-400">Vérifié le {{ $rapport->created_at->format('d/m/Y à H:i') }}</p>
            </div>
          </div>
          <div class="space-y-3">
            @php
              $criteres = [
                ['label'=>'Format PDF valide',       'score'=>$rapport->score_pdf,         'max'=>20],
                ['label'=>'Contenu textuel',          'score'=>$rapport->score_texte,       'max'=>20],
                ['label'=>'Métadonnées complètes',    'score'=>$rapport->score_metadonnees, 'max'=>20],
                ['label'=>'Cohérence filière',        'score'=>$rapport->score_filiation,   'max'=>20],
                ['label'=>'Originalité',              'score'=>$rapport->score_similarite_score,  'max'=>20],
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
                  <div class="h-full rounded-full {{ $c['score'] >= $c['max'] ? 'bg-emerald-400' : ($c['score'] > 0 ? 'bg-amber-400' : 'bg-red-300') }}"
                    style="width: {{ ($c['score'] / $c['max']) * 100 }}%"></div>
                </div>
              </div>
            @endforeach
          </div>
          @if($rapport->commentaire)
            <div class="mt-4 bg-[#F7F9FC] rounded-xl px-4 py-3">
              <p class="text-xs text-slate-500">{{ $rapport->commentaire }}</p>
            </div>
          @endif
        </div>
      @endif
    </div>

    {{-- Formulaire décision --}}
    <div class="space-y-4">
      <div class="bg-white border border-blue-50 rounded-2xl p-6">
        <p class="text-sm font-bold text-slate-700 mb-4">Décision administrative</p>
        <form method="POST" action="{{ route('admin.validations.decider', $memoire) }}">
          @csrf
          <div class="space-y-3 mb-4">
            <label class="flex items-start gap-3 bg-[#F7F9FC] border-2 border-transparent rounded-xl px-4 py-3 cursor-pointer hover:border-emerald-200 transition has-[:checked]:border-emerald-400 has-[:checked]:bg-emerald-50/50">
              <input type="radio" name="decision" value="approuve" class="mt-0.5 text-emerald-500" required />
              <div>
                <p class="text-sm font-semibold text-slate-700">Approuver et publier</p>
                <p class="text-xs text-slate-400">Le mémoire sera visible dans la bibliothèque.</p>
              </div>
            </label>
            <label class="flex items-start gap-3 bg-[#F7F9FC] border-2 border-transparent rounded-xl px-4 py-3 cursor-pointer hover:border-red-200 transition has-[:checked]:border-red-300 has-[:checked]:bg-red-50/30">
              <input type="radio" name="decision" value="rejete" class="mt-0.5 text-red-400" required />
              <div>
                <p class="text-sm font-semibold text-slate-700">Rejeter</p>
                <p class="text-xs text-slate-400">L'étudiant sera notifié pour corrections.</p>
              </div>
            </label>
          </div>
          <div class="mb-4">
            <label class="block text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1.5">Commentaire</label>
            <textarea name="commentaire" rows="4" placeholder="Motif ou remarques pour l'étudiant..."
              class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-3 text-sm text-slate-700 placeholder-blue-200 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition resize-none"></textarea>
          </div>
          @error('decision')<p class="mb-2 text-xs text-red-400">{{ $message }}</p>@enderror
          <button type="submit"
            class="w-full bg-blue-400 hover:bg-blue-500 text-white font-semibold text-sm py-2.5 rounded-xl transition shadow-sm shadow-blue-100">
            Confirmer la décision
          </button>
        </form>
      </div>

      {{-- Lire / Télécharger PDF --}}
      <a href="{{ route('admin.validations.lire', $memoire) }}"
         class="flex items-center gap-2 bg-blue-400 hover:bg-blue-500 text-white font-semibold text-sm px-4 py-3 rounded-xl transition justify-center shadow-sm shadow-blue-100">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
        </svg>
        Lire le document
      </a>
      <a href="{{ route('admin.validations.telecharger', $memoire) }}"
         class="flex items-center gap-2 bg-white border border-blue-100 hover:bg-blue-50 text-slate-600 font-medium text-sm px-4 py-3 rounded-xl transition justify-center">
        <svg class="h-4 w-4 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
        Télécharger le PDF
      </a>
    </div>

  </div>
</div>
@endsection
