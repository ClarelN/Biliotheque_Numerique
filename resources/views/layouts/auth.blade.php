<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Connexion') · BibNum</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-papier">
@php
  $publies = \App\Models\Memoire::publie()->count();
  $filieres = \App\Models\Filiere::count();
@endphp
<div class="grid min-h-screen lg:grid-cols-[minmax(0,5fr)_minmax(0,6fr)]">

  {{-- Page de garde : la composition d'une couverture de mémoire relié. --}}
  <aside class="reliure relative hidden overflow-hidden lg:block" aria-label="Présentation">
    <div class="absolute inset-6 border border-dorure/70"></div>
    <div class="absolute inset-[30px] border border-dorure/30"></div>
    <div class="relative flex h-full flex-col items-center justify-between px-16 py-20 text-center">
      <p class="text-sm tracking-wide text-dorure-clair">Bibliothèque numérique de l'établissement</p>

      <div class="max-w-md">
        <h1 class="text-4xl leading-tight font-medium text-white xl:text-5xl">Le fonds des mémoires</h1>
        <svg class="mx-auto my-8 h-3 w-40 text-dorure" viewBox="0 0 160 12" fill="none" aria-hidden="true">
          <path d="M0 6h66M94 6h66" stroke="currentColor" stroke-width="1"/>
          <path d="M80 1l5 5-5 5-5-5z" stroke="currentColor" stroke-width="1"/>
        </svg>
        <p class="font-serif text-lg leading-relaxed text-[#ead9d2] italic">
          Consultez les travaux soutenus, déposez le vôtre et suivez sa validation jusqu'à la publication.
        </p>
      </div>

      <p class="font-serif text-sm text-dorure-clair">
        {{ $publies }} {{ Str::plural('mémoire', $publies) }} en libre consultation, {{ $filieres }} {{ Str::plural('filière', $filieres) }}
      </p>
    </div>
  </aside>

  <main class="flex flex-col justify-center px-6 py-12 sm:px-12">
    <div class="mx-auto w-full @yield('largeur', 'max-w-sm')">
      <a href="{{ route('search.index') }}" class="mb-10 inline-flex items-baseline gap-2 lg:hidden">
        <span class="font-serif text-2xl font-semibold text-blue-500">BibNum</span>
        <span class="text-xs text-slate-500">Fonds des mémoires</span>
      </a>
      @yield('content')
    </div>
  </main>
</div>
@stack('scripts')
</body>
</html>
