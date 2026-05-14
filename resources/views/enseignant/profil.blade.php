@extends('layouts.app')
@section('title', 'Mon profil')
@section('page-title', 'Mon profil')

@section('content')
@php $user = auth()->user(); $enseignant = $user->enseignant; @endphp

<div class="max-w-4xl">
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

    {{-- Carte identité --}}
    <div class="bg-white border border-blue-50 rounded-2xl p-6 flex flex-col items-center text-center">
      <div class="h-20 w-20 bg-blue-400 rounded-2xl flex items-center justify-center mb-4">
        <span class="text-2xl font-bold text-white">{{ strtoupper(substr($user->prenom,0,1).substr($user->nom,0,1)) }}</span>
      </div>
      <p class="text-base font-bold text-slate-800">{{ $user->prenom }} {{ $user->nom }}</p>
      <p class="text-xs text-slate-400 mt-0.5 mb-4">{{ $user->email }}</p>
      <div class="w-full space-y-2">
        <div class="flex items-center justify-between bg-[#F7F9FC] rounded-xl px-4 py-2.5">
          <span class="text-xs text-slate-400">Rôle</span>
          <span class="text-xs font-semibold text-blue-400">Enseignant</span>
        </div>
        @if($enseignant->grade)
          <div class="flex items-center justify-between bg-[#F7F9FC] rounded-xl px-4 py-2.5">
            <span class="text-xs text-slate-400">Grade</span>
            <span class="text-xs font-semibold text-slate-700">{{ $enseignant->grade }}</span>
          </div>
        @endif
        @if($enseignant->specialite)
          <div class="flex items-center justify-between bg-[#F7F9FC] rounded-xl px-4 py-2.5">
            <span class="text-xs text-slate-400">Spécialité</span>
            <span class="text-xs font-semibold text-slate-700">{{ $enseignant->specialite }}</span>
          </div>
        @endif
        <div class="flex items-center justify-between bg-[#F7F9FC] rounded-xl px-4 py-2.5">
          <span class="text-xs text-slate-400">Encadrements</span>
          <span class="text-xs font-semibold text-slate-700">{{ $enseignant->memoires()->count() }}</span>
        </div>
      </div>
    </div>

    {{-- Formulaires --}}
    <div class="lg:col-span-2 space-y-5">

      {{-- Infos personnelles --}}
      <div class="bg-white border border-blue-50 rounded-2xl">
        <div class="px-6 py-4 border-b border-blue-50">
          <p class="text-sm font-bold text-slate-700">Informations personnelles</p>
        </div>
        <form method="POST" action="{{ route('enseignant.profil.update') }}" class="px-6 py-5 space-y-4">
          @csrf @method('PUT')
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1.5">Prénom</label>
              <input type="text" name="prenom" value="{{ old('prenom', $user->prenom) }}"
                class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-3 text-sm text-slate-700 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition @error('prenom') border-red-300 @enderror" />
              @error('prenom')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
            </div>
            <div>
              <label class="block text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1.5">Nom</label>
              <input type="text" name="nom" value="{{ old('nom', $user->nom) }}"
                class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-3 text-sm text-slate-700 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition @error('nom') border-red-300 @enderror" />
              @error('nom')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
            </div>
          </div>
          <div>
            <label class="block text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1.5">Adresse e-mail</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}"
              class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-3 text-sm text-slate-700 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition @error('email') border-red-300 @enderror" />
            @error('email')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1.5">Grade</label>
              <input type="text" name="grade" value="{{ old('grade', $enseignant->grade) }}"
                placeholder="Ex: Maître de conférences"
                class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-3 text-sm text-slate-700 placeholder-blue-200 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition" />
            </div>
            <div>
              <label class="block text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1.5">Spécialité</label>
              <input type="text" name="specialite" value="{{ old('specialite', $enseignant->specialite) }}"
                placeholder="Ex: Génie logiciel"
                class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-3 text-sm text-slate-700 placeholder-blue-200 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition" />
            </div>
          </div>
          <div class="pt-1">
            <button type="submit" class="bg-blue-400 hover:bg-blue-500 text-white font-semibold text-sm px-6 py-2.5 rounded-xl transition shadow-sm shadow-blue-100">
              Sauvegarder
            </button>
          </div>
        </form>
      </div>

      {{-- Mot de passe --}}
      <div class="bg-white border border-blue-50 rounded-2xl">
        <div class="px-6 py-4 border-b border-blue-50 flex items-center justify-between">
          <p class="text-sm font-bold text-slate-700">Mot de passe</p>
          <button type="button" onclick="togglePasswordSection()"
            class="text-xs text-blue-400 hover:text-blue-500 font-medium">Modifier le mot de passe</button>
        </div>
        <div id="password-section" class="hidden px-6 py-5">
          <form method="POST" action="{{ route('enseignant.profil.update') }}" class="space-y-4">
            @csrf @method('PUT')
            <input type="hidden" name="change_password" value="1" />
            <div>
              <label class="block text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1.5">Mot de passe actuel</label>
              <input type="password" name="current_password"
                class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-3 text-sm text-slate-700 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition @error('current_password') border-red-300 @enderror" />
              @error('current_password')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
            </div>
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1.5">Nouveau mot de passe</label>
                <input type="password" name="password"
                  class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-3 text-sm text-slate-700 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition @error('password') border-red-300 @enderror" />
                @error('password')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
              </div>
              <div>
                <label class="block text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1.5">Confirmation</label>
                <input type="password" name="password_confirmation"
                  class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-3 text-sm text-slate-700 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition" />
              </div>
            </div>
            <div class="pt-1">
              <button type="submit" class="bg-blue-400 hover:bg-blue-500 text-white font-semibold text-sm px-6 py-2.5 rounded-xl transition shadow-sm shadow-blue-100">
                Mettre à jour le mot de passe
              </button>
            </div>
          </form>
        </div>
        <div id="password-placeholder" class="px-6 py-5">
          <p class="text-sm text-slate-400">••••••••••••</p>
        </div>
      </div>

    </div>
  </div>
</div>

<script>
function togglePasswordSection() {
  const section = document.getElementById('password-section');
  const placeholder = document.getElementById('password-placeholder');
  section.classList.toggle('hidden');
  placeholder.classList.toggle('hidden');
}
</script>
@endsection
