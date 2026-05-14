@extends('layouts.auth')
@section('title', 'Connexion')

@section('content')
<div>
  <h2 class="text-2xl font-bold text-slate-800 mb-1">Bon retour</h2>
  <p class="text-sm text-slate-400 mb-8">Connectez-vous à votre espace institutionnel.</p>

  <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
    @csrf

    <div>
      <label class="block text-xs font-semibold uppercase tracking-widest text-slate-400 mb-2">Adresse e-mail</label>
      <input
        type="email" name="email" value="{{ old('email') }}" autofocus
        placeholder="votre@institution.edu"
        class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-3 text-sm text-slate-700 placeholder-blue-200 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition @error('email') border-red-300 @enderror"
      />
      @error('email')
        <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
      @enderror
    </div>

    <div>
      <label class="block text-xs font-semibold uppercase tracking-widest text-slate-400 mb-2">Mot de passe</label>
      <div class="relative">
        <input
          type="password" name="password" id="password-input"
          placeholder="••••••••"
          class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-3 pr-11 text-sm text-slate-700 placeholder-blue-200 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition @error('password') border-red-300 @enderror"
        />
        <button type="button" onclick="togglePassword()" class="absolute right-3 top-3 text-slate-400 hover:text-slate-600 transition">
          <svg id="eye-icon" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
          </svg>
        </button>
      </div>
      @error('password')
        <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
      @enderror
    </div>

    <div class="flex items-center gap-2">
      <input type="checkbox" name="remember" id="remember" class="h-4 w-4 rounded border-blue-200 text-blue-400 focus:ring-blue-300" />
      <label for="remember" class="text-sm text-slate-500">Se souvenir de moi</label>
    </div>

    <button type="submit" class="w-full bg-blue-400 hover:bg-blue-500 active:bg-blue-600 text-white font-semibold text-sm py-3 rounded-xl transition shadow-sm shadow-blue-100 mt-2">
      Se connecter
    </button>
  </form>

  <p class="mt-6 text-center text-xs text-slate-400">
    Pas encore de compte ?
    <a href="{{ route('register') }}" class="text-blue-400 font-semibold hover:underline">Créer un compte</a>
  </p>
  <p class="mt-2 text-center text-xs text-slate-300">
    Accès réservé aux membres de l'institution.
  </p>
</div>

<script>
  function togglePassword() {
    const input = document.getElementById('password-input');
    input.type = input.type === 'password' ? 'text' : 'password';
  }
</script>
@endsection
