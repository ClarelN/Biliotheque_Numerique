@extends('layouts.app')
@section('title', 'Validations')
@section('page-title', 'Validations')

@section('content')
<div class="flex items-center justify-between mb-5">
  <p class="text-sm text-slate-500">
    <span class="font-semibold text-slate-700">{{ $memoires->total() }}</span> mémoire(s) en attente de validation
  </p>
  <a href="{{ route('admin.validations.historique') }}" class="text-xs text-blue-400 hover:text-blue-500 font-medium">
    Voir l'historique →
  </a>
</div>

@if($memoires->isEmpty())
  <x-empty-state
    title="Aucune validation en attente"
    description="Toutes les soumissions ont été traitées."
    icon='<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>'
  />
@else
  <div class="space-y-3">
    @foreach($memoires as $m)
      @php $rapport = $m->conformiteRapport; @endphp
      <div class="bg-white border border-blue-50 rounded-2xl p-5 hover:border-blue-200 hover:shadow-sm transition">
        <div class="flex items-start gap-4">
          <div class="flex-1 min-w-0">
            <div class="flex flex-wrap items-center gap-2 mb-2">
              <span class="text-xs font-semibold bg-blue-50 text-blue-400 px-2.5 py-1 rounded-lg">{{ $m->filiere->nom }}</span>
              <span class="text-xs text-slate-400">{{ $m->annee }}</span>
              <x-badge-statut :statut="$m->statut" />
            </div>
            <p class="text-sm font-semibold text-slate-800 truncate mb-1">{{ $m->titre }}</p>
            <div class="flex items-center gap-4 text-xs text-slate-400 mb-3">
              <span>{{ $m->etudiant->user->prenom }} {{ $m->etudiant->user->nom }}</span>
              <span>Déposé le {{ $m->date_depot->format('d/m/Y') }}</span>
            </div>

            {{-- Critères conformité --}}
            @if($rapport)
              <div class="grid grid-cols-5 gap-2">
                @php
                  $criteres = [
                    ['label'=>'PDF',           'score'=>$rapport->score_pdf,         'max'=>20],
                    ['label'=>'Texte',         'score'=>$rapport->score_texte,       'max'=>20],
                    ['label'=>'Métadonnées',   'score'=>$rapport->score_metadonnees, 'max'=>20],
                    ['label'=>'Cohérence',     'score'=>$rapport->score_filiation,   'max'=>20],
                    ['label'=>'Originalité',   'score'=>$rapport->score_similarite_score,  'max'=>20],
                  ];
                @endphp
                @foreach($criteres as $c)
                  <div class="text-center">
                    <div class="h-8 w-8 mx-auto rounded-lg flex items-center justify-center text-xs font-bold mb-1
                      {{ $c['score'] >= $c['max'] ? 'bg-emerald-50 text-emerald-500' : ($c['score'] > 0 ? 'bg-amber-50 text-amber-500' : 'bg-red-50 text-red-400') }}">
                      {{ $c['score'] }}
                    </div>
                    <p class="text-[10px] text-slate-400">{{ $c['label'] }}</p>
                  </div>
                @endforeach
              </div>
            @endif
          </div>

          <div class="flex-shrink-0 flex flex-col items-end gap-2">
            @if($rapport)
              <span class="text-lg font-bold
                {{ $rapport->score_total >= 80 ? 'text-emerald-500' : ($rapport->score_total >= 50 ? 'text-amber-500' : 'text-red-400') }}">
                {{ $rapport->score_total }}<span class="text-xs text-slate-400 font-normal">/100</span>
              </span>
            @endif
            <a href="{{ route('admin.validations.lire', $m) }}"
               class="inline-flex items-center gap-1.5 bg-blue-400 hover:bg-blue-500 text-white font-semibold text-xs px-4 py-2 rounded-xl transition shadow-sm shadow-blue-100">
              <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
              Lire le PDF
            </a>
            <a href="{{ route('admin.validations.show', $m) }}"
               class="border border-blue-100 text-slate-600 hover:bg-blue-50 font-semibold text-xs px-4 py-2 rounded-xl transition text-center">
              Traiter
            </a>
          </div>
        </div>
      </div>
    @endforeach
  </div>
  <div class="mt-6">{{ $memoires->links() }}</div>
@endif
@endsection
