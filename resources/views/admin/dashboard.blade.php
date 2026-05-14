@extends('layouts.app')
@section('title', 'Tableau de bord')
@section('page-title', 'Tableau de bord')

@section('content')
@php $user = auth()->user(); @endphp

<div class="mb-6">
  <h1 class="text-xl font-bold text-slate-800">Bonjour, {{ $user->prenom }}</h1>
  <p class="text-sm text-slate-400 mt-0.5">Administration — Bibliothèque numérique</p>
</div>

{{-- Stats principales --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
  <x-stat-card label="Total mémoires" :value="$stats['total_memoires']" color="blue"
    icon='<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>'
  />
  <x-stat-card label="En attente" :value="$stats['en_attente']" color="amber"
    icon='<path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>'
  />
  <x-stat-card label="Publiés" :value="$stats['publies']" color="emerald"
    icon='<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>'
  />
  <x-stat-card label="Utilisateurs" :value="$stats['total_utilisateurs']" color="sky"
    icon='<path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>'
  />
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-5">
  {{-- Validations en attente --}}
  <div class="lg:col-span-2 bg-white border border-blue-50 rounded-2xl">
    <div class="flex items-center justify-between px-6 py-4 border-b border-blue-50">
      <p class="text-sm font-bold text-slate-700">Validations en attente</p>
      <a href="{{ route('admin.validations.index') }}" class="text-xs text-blue-400 hover:text-blue-500 font-medium">Voir tout</a>
    </div>
    @if($memoiresEnAttente->isEmpty())
      <x-empty-state
        title="Aucune validation en attente"
        description="Toutes les soumissions ont été traitées."
        icon='<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>'
      />
    @else
      <div class="divide-y divide-blue-50/50">
        @foreach($memoiresEnAttente as $m)
          <div class="flex items-center gap-4 px-6 py-4 hover:bg-amber-50/20 transition">
            <div class="flex-1 min-w-0">
              <p class="text-sm font-semibold text-slate-700 truncate">{{ $m->titre }}</p>
              <p class="text-xs text-slate-400 mt-0.5">
                {{ $m->etudiant->user->prenom }} {{ $m->etudiant->user->nom }}
                &mdash; {{ $m->filiere->nom }}
                &mdash; {{ $m->date_depot->format('d/m/Y') }}
              </p>
            </div>
            @if($m->conformiteRapport)
              <span class="text-xs font-bold px-2.5 py-1 rounded-lg
                {{ $m->conformiteRapport->score_total >= 80 ? 'bg-emerald-50 text-emerald-500' : ($m->conformiteRapport->score_total >= 50 ? 'bg-amber-50 text-amber-500' : 'bg-red-50 text-red-400') }}">
                {{ $m->conformiteRapport->score_total }}/100
              </span>
            @endif
            <a href="{{ route('admin.validations.show', $m) }}" class="text-xs text-blue-400 hover:text-blue-500 font-medium flex-shrink-0">Traiter</a>
          </div>
        @endforeach
      </div>
      <div class="px-6 py-3 border-t border-blue-50">
        <a href="{{ route('admin.validations.index') }}" class="text-xs text-blue-400 hover:text-blue-500 font-medium">
          Voir toutes les validations →
        </a>
      </div>
    @endif
  </div>

  {{-- Statistiques rapides --}}
  <div class="bg-white border border-blue-50 rounded-2xl">
    <div class="px-6 py-4 border-b border-blue-50">
      <p class="text-sm font-bold text-slate-700">Répartition par statut</p>
    </div>
    <div class="px-6 py-5 space-y-3">
      @php
        $statutStats = [
          ['label'=>'Publiés',     'val'=>$stats['publies'],     'color'=>'emerald', 'total'=>$stats['total_memoires']],
          ['label'=>'Pré-validés', 'val'=>$stats['pre_valides'], 'color'=>'sky',     'total'=>$stats['total_memoires']],
          ['label'=>'En attente',  'val'=>$stats['en_attente'],  'color'=>'amber',   'total'=>$stats['total_memoires']],
          ['label'=>'Rejetés',     'val'=>$stats['rejetes'],     'color'=>'red',     'total'=>$stats['total_memoires']],
        ];
      @endphp
      @foreach($statutStats as $s)
        <div>
          <div class="flex items-center justify-between mb-1">
            <p class="text-xs text-slate-600 font-medium">{{ $s['label'] }}</p>
            <span class="text-xs font-bold text-slate-700">{{ $s['val'] }}</span>
          </div>
          <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
            <div class="h-full bg-{{ $s['color'] }}-400 rounded-full"
              style="width: {{ $s['total'] > 0 ? round(($s['val'] / $s['total']) * 100) : 0 }}%"></div>
          </div>
        </div>
      @endforeach
    </div>
    <div class="px-6 pb-5">
      <a href="{{ route('admin.statistiques') }}" class="text-xs text-blue-400 hover:text-blue-500 font-medium">
        Statistiques détaillées →
      </a>
    </div>
  </div>
</div>

{{-- Raccourcis admin --}}
<div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
  @foreach([
    ['route'=>'admin.validations.index', 'label'=>'Validations', 'sub'=>'Traiter les soumissions', 'color'=>'amber'],
    ['route'=>'admin.utilisateurs', 'label'=>'Utilisateurs', 'sub'=>'Gérer les comptes', 'color'=>'blue'],
    ['route'=>'admin.filieres', 'label'=>'Filières', 'sub'=>'Gérer les filières', 'color'=>'sky'],
    ['route'=>'admin.statistiques', 'label'=>'Statistiques', 'sub'=>'Analyses & rapports', 'color'=>'emerald'],
  ] as $r)
    <a href="{{ route($r['route']) }}"
       class="bg-{{ $r['color'] }}-50 hover:bg-{{ $r['color'] }}-100 border border-{{ $r['color'] }}-100 rounded-2xl p-5 transition">
      <p class="text-sm font-semibold text-slate-700">{{ $r['label'] }}</p>
      <p class="text-xs text-slate-400 mt-0.5">{{ $r['sub'] }}</p>
    </a>
  @endforeach
</div>
@endsection
