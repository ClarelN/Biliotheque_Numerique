@extends('layouts.app')
@section('title', 'Nouvel utilisateur')
@section('page-title', 'Nouvel utilisateur')

@section('content')
<div class="max-w-2xl">
  <a href="{{ route('admin.utilisateurs') }}" class="inline-flex items-center gap-1.5 text-sm text-slate-400 hover:text-blue-500 transition mb-5">
    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
      <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
    </svg>
    Retour
  </a>

  <div class="bg-white border border-blue-50 rounded-2xl">
    <div class="px-6 py-4 border-b border-blue-50">
      <p class="text-sm font-bold text-slate-700">Créer un compte utilisateur</p>
    </div>
    <form method="POST" action="{{ route('admin.utilisateurs.store') }}" class="px-6 py-5 space-y-4">
      @csrf

      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1.5">Prénom <span class="text-red-400">*</span></label>
          <input type="text" name="prenom" value="{{ old('prenom') }}"
            class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-3 text-sm text-slate-700 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition @error('prenom') border-red-300 @enderror" />
          @error('prenom')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
        </div>
        <div>
          <label class="block text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1.5">Nom <span class="text-red-400">*</span></label>
          <input type="text" name="nom" value="{{ old('nom') }}"
            class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-3 text-sm text-slate-700 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition @error('nom') border-red-300 @enderror" />
          @error('nom')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
        </div>
      </div>

      <div>
        <label class="block text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1.5">Adresse e-mail <span class="text-red-400">*</span></label>
        <input type="email" name="email" value="{{ old('email') }}"
          class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-3 text-sm text-slate-700 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition @error('email') border-red-300 @enderror" />
        @error('email')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
      </div>

      @php
        $cselArrow = '<svg class="csel-arr flex-shrink-0 h-4 w-4 text-slate-400 mr-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>';
        $roleLabels = ['etudiant'=>'Étudiant','enseignant'=>'Enseignant','administrateur'=>'Administrateur'];
        $oldRole    = old('role', '');
        $oldFiliere = old('filiere_id', '');
      @endphp

      {{-- Rôle --}}
      <div>
        <label class="block text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1.5">Rôle <span class="text-red-400">*</span></label>
        <div class="csel relative">
          <button type="button" class="csel-btn w-full bg-[#F7F9FC] border {{ $errors->has('role') ? 'border-red-300' : 'border-blue-100' }} rounded-xl px-4 py-3 text-sm text-slate-700 flex items-center justify-between gap-2 text-left outline-none transition">
            <span class="csel-lbl truncate">{{ $oldRole ? ($roleLabels[$oldRole] ?? 'Sélectionner un rôle') : 'Sélectionner un rôle' }}</span>
            {!! $cselArrow !!}
          </button>
          <div class="csel-panel bg-white border border-blue-100 rounded-xl shadow-lg overflow-hidden">
            <div class="csel-opt py-2 px-4 text-sm text-slate-400 cursor-pointer hover:bg-blue-50 hover:text-blue-500 transition-colors" data-value="">Sélectionner un rôle</div>
            <div class="csel-opt py-2 px-4 text-sm text-slate-600 cursor-pointer hover:bg-blue-50 hover:text-blue-500 transition-colors {{ $oldRole==='etudiant' ? 'text-blue-500 font-semibold' : '' }}" data-value="etudiant">Étudiant</div>
            <div class="csel-opt py-2 px-4 text-sm text-slate-600 cursor-pointer hover:bg-blue-50 hover:text-blue-500 transition-colors {{ $oldRole==='enseignant' ? 'text-blue-500 font-semibold' : '' }}" data-value="enseignant">Enseignant</div>
            <div class="csel-opt py-2 px-4 text-sm text-slate-600 cursor-pointer hover:bg-blue-50 hover:text-blue-500 transition-colors {{ $oldRole==='administrateur' ? 'text-blue-500 font-semibold' : '' }}" data-value="administrateur">Administrateur</div>
          </div>
          <input type="hidden" name="role" value="{{ $oldRole }}" />
        </div>
        @error('role')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
      </div>

      {{-- Champs étudiant --}}
      <div id="fields-etudiant" class="hidden space-y-4">
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1.5">Matricule</label>
            <input type="text" name="matricule" value="{{ old('matricule') }}"
              class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-3 text-sm text-slate-700 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition @error('matricule') border-red-300 @enderror" />
            @error('matricule')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
          </div>
          <div>
            <label class="block text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1.5">Filière</label>
            <div class="csel relative">
              <button type="button" class="csel-btn w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-3 text-sm text-slate-700 flex items-center justify-between gap-2 text-left outline-none transition">
                <span class="csel-lbl truncate">{{ $oldFiliere ? ($filieres->firstWhere('id', $oldFiliere)?->nom ?? 'Sélectionner') : 'Sélectionner' }}</span>
                {!! $cselArrow !!}
              </button>
              <div class="csel-panel bg-white border border-blue-100 rounded-xl shadow-lg overflow-hidden max-h-44 overflow-y-auto">
                <div class="csel-opt py-2 px-4 text-sm text-slate-400 cursor-pointer hover:bg-blue-50 hover:text-blue-500 transition-colors" data-value="">Sélectionner</div>
                @foreach($filieres as $f)
                  <div class="csel-opt py-2 px-4 text-sm text-slate-600 cursor-pointer hover:bg-blue-50 hover:text-blue-500 transition-colors {{ $oldFiliere == $f->id ? 'text-blue-500 font-semibold' : '' }}" data-value="{{ $f->id }}">{{ $f->nom }}</div>
                @endforeach
              </div>
              <input type="hidden" name="filiere_id" value="{{ $oldFiliere }}" />
            </div>
          </div>
        </div>
      </div>

      {{-- Champs enseignant --}}
      <div id="fields-enseignant" class="hidden space-y-4">
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1.5">Grade</label>
            <input type="text" name="grade" value="{{ old('grade') }}" placeholder="Ex: Maître de conférences"
              class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-3 text-sm text-slate-700 placeholder-blue-200 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition" />
          </div>
          <div>
            <label class="block text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1.5">Spécialité</label>
            <input type="text" name="specialite" value="{{ old('specialite') }}" placeholder="Ex: Génie logiciel"
              class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-3 text-sm text-slate-700 placeholder-blue-200 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition" />
          </div>
        </div>
      </div>

      <div>
        <label class="block text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1.5">Mot de passe temporaire <span class="text-red-400">*</span></label>
        <input type="password" name="password"
          class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-3 text-sm text-slate-700 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition @error('password') border-red-300 @enderror" />
        @error('password')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
      </div>

      <div>
        <label class="block text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1.5">Confirmer le mot de passe <span class="text-red-400">*</span></label>
        <input type="password" name="password_confirmation"
          class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-3 text-sm text-slate-700 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition" />
      </div>

      <div class="pt-1 flex gap-3">
        <button type="submit" class="bg-blue-400 hover:bg-blue-500 text-white font-semibold text-sm px-6 py-2.5 rounded-xl transition shadow-sm shadow-blue-100">
          Créer le compte
        </button>
        <a href="{{ route('admin.utilisateurs') }}" class="border border-blue-100 text-slate-500 hover:bg-blue-50 font-medium text-sm px-6 py-2.5 rounded-xl transition">
          Annuler
        </a>
      </div>
    </form>
  </div>
</div>

<script>
function toggleRoleFields(role) {
  document.getElementById('fields-etudiant').classList.toggle('hidden', role !== 'etudiant');
  document.getElementById('fields-enseignant').classList.toggle('hidden', role !== 'enseignant');
}
window.addEventListener('DOMContentLoaded', function() {
  var roleInput = document.querySelector('input[name="role"]');
  if (roleInput) {
    toggleRoleFields(roleInput.value);
    roleInput.addEventListener('change', function() { toggleRoleFields(this.value); });
  }
});
</script>
@endsection
