@extends('layouts.auth')
@section('title', 'Connexion')

@section('content')
<h1 class="text-3xl font-medium text-slate-900">Connexion</h1>
<p class="mt-2 text-sm text-slate-500">Avec l'adresse e-mail fournie par votre établissement.</p>

<form method="POST" action="{{ route('login.post') }}" class="mt-8 space-y-5" novalidate>
  @csrf

  <div>
    <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">Adresse e-mail</label>
    <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" autofocus required
      class="champ @error('email') border-red-600 @enderror"
      @error('email') aria-invalid="true" aria-describedby="email-erreur" @enderror />
    @error('email')
      <p id="email-erreur" class="mt-1.5 text-sm text-red-700">{{ $message }}</p>
    @enderror
  </div>

  <div>
    <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700">Mot de passe</label>
    <div class="relative">
      <input id="password" type="password" name="password" autocomplete="current-password" required
        class="champ pr-24 @error('password') border-red-600 @enderror"
        @error('password') aria-invalid="true" aria-describedby="password-erreur" @enderror />
      <button type="button" data-voir-mdp="password" aria-pressed="false" aria-label="Afficher le mot de passe"
        class="absolute inset-y-0 right-0 px-3 text-sm text-slate-500 hover:text-blue-400">
        Afficher
      </button>
    </div>
    @error('password')
      <p id="password-erreur" class="mt-1.5 text-sm text-red-700">{{ $message }}</p>
    @enderror
  </div>

  <label class="flex items-center gap-2 text-sm text-slate-600">
    <input type="checkbox" name="remember" class="h-4 w-4 rounded-sm border-slate-300 accent-blue-400" @checked(old('remember')) />
    Rester connecté sur cet appareil
  </label>

  <button type="submit" class="w-full rounded-full bg-blue-400 py-3 text-sm font-semibold text-white hover:bg-blue-500">
    Se connecter
  </button>
</form>

<div class="mt-10 border-t border-slate-200 pt-6 text-sm text-slate-600">
  <p>Première visite ? <a href="{{ route('register') }}" class="font-medium text-blue-400 underline-offset-2 hover:underline">Créer un compte</a></p>
  <p class="mt-2">Ou <a href="{{ route('search.index') }}" class="font-medium text-blue-400 underline-offset-2 hover:underline">parcourir le catalogue</a> sans compte.</p>
</div>
@endsection
