@extends('layouts.auth')
@section('title', 'Créer un compte')
@section('largeur', 'max-w-lg')

@section('content')
<h1 class="text-3xl font-medium text-slate-900">Créer un compte</h1>
<p class="mt-2 text-sm text-slate-500">Les étudiants déposent leurs mémoires, les enseignants suivent ceux qu'ils encadrent.</p>

@if($errors->any())
  <div role="alert" class="mt-6 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-900">
    Le formulaire contient {{ $errors->count() }} {{ Str::plural('erreur', $errors->count()) }}, signalée(s) sous les champs concernés.
  </div>
@endif

<form method="POST" action="{{ route('register.post') }}" class="mt-8 space-y-6">
  @csrf

  <fieldset>
    <legend class="mb-2 text-sm font-medium text-slate-700">Vous êtes</legend>
    <div class="grid grid-cols-2 gap-3">
      @foreach(['etudiant' => ['Étudiant', 'Je dépose mon mémoire'], 'enseignant' => ['Enseignant', "J'encadre et je siège en jury"]] as $valeur => [$libelle, $aide])
        <label class="cursor-pointer rounded-xl border border-slate-300 bg-white px-4 py-3 has-checked:border-blue-400 has-checked:bg-blue-50 has-focus-visible:outline-2 has-focus-visible:outline-blue-400">
          <input type="radio" name="role" value="{{ $valeur }}" class="sr-only" @checked(old('role', 'etudiant') === $valeur) />
          <span class="block font-serif text-base text-slate-900">{{ $libelle }}</span>
          <span class="block text-xs text-slate-500">{{ $aide }}</span>
        </label>
      @endforeach
    </div>
    @error('role')<p class="mt-1.5 text-sm text-red-700">{{ $message }}</p>@enderror
  </fieldset>

  <div class="grid gap-4 sm:grid-cols-2">
    @foreach(['prenom' => ['Prénom', 'given-name'], 'nom' => ['Nom', 'family-name']] as $champ => [$libelle, $auto])
      <div>
        <label for="{{ $champ }}" class="mb-1.5 block text-sm font-medium text-slate-700">{{ $libelle }}</label>
        <input id="{{ $champ }}" type="text" name="{{ $champ }}" value="{{ old($champ) }}" autocomplete="{{ $auto }}" required
          class="champ @error($champ) border-red-600 @enderror" />
        @error($champ)<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
      </div>
    @endforeach
  </div>

  <div>
    <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">Adresse e-mail</label>
    <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required
      class="champ @error('email') border-red-600 @enderror" />
    @error('email')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
  </div>

  <div class="grid gap-4 sm:grid-cols-2">
    <div>
      <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700">Mot de passe</label>
      <input id="password" type="password" name="password" autocomplete="new-password" minlength="8" required
        aria-describedby="password-aide" class="champ @error('password') border-red-600 @enderror" />
      <p id="password-aide" class="mt-1 text-xs text-slate-500">8 caractères au minimum.</p>
      @error('password')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
    </div>
    <div>
      <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-slate-700">Confirmation</label>
      <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required class="champ" />
    </div>
  </div>

  <fieldset data-pour-role="etudiant" class="space-y-4 border-t border-slate-200 pt-5">
    <legend class="sr-only">Informations étudiant</legend>
    <div>
      <label for="filiere_id" class="mb-1.5 block text-sm font-medium text-slate-700">Filière</label>
      <select id="filiere_id" name="filiere_id" class="champ @error('filiere_id') border-red-600 @enderror">
        <option value="">Choisir une filière</option>
        @foreach($filieres as $filiere)
          <option value="{{ $filiere->id }}" @selected(old('filiere_id') == $filiere->id)>{{ $filiere->nom }}</option>
        @endforeach
      </select>
      @error('filiere_id')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
      <div>
        <label for="matricule" class="mb-1.5 block text-sm font-medium text-slate-700">Matricule</label>
        <input id="matricule" type="text" name="matricule" value="{{ old('matricule') }}" placeholder="ETU-2024-001"
          class="champ @error('matricule') border-red-600 @enderror" />
        @error('matricule')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
      </div>
      <div>
        <label for="annee_promotion" class="mb-1.5 block text-sm font-medium text-slate-700">Promotion</label>
        <input id="annee_promotion" type="number" name="annee_promotion" value="{{ old('annee_promotion', date('Y')) }}"
          min="2000" max="{{ date('Y') + 1 }}" class="champ @error('annee_promotion') border-red-600 @enderror" />
        @error('annee_promotion')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
      </div>
    </div>
  </fieldset>

  <fieldset data-pour-role="enseignant" class="grid gap-4 border-t border-slate-200 pt-5 sm:grid-cols-2">
    <legend class="sr-only">Informations enseignant</legend>
    <div>
      <label for="grade" class="mb-1.5 block text-sm font-medium text-slate-700">Grade <span class="font-normal text-slate-500">(facultatif)</span></label>
      <input id="grade" type="text" name="grade" value="{{ old('grade') }}" placeholder="Maître de conférences"
        class="champ @error('grade') border-red-600 @enderror" />
      @error('grade')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
    </div>
    <div>
      <label for="specialite" class="mb-1.5 block text-sm font-medium text-slate-700">Spécialité <span class="font-normal text-slate-500">(facultatif)</span></label>
      <input id="specialite" type="text" name="specialite" value="{{ old('specialite') }}"
        class="champ @error('specialite') border-red-600 @enderror" />
      @error('specialite')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
    </div>
  </fieldset>

  <button type="submit" class="w-full rounded-full bg-blue-400 py-3 text-sm font-semibold text-white hover:bg-blue-500">
    Créer mon compte
  </button>
</form>

<p class="mt-8 border-t border-slate-200 pt-6 text-sm text-slate-600">
  Déjà inscrit ? <a href="{{ route('login') }}" class="font-medium text-blue-400 underline-offset-2 hover:underline">Se connecter</a>
</p>
@endsection
