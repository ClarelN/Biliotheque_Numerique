@extends('layouts.app')
@section('title', 'Historique des validations')
@section('page-title', 'Historique des validations')

@section('content')
<div class="flex items-center justify-between mb-5">
  <p class="text-sm text-slate-500">
    <span class="font-semibold text-slate-700">{{ $validations->total() }}</span> décision(s) enregistrée(s)
  </p>
  <a href="{{ route('admin.validations.index') }}" class="text-xs text-blue-400 hover:text-blue-500 font-medium">
    Validations en attente →
  </a>
</div>

{{-- Filtres --}}
<div class="flex items-center gap-2 mb-5 flex-wrap">
  @foreach(['' => 'Toutes', 'approuve' => 'Approuvées', 'rejete' => 'Rejetées'] as $val => $label)
    <a href="{{ route('admin.validations.historique', array_merge(request()->query(), ['decision' => $val])) }}"
       class="text-xs font-semibold px-3.5 py-2 rounded-xl transition {{ request('decision','') === $val ? 'bg-blue-400 text-white shadow-sm shadow-blue-100' : 'bg-white border border-blue-100 text-slate-500 hover:bg-blue-50' }}">
      {{ $label }}
    </a>
  @endforeach
</div>

@if($validations->isEmpty())
  <x-empty-state
    title="Aucune décision enregistrée"
    description="L'historique des validations apparaîtra ici."
    icon='<path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>'
  />
@else
  <div class="bg-white border border-blue-50 rounded-2xl overflow-hidden">
    <table class="w-full">
      <thead>
        <tr class="border-b border-blue-50 bg-[#F7F9FC]">
          <th class="text-left px-6 py-3 text-xs font-bold uppercase tracking-widest text-slate-400">Mémoire</th>
          <th class="text-left px-4 py-3 text-xs font-bold uppercase tracking-widest text-slate-400">Étudiant</th>
          <th class="text-left px-4 py-3 text-xs font-bold uppercase tracking-widest text-slate-400">Décision</th>
          <th class="text-left px-4 py-3 text-xs font-bold uppercase tracking-widest text-slate-400">Admin</th>
          <th class="text-left px-4 py-3 text-xs font-bold uppercase tracking-widest text-slate-400">Date</th>
          <th class="px-4 py-3"></th>
        </tr>
      </thead>
      <tbody class="divide-y divide-blue-50/50">
        @foreach($validations as $v)
          <tr class="hover:bg-blue-50/20 transition">
            <td class="px-6 py-4">
              <p class="text-sm font-semibold text-slate-700 max-w-xs truncate">{{ $v->memoire->titre }}</p>
              <p class="text-xs text-slate-400 mt-0.5">{{ $v->memoire->filiere->nom }} — {{ $v->memoire->annee }}</p>
            </td>
            <td class="px-4 py-4 text-sm text-slate-600">
              {{ $v->memoire->etudiant->user->prenom }} {{ $v->memoire->etudiant->user->nom }}
            </td>
            <td class="px-4 py-4">
              <span class="text-xs font-semibold px-2.5 py-1 rounded-lg
                {{ $v->decision === 'approuve' ? 'bg-emerald-50 text-emerald-500' : 'bg-red-50 text-red-400' }}">
                {{ $v->decision === 'approuve' ? 'Approuvé' : 'Rejeté' }}
              </span>
            </td>
            <td class="px-4 py-4 text-sm text-slate-600">
              {{ $v->administrateur->prenom ?? '—' }} {{ $v->administrateur->nom ?? '' }}
            </td>
            <td class="px-4 py-4 text-xs text-slate-400 whitespace-nowrap">{{ $v->created_at->format('d/m/Y') }}</td>
            <td class="px-4 py-4">
              <a href="{{ route('admin.validations.show', $v->memoire) }}"
                 class="text-xs text-blue-400 hover:text-blue-500 font-medium">Voir</a>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div class="mt-6">{{ $validations->links() }}</div>
@endif
@endsection
