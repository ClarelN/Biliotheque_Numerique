@extends('layouts.app')
@section('title', 'Mémoires encadrés')
@section('page-title', 'Mémoires encadrés')

@section('content')
<div class="flex items-center justify-between mb-5">
  <p class="text-sm text-slate-500">
    <span class="font-semibold text-slate-700">{{ $memoires->total() }}</span> mémoire(s) encadré(s)
  </p>
</div>

{{-- Filtres statut --}}
<div class="flex items-center gap-2 mb-5 flex-wrap">
  @php
    $statuts = ['' => 'Tous', 'en_attente' => 'En attente', 'pre_valide' => 'Pré-validés', 'publie' => 'Publiés', 'rejete' => 'Rejetés'];
    $current = request('statut', '');
  @endphp
  @foreach($statuts as $val => $label)
    <a href="{{ route('enseignant.encadres', array_merge(request()->query(), ['statut' => $val])) }}"
       class="text-xs font-semibold px-3.5 py-2 rounded-xl transition {{ $current === $val ? 'bg-blue-400 text-white shadow-sm shadow-blue-100' : 'bg-white border border-blue-100 text-slate-500 hover:bg-blue-50' }}">
      {{ $label }}
    </a>
  @endforeach
</div>

@if($memoires->isEmpty())
  <x-empty-state
    title="Aucun mémoire trouvé"
    description="Vous n'encadrez aucun mémoire pour le moment."
    icon='<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>'
  />
@else
  <div class="bg-white border border-blue-50 rounded-2xl overflow-hidden">
    <table class="w-full">
      <thead>
        <tr class="border-b border-blue-50 bg-[#F7F9FC]">
          <th class="text-left px-6 py-3 text-xs font-bold uppercase tracking-widest text-slate-400">Mémoire</th>
          <th class="text-left px-4 py-3 text-xs font-bold uppercase tracking-widest text-slate-400">Étudiant</th>
          <th class="text-left px-4 py-3 text-xs font-bold uppercase tracking-widest text-slate-400">Filière</th>
          <th class="text-left px-4 py-3 text-xs font-bold uppercase tracking-widest text-slate-400">Dépôt</th>
          <th class="text-left px-4 py-3 text-xs font-bold uppercase tracking-widest text-slate-400">Statut</th>
          <th class="px-4 py-3"></th>
        </tr>
      </thead>
      <tbody class="divide-y divide-blue-50/50">
        @foreach($memoires as $m)
          <tr class="hover:bg-blue-50/20 transition">
            <td class="px-6 py-4">
              <p class="text-sm font-semibold text-slate-700 max-w-xs truncate">{{ $m->titre }}</p>
              <p class="text-xs text-slate-400 mt-0.5">{{ $m->annee }}</p>
            </td>
            <td class="px-4 py-4">
              <p class="text-sm text-slate-600">{{ $m->etudiant->user->prenom }} {{ $m->etudiant->user->nom }}</p>
              <p class="text-xs text-slate-400">{{ $m->etudiant->matricule }}</p>
            </td>
            <td class="px-4 py-4">
              <span class="text-xs font-semibold bg-blue-50 text-blue-400 px-2.5 py-1 rounded-lg">{{ $m->filiere->nom }}</span>
            </td>
            <td class="px-4 py-4 text-xs text-slate-400 whitespace-nowrap">{{ $m->date_depot->format('d/m/Y') }}</td>
            <td class="px-4 py-4"><x-badge-statut :statut="$m->statut" /></td>
            <td class="px-4 py-4">
              <div class="flex items-center gap-2">
                <a href="{{ route('enseignant.memoires.lire', $m) }}"
                   class="inline-flex items-center gap-1 bg-blue-400 hover:bg-blue-500 text-white font-semibold text-xs px-3 py-1.5 rounded-lg transition whitespace-nowrap">
                  <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                  Lire
                </a>
                <a href="{{ route('enseignant.memoires.show', $m) }}"
                   class="text-xs text-slate-400 hover:text-blue-500 font-medium whitespace-nowrap">Voir</a>
              </div>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div class="mt-6">{{ $memoires->links() }}</div>
@endif
@endsection
