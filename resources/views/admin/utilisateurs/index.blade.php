@extends('layouts.app')
@section('title', 'Utilisateurs')
@section('page-title', 'Utilisateurs')

@section('content')
<div class="flex items-center justify-between mb-5">
  <p class="text-sm text-slate-500">
    <span class="font-semibold text-slate-700">{{ $utilisateurs->total() }}</span> utilisateur(s)
  </p>
  <a href="{{ route('admin.utilisateurs.create') }}"
     class="inline-flex items-center gap-2 bg-blue-400 hover:bg-blue-500 text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition shadow-sm shadow-blue-100">
    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
      <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
    </svg>
    Nouvel utilisateur
  </a>
</div>

{{-- Filtres rôle --}}
<div class="flex items-center gap-2 mb-5 flex-wrap">
  @foreach(['' => 'Tous', 'etudiant' => 'Étudiants', 'enseignant' => 'Enseignants', 'administrateur' => 'Admins'] as $val => $label)
    <a href="{{ route('admin.utilisateurs', array_merge(request()->query(), ['role' => $val])) }}"
       class="text-xs font-semibold px-3.5 py-2 rounded-xl transition {{ request('role','') === $val ? 'bg-blue-400 text-white shadow-sm shadow-blue-100' : 'bg-white border border-blue-100 text-slate-500 hover:bg-blue-50' }}">
      {{ $label }}
    </a>
  @endforeach
</div>

{{-- Recherche --}}
<form action="{{ route('admin.utilisateurs') }}" method="GET" class="mb-5">
  @if(request('role'))<input type="hidden" name="role" value="{{ request('role') }}" />@endif
  <div class="relative max-w-sm">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher un utilisateur..."
      class="w-full bg-white border border-blue-100 rounded-xl px-4 py-2.5 pr-10 text-sm text-slate-700 placeholder-blue-200 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition" />
    <svg class="absolute right-3.5 top-2.5 h-5 w-5 text-blue-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
      <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
    </svg>
  </div>
</form>

@if($utilisateurs->isEmpty())
  <x-empty-state
    title="Aucun utilisateur trouvé"
    description="Aucun compte ne correspond à cette recherche."
    icon='<path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>'
  />
@else
  <div class="bg-white border border-blue-50 rounded-2xl overflow-hidden">
    <table class="w-full">
      <thead>
        <tr class="border-b border-blue-50 bg-[#F7F9FC]">
          <th class="text-left px-6 py-3 text-xs font-bold uppercase tracking-widest text-slate-400">Utilisateur</th>
          <th class="text-left px-4 py-3 text-xs font-bold uppercase tracking-widest text-slate-400">Rôle</th>
          <th class="text-left px-4 py-3 text-xs font-bold uppercase tracking-widest text-slate-400">Infos</th>
          <th class="text-left px-4 py-3 text-xs font-bold uppercase tracking-widest text-slate-400">Inscrit le</th>
          <th class="px-4 py-3"></th>
        </tr>
      </thead>
      <tbody class="divide-y divide-blue-50/50">
        @foreach($utilisateurs as $u)
          <tr class="hover:bg-blue-50/20 transition">
            <td class="px-6 py-4">
              <div class="flex items-center gap-3">
                <div class="h-8 w-8 bg-blue-400 rounded-lg flex items-center justify-center flex-shrink-0">
                  <span class="text-xs font-bold text-white">{{ strtoupper(substr($u->prenom,0,1).substr($u->nom,0,1)) }}</span>
                </div>
                <div>
                  <p class="text-sm font-semibold text-slate-700">{{ $u->prenom }} {{ $u->nom }}</p>
                  <p class="text-xs text-slate-400">{{ $u->email }}</p>
                </div>
              </div>
            </td>
            <td class="px-4 py-4">
              @php
                $roleColors = ['etudiant'=>'blue','enseignant'=>'sky','administrateur'=>'emerald'];
                $rc = $roleColors[$u->role] ?? 'slate';
              @endphp
              <span class="text-xs font-semibold bg-{{ $rc }}-50 text-{{ $rc }}-500 px-2.5 py-1 rounded-lg capitalize">
                {{ $u->role }}
              </span>
            </td>
            <td class="px-4 py-4 text-xs text-slate-400">
              @if($u->etudiant)
                {{ $u->etudiant->filiere->nom }} — {{ $u->etudiant->matricule }}
              @elseif($u->enseignant)
                {{ $u->enseignant->grade ?? '—' }}
              @else
                Administrateur
              @endif
            </td>
            <td class="px-4 py-4 text-xs text-slate-400">{{ $u->created_at->format('d/m/Y') }}</td>
            <td class="px-4 py-4">
              <a href="{{ route('admin.utilisateurs.show', $u) }}"
                 class="text-xs text-blue-400 hover:text-blue-500 font-medium">Voir</a>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div class="mt-6">{{ $utilisateurs->links() }}</div>
@endif
@endsection
