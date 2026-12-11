<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Connexion') · BibNum</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
@php
  $publies = \App\Models\Memoire::publie()->count();
@endphp
<header class="mx-auto flex max-w-5xl items-center justify-between px-6 py-5">
  <a href="{{ route('search.index') }}" class="font-serif text-2xl font-semibold tracking-tight text-blue-500">Bib<span class="text-slate-800">Num</span></a>
  <a href="{{ route('search.index') }}" class="text-sm text-blue-400 hover:underline">Parcourir le catalogue</a>
</header>

<main class="flex justify-center px-6 pb-16 pt-6 sm:pt-12">
  <div class="w-full @yield('largeur', 'max-w-sm')">
    @yield('content')
  </div>
</main>

<footer class="pb-8 text-center text-sm text-slate-500">
  {{ $publies }} {{ $publies > 1 ? 'mémoires publiés' : 'mémoire publié' }} par {{ config('app.etablissement') }}
</footer>
@stack('scripts')
</body>
</html>
