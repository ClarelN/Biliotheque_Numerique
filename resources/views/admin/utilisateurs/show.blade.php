@extends('layouts.app')
@section('title', $utilisateur->prenom . ' ' . $utilisateur->nom)
@section('page-title', 'Profil utilisateur')

@section('content')
<div class="max-w-3xl">
  <a href="{{ route('admin.utilisateurs') }}" class="inline-flex items-center gap-1.5 text-sm text-slate-400 hover:text-blue-500 transition mb-5">
    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
      <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
    </svg>
    Utilisateurs
  </a>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

    {{-- Carte identité --}}
    <div class="bg-white border border-blue-50 rounded-2xl p-6 flex flex-col items-center text-center">
      <div class="h-20 w-20 bg-blue-400 rounded-2xl flex items-center justify-center mb-4">
        <span class="text-2xl font-bold text-white">{{ strtoupper(substr($utilisateur->prenom,0,1).substr($utilisateur->nom,0,1)) }}</span>
      </div>
      <p class="text-base font-bold text-slate-800">{{ $utilisateur->prenom }} {{ $utilisateur->nom }}</p>
      <p class="text-xs text-slate-400 mt-0.5 mb-4">{{ $utilisateur->email }}</p>
      @php
        $roleColors = ['etudiant'=>'blue','enseignant'=>'sky','administrateur'=>'emerald'];
        $rc = $roleColors[$utilisateur->role] ?? 'slate';
      @endphp
      <span class="text-xs font-semibold bg-{{ $rc }}-50 text-{{ $rc }}-500 px-3 py-1.5 rounded-xl capitalize mb-4">
        {{ $utilisateur->role }}
      </span>
      <div class="w-full space-y-2 text-left">
        @if($utilisateur->etudiant)
          <div class="flex items-center justify-between bg-[#F7F9FC] rounded-xl px-3 py-2">
            <span class="text-xs text-slate-400">Filière</span>
            <span class="text-xs font-semibold text-slate-700">{{ $utilisateur->etudiant->filiere->nom }}</span>
          </div>
          <div class="flex items-center justify-between bg-[#F7F9FC] rounded-xl px-3 py-2">
            <span class="text-xs text-slate-400">Matricule</span>
            <span class="text-xs font-semibold text-slate-700">{{ $utilisateur->etudiant->matricule }}</span>
          </div>
          <div class="flex items-center justify-between bg-[#F7F9FC] rounded-xl px-3 py-2">
            <span class="text-xs text-slate-400">Mémoires</span>
            <span class="text-xs font-semibold text-slate-700">{{ $utilisateur->etudiant->memoires->count() }}</span>
          </div>
        @elseif($utilisateur->enseignant)
          @if($utilisateur->enseignant->grade)
            <div class="flex items-center justify-between bg-[#F7F9FC] rounded-xl px-3 py-2">
              <span class="text-xs text-slate-400">Grade</span>
              <span class="text-xs font-semibold text-slate-700">{{ $utilisateur->enseignant->grade }}</span>
            </div>
          @endif
          <div class="flex items-center justify-between bg-[#F7F9FC] rounded-xl px-3 py-2">
            <span class="text-xs text-slate-400">Encadrements</span>
            <span class="text-xs font-semibold text-slate-700">{{ $utilisateur->enseignant->memoires->count() }}</span>
          </div>
        @endif
        <div class="flex items-center justify-between bg-[#F7F9FC] rounded-xl px-3 py-2">
          <span class="text-xs text-slate-400">Inscrit le</span>
          <span class="text-xs font-semibold text-slate-700">{{ $utilisateur->created_at->format('d/m/Y') }}</span>
        </div>
      </div>
    </div>

    {{-- Détails & actions --}}
    <div class="lg:col-span-2 space-y-4">

      {{-- Mémoires (si étudiant) --}}
      @if($utilisateur->etudiant && $utilisateur->etudiant->memoires->isNotEmpty())
        <div class="bg-white border border-blue-50 rounded-2xl">
          <div class="px-6 py-4 border-b border-blue-50">
            <p class="text-sm font-bold text-slate-700">Mémoires déposés</p>
          </div>
          <div class="divide-y divide-blue-50/50">
            @foreach($utilisateur->etudiant->memoires->take(5) as $m)
              <div class="flex items-center gap-4 px-6 py-3.5">
                <div class="flex-1 min-w-0">
                  <p class="text-sm font-semibold text-slate-700 truncate">{{ $m->titre }}</p>
                  <p class="text-xs text-slate-400 mt-0.5">{{ $m->date_depot->format('d/m/Y') }}</p>
                </div>
                <x-badge-statut :statut="$m->statut" />
                <a href="{{ route('admin.validations.show', $m) }}" class="text-xs text-blue-400 hover:text-blue-500 font-medium">Voir</a>
              </div>
            @endforeach
          </div>
        </div>
      @endif

      {{-- Actions compte --}}
      <div class="bg-white border border-blue-50 rounded-2xl p-6">
        <p class="text-sm font-bold text-slate-700 mb-4">Actions sur le compte</p>
        <div class="space-y-2">
          @if($utilisateur->id !== auth()->id())
            <form method="POST" action="{{ route('admin.utilisateurs.toggle', $utilisateur) }}">
              @csrf
              <button type="submit"
                class="w-full flex items-center gap-3 bg-[#F7F9FC] hover:bg-amber-50 border border-blue-100 rounded-xl px-4 py-3 text-sm text-slate-600 font-medium transition">
                <svg class="h-4 w-4 text-amber-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                </svg>
                Activer / Désactiver le compte
              </button>
            </form>
          @endif
        </div>
      </div>

    </div>
  </div>
</div>
@endsection
