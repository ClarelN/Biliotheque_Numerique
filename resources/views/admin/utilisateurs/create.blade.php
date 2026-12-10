@extends('layouts.app')
@section('title', 'Nouvel utilisateur')
@section('entete', 'Nouvel utilisateur')

@section('content')
<div class="max-w-2xl">
  <a href="{{ route('admin.utilisateurs') }}" class="inline-flex items-center gap-1.5 text-sm text-slate-400 hover:text-blue-500 transition mb-5">
    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
      <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
    </svg>
    Retour
  </a>

  <div class="bg-white border border-slate-200 rounded-2xl">
    <div class="px-6 py-4 border-b border-slate-200">
      <p class="text-sm font-bold text-slate-700">Créer un compte utilisateur</p>
    </div>
    <form method="POST" action="{{ route('admin.utilisateurs.store') }}" class="px-6 py-5 space-y-4">
      @csrf

      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-semibold text-slate-400 mb-1.5">Prénom <span class="text-red-700">*</span></label>
          <input type="text" name="prenom" value="{{ old('prenom') }}"
            class="w-full bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-700 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition @error('prenom') border-red-300 @enderror" />
          @error('prenom')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-400 mb-1.5">Nom <span class="text-red-700">*</span></label>
          <input type="text" name="nom" value="{{ old('nom') }}"
            class="w-full bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-700 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition @error('nom') border-red-300 @enderror" />
          @error('nom')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
        </div>
      </div>

      <div>
        <label class="block text-xs font-semibold text-slate-400 mb-1.5">Adresse e-mail <span class="text-red-700">*</span></label>
        <input type="email" name="email" value="{{ old('email') }}"
          class="w-full bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-700 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition @error('email') border-red-300 @enderror" />
        @error('email')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
      </div>

      @php
        $roleLabels = ['etudiant'=>'Étudiant','enseignant'=>'Enseignant','administrateur'=>'Administrateur'];
        $oldRole    = old('role', '');
        $oldFiliere = old('filiere_id', '');
      @endphp

      {{-- Rôle --}}
      <div>
        <label for="role" class="block text-xs font-semibold text-slate-400 mb-1.5">Rôle <span class="text-red-700">*</span></label>
        <x-liste name="role" :options="$roleLabels" placeholder="Choisir un rôle" required />
        @error('role')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
      </div>

      {{-- Champs étudiant --}}
      <fieldset data-pour-role="etudiant" class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-semibold text-slate-400 mb-1.5">Matricule</label>
            <input type="text" name="matricule" value="{{ old('matricule') }}"
              class="w-full bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-700 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition @error('matricule') border-red-300 @enderror" />
            @error('matricule')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
          </div>
          <div>
            <label for="filiere_id" class="block text-xs font-semibold text-slate-400 mb-1.5">Filière</label>
            <x-liste name="filiere_id" :options="$filieres->pluck('nom', 'id')" placeholder="Choisir une filière" />
          </div>
        </div>
      </fieldset>

      {{-- Champs enseignant --}}
      <fieldset data-pour-role="enseignant" class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-semibold text-slate-400 mb-1.5">Grade</label>
            <input type="text" name="grade" value="{{ old('grade') }}" placeholder="Ex: Maître de conférences"
              class="w-full bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-700 placeholder-slate-400 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition" />
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-400 mb-1.5">Spécialité</label>
            <input type="text" name="specialite" value="{{ old('specialite') }}" placeholder="Ex: Génie logiciel"
              class="w-full bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-700 placeholder-slate-400 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition" />
          </div>
        </div>
      </fieldset>

      <div>
        <label class="block text-xs font-semibold text-slate-400 mb-1.5">Mot de passe temporaire <span class="text-red-700">*</span></label>
        <input type="password" name="password"
          class="w-full bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-700 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition @error('password') border-red-300 @enderror" />
        @error('password')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
      </div>

      <div>
        <label class="block text-xs font-semibold text-slate-400 mb-1.5">Confirmer le mot de passe <span class="text-red-700">*</span></label>
        <input type="password" name="password_confirmation"
          class="w-full bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-700 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition" />
      </div>

      <div class="pt-1 flex gap-3">
        <button type="submit" class="bg-blue-400 hover:bg-blue-500 text-white font-semibold text-sm px-6 py-2.5 rounded-xl transition">
          Créer le compte
        </button>
        <a href="{{ route('admin.utilisateurs') }}" class="border border-slate-200 text-slate-500 hover:bg-blue-50 font-medium text-sm px-6 py-2.5 rounded-xl transition">
          Annuler
        </a>
      </div>
    </form>
  </div>
</div>

@endsection
