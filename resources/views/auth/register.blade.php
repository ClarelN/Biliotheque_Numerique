@extends('layouts.auth')
@section('title', 'Créer un compte')

@section('content')
<div class="w-full max-w-lg mx-auto">

  {{-- En-tête --}}
  <div class="text-center mb-8">
    <div class="inline-flex items-center justify-center h-12 w-12 rounded-2xl bg-blue-50 mb-4">
      <svg class="h-6 w-6 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
      </svg>
    </div>
    <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Créer un compte</h1>
    <p class="text-sm text-slate-400 mt-1">Rejoignez la bibliothèque numérique</p>
  </div>

  <div class="bg-white border border-blue-50 rounded-2xl shadow-sm shadow-blue-50 p-8">

    @if($errors->any())
      <div class="mb-5 bg-red-50 border border-red-100 rounded-xl px-4 py-3 text-xs text-red-500 space-y-1">
        @foreach($errors->all() as $error)
          <p>{{ $error }}</p>
        @endforeach
      </div>
    @endif

    <form method="POST" action="{{ route('register.post') }}" id="register-form">
      @csrf

      {{-- Choix du rôle --}}
      <div class="mb-6">
        <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-3">Je suis</p>
        <div class="grid grid-cols-2 gap-3">
          <label class="role-card cursor-pointer">
            <input type="radio" name="role" value="etudiant" class="sr-only"
                   {{ old('role', 'etudiant') === 'etudiant' ? 'checked' : '' }}>
            <div class="role-card-inner flex flex-col items-center gap-2 border-2 rounded-xl p-4 transition-all
                        {{ old('role', 'etudiant') === 'etudiant' ? 'border-blue-400 bg-blue-50/60' : 'border-slate-100 bg-slate-50 hover:border-blue-200' }}">
              <svg class="h-7 w-7 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
              </svg>
              <span class="text-sm font-semibold text-slate-700">Étudiant</span>
            </div>
          </label>
          <label class="role-card cursor-pointer">
            <input type="radio" name="role" value="enseignant" class="sr-only"
                   {{ old('role') === 'enseignant' ? 'checked' : '' }}>
            <div class="role-card-inner flex flex-col items-center gap-2 border-2 rounded-xl p-4 transition-all
                        {{ old('role') === 'enseignant' ? 'border-blue-400 bg-blue-50/60' : 'border-slate-100 bg-slate-50 hover:border-blue-200' }}">
              <svg class="h-7 w-7 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
              </svg>
              <span class="text-sm font-semibold text-slate-700">Enseignant</span>
            </div>
          </label>
        </div>
        @error('role')
          <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
        @enderror
      </div>

      {{-- Informations personnelles --}}
      <div class="grid grid-cols-2 gap-4 mb-4">
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1.5">Prénom <span class="text-red-400">*</span></label>
          <input type="text" name="prenom" value="{{ old('prenom') }}" required
                 class="w-full rounded-xl border {{ $errors->has('prenom') ? 'border-red-300 bg-red-50' : 'border-slate-200' }} px-3.5 py-2.5 text-sm text-slate-700 placeholder-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-transparent transition"
                 placeholder="Sophie">
          @error('prenom')
            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
          @enderror
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nom <span class="text-red-400">*</span></label>
          <input type="text" name="nom" value="{{ old('nom') }}" required
                 class="w-full rounded-xl border {{ $errors->has('nom') ? 'border-red-300 bg-red-50' : 'border-slate-200' }} px-3.5 py-2.5 text-sm text-slate-700 placeholder-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-transparent transition"
                 placeholder="Martin">
          @error('nom')
            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
          @enderror
        </div>
      </div>

      <div class="mb-4">
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Adresse e-mail <span class="text-red-400">*</span></label>
        <input type="email" name="email" value="{{ old('email') }}" required
               class="w-full rounded-xl border {{ $errors->has('email') ? 'border-red-300 bg-red-50' : 'border-slate-200' }} px-3.5 py-2.5 text-sm text-slate-700 placeholder-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-transparent transition"
               placeholder="vous@exemple.com">
        @error('email')
          <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
        @enderror
      </div>

      <div class="grid grid-cols-2 gap-4 mb-5">
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1.5">Mot de passe <span class="text-red-400">*</span></label>
          <input type="password" name="password" required
                 class="w-full rounded-xl border {{ $errors->has('password') ? 'border-red-300 bg-red-50' : 'border-slate-200' }} px-3.5 py-2.5 text-sm text-slate-700 placeholder-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-transparent transition"
                 placeholder="8+ caractères">
          @error('password')
            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
          @enderror
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1.5">Confirmer <span class="text-red-400">*</span></label>
          <input type="password" name="password_confirmation" required
                 class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-700 placeholder-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-transparent transition"
                 placeholder="Répétez le mot de passe">
        </div>
      </div>

      {{-- Section étudiant --}}
      <div id="section-etudiant" class="overflow-hidden transition-all duration-300
           {{ old('role', 'etudiant') === 'etudiant' ? 'max-h-96 opacity-100' : 'max-h-0 opacity-0' }}">
        <div class="pt-1 pb-2">
          <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-3">Informations étudiant</p>
          <div class="space-y-4">
            <div>
              <label class="block text-xs font-semibold text-slate-600 mb-1.5">Filière <span class="text-red-400">*</span></label>
              @php $oldFil = old('filiere_id', ''); @endphp
              <div class="csel relative">
                <button type="button" class="csel-btn w-full bg-white border {{ $errors->has('filiere_id') ? 'border-red-300' : 'border-slate-200' }} rounded-xl px-3.5 py-2.5 text-sm text-slate-700 flex items-center justify-between gap-2 text-left outline-none transition">
                  <span class="csel-lbl truncate">{{ $oldFil ? ($filieres->firstWhere('id', $oldFil)?->nom ?? 'Sélectionner une filière') : 'Sélectionner une filière' }}</span>
                  <svg class="csel-arr flex-shrink-0 h-4 w-4 text-slate-400 mr-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div class="csel-panel bg-white border border-slate-200 rounded-xl shadow-lg overflow-hidden max-h-44 overflow-y-auto">
                  <div class="csel-opt py-2 px-3.5 text-sm text-slate-400 cursor-pointer hover:bg-blue-50 hover:text-blue-500 transition-colors" data-value="">Sélectionner une filière</div>
                  @foreach($filieres as $filiere)
                    <div class="csel-opt py-2 px-3.5 text-sm text-slate-600 cursor-pointer hover:bg-blue-50 hover:text-blue-500 transition-colors {{ $oldFil == $filiere->id ? 'text-blue-500 font-semibold' : '' }}" data-value="{{ $filiere->id }}">{{ $filiere->nom }}</div>
                  @endforeach
                </div>
                <input type="hidden" name="filiere_id" value="{{ $oldFil }}" />
              </div>
              @error('filiere_id')
                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
              @enderror
            </div>
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Matricule <span class="text-red-400">*</span></label>
                <input type="text" name="matricule" value="{{ old('matricule') }}"
                       class="w-full rounded-xl border {{ $errors->has('matricule') ? 'border-red-300 bg-red-50' : 'border-slate-200' }} px-3.5 py-2.5 text-sm text-slate-700 placeholder-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-transparent transition"
                       placeholder="ETU-2024-XXX">
                @error('matricule')
                  <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Année de promotion <span class="text-red-400">*</span></label>
                <input type="number" name="annee_promotion" value="{{ old('annee_promotion', date('Y')) }}"
                       min="2000" max="{{ date('Y') }}"
                       class="w-full rounded-xl border {{ $errors->has('annee_promotion') ? 'border-red-300 bg-red-50' : 'border-slate-200' }} px-3.5 py-2.5 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-transparent transition">
                @error('annee_promotion')
                  <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- Section enseignant --}}
      <div id="section-enseignant" class="overflow-hidden transition-all duration-300
           {{ old('role') === 'enseignant' ? 'max-h-56 opacity-100' : 'max-h-0 opacity-0' }}">
        <div class="pt-1 pb-2">
          <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-3">Informations enseignant</p>
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-semibold text-slate-600 mb-1.5">Grade</label>
              <input type="text" name="grade" value="{{ old('grade') }}"
                     class="w-full rounded-xl border {{ $errors->has('grade') ? 'border-red-300 bg-red-50' : 'border-slate-200' }} px-3.5 py-2.5 text-sm text-slate-700 placeholder-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-transparent transition"
                     placeholder="Professeur">
              @error('grade')
                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
              @enderror
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-600 mb-1.5">Spécialité</label>
              <input type="text" name="specialite" value="{{ old('specialite') }}"
                     class="w-full rounded-xl border {{ $errors->has('specialite') ? 'border-red-300 bg-red-50' : 'border-slate-200' }} px-3.5 py-2.5 text-sm text-slate-700 placeholder-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-transparent transition"
                     placeholder="Informatique">
              @error('specialite')
                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
              @enderror
            </div>
          </div>
        </div>
      </div>

      <button type="submit"
              class="mt-6 w-full bg-blue-400 hover:bg-blue-500 text-white font-semibold text-sm py-3 rounded-xl transition shadow-sm shadow-blue-100 focus:outline-none focus:ring-2 focus:ring-blue-300">
        Créer mon compte
      </button>
    </form>

    <p class="text-center text-xs text-slate-400 mt-5">
      Déjà un compte ?
      <a href="{{ route('login') }}" class="text-blue-400 font-semibold hover:underline">Se connecter</a>
    </p>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const radios   = document.querySelectorAll('input[name="role"]');
  const secEtu   = document.getElementById('section-etudiant');
  const secEns   = document.getElementById('section-enseignant');
  const cards    = document.querySelectorAll('.role-card-inner');

  function updateUI(role) {
    radios.forEach(function (r) {
      var inner = r.closest('label').querySelector('.role-card-inner');
      if (r.value === role) {
        inner.classList.add('border-blue-400', 'bg-blue-50/60');
        inner.classList.remove('border-slate-100', 'bg-slate-50');
      } else {
        inner.classList.remove('border-blue-400', 'bg-blue-50/60');
        inner.classList.add('border-slate-100', 'bg-slate-50');
      }
    });

    if (role === 'etudiant') {
      secEtu.classList.remove('max-h-0', 'opacity-0');
      secEtu.classList.add('max-h-96', 'opacity-100');
      secEns.classList.add('max-h-0', 'opacity-0');
      secEns.classList.remove('max-h-56', 'opacity-100');
    } else {
      secEns.classList.remove('max-h-0', 'opacity-0');
      secEns.classList.add('max-h-56', 'opacity-100');
      secEtu.classList.add('max-h-0', 'opacity-0');
      secEtu.classList.remove('max-h-96', 'opacity-100');
    }
  }

  radios.forEach(function (radio) {
    radio.addEventListener('change', function () {
      updateUI(this.value);
    });
  });
});
</script>
@endsection
