<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', 'Catalogue') · BibNum</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  @stack('styles')
</head>
<body class="min-h-screen flex flex-col">
@php
  $utilisateur = auth()->user();

  $navigation = match (true) {
    (bool) $utilisateur?->isAdministrateur() => [
      ['admin.dashboard', 'admin.dashboard', 'Tableau de bord'],
      ['admin.validations.index', 'admin.validations.index', 'Validations'],
      ['admin.validations.historique', 'admin.validations.historique', 'Historique'],
      ['admin.utilisateurs', 'admin.utilisateurs*', 'Utilisateurs'],
      ['admin.filieres', 'admin.filieres*', 'Filières'],
      ['admin.statistiques', 'admin.statistiques', 'Statistiques'],
      ['search.index', 'search.*', 'Catalogue'],
    ],
    (bool) $utilisateur?->isEnseignant() => [
      ['enseignant.dashboard', 'enseignant.dashboard', 'Tableau de bord'],
      ['enseignant.encadres', 'enseignant.encadres', 'Encadrements'],
      ['enseignant.jury', 'enseignant.jury', 'Jurys'],
      ['search.index', 'search.*', 'Catalogue'],
    ],
    (bool) $utilisateur?->isEtudiant() => [
      ['etudiant.dashboard', 'etudiant.dashboard', 'Tableau de bord'],
      ['etudiant.memoires.index', 'etudiant.memoires.index', 'Mes mémoires'],
      ['etudiant.memoires.create', 'etudiant.memoires.create', 'Déposer'],
      ['search.index', 'search.*', 'Catalogue'],
    ],
    default => [
      ['search.index', 'search.*', 'Catalogue'],
    ],
  };

  // La navigation d'administration, plus longue, bascule en menu plus tôt.
  [$navBureau, $navMobile] = count($navigation) > 4 ? ['xl:flex', 'xl:hidden'] : ['lg:flex', 'lg:hidden'];
  $enAttente = $utilisateur?->isAdministrateur() ? \App\Models\Memoire::aDecider()->count() : 0;
  $nonLues = $utilisateur ? $utilisateur->unreadNotifications()->count() : 0;
  $routeProfil = match (true) {
    (bool) $utilisateur?->isEtudiant() => route('etudiant.profil'),
    (bool) $utilisateur?->isEnseignant() => route('enseignant.profil'),
    default => null,
  };
  $roles = ['etudiant' => 'Étudiant', 'enseignant' => 'Enseignant', 'administrateur' => 'Administration'];
@endphp

<a href="#contenu" class="sr-only focus:not-sr-only focus:absolute focus:z-50 focus:m-2 focus:bg-white focus:px-3 focus:py-2 focus:text-sm">Aller au contenu</a>

<header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur">
  <div class="mx-auto flex h-16 max-w-7xl items-center gap-5 px-4 sm:px-6">
    <a href="{{ $utilisateur ? route($navigation[0][0]) : route('search.index') }}" class="shrink-0 font-serif text-2xl font-semibold tracking-tight text-blue-500">
      Bib<span class="text-slate-800">Num</span>
    </a>

    @unless(request()->routeIs('search.index'))
      <form action="{{ route('search.index') }}" method="GET" role="search" class="recherche hidden max-w-md md:flex">
        <label for="recherche-rapide" class="sr-only">Rechercher dans le catalogue</label>
        <input id="recherche-rapide" type="search" name="query" placeholder="Rechercher un mémoire" class="py-2! text-sm!" />
        <button type="submit" class="grid h-9 w-10 place-items-center text-slate-500 hover:text-blue-400" aria-label="Lancer la recherche">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M21 21l-5.2-5.2M17 10.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z"/></svg>
        </button>
      </form>
    @endunless

    <div class="ml-auto flex items-center gap-1">
      <nav aria-label="Navigation principale" class="hidden items-center gap-0.5 {{ $navBureau }}">
        @foreach($navigation as [$route, $motif, $libelle])
          <a href="{{ route($route) }}" class="nav-lien" @if(request()->routeIs($motif)) aria-current="page" @endif>
            {{ $libelle }}
            @if($route === 'admin.validations.index' && $enAttente > 0)
              <span class="rounded-full bg-blue-400 px-1.5 text-xs font-semibold text-white" title="{{ $enAttente }} dépôt(s) à décider">{{ $enAttente }}</span>
            @endif
          </a>
        @endforeach
      </nav>

      @auth
        <div class="relative">
          <button type="button" data-menu-bouton aria-expanded="false" aria-controls="menu-notifications"
            class="relative grid h-9 w-9 place-items-center rounded-full text-slate-600 hover:bg-slate-100"
            aria-label="Notifications{{ $nonLues ? ', '.$nonLues.' non lue(s)' : '' }}">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 00-4-5.7V5a2 2 0 10-4 0v.3C7.7 6.2 6 8.4 6 11v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
            @if($nonLues > 0)
              <span class="absolute right-0.5 top-0.5 min-w-4 rounded-full bg-blue-400 px-1 text-[10px] font-bold leading-4 text-white">{{ $nonLues }}</span>
            @endif
          </button>
          <div id="menu-notifications" data-menu-panneau hidden
            class="absolute right-0 top-11 w-80 rounded-lg border border-slate-200 bg-white text-slate-700 shadow-lg">
            <x-notification-dropdown />
          </div>
        </div>

        <div class="relative">
          <button type="button" data-menu-bouton aria-expanded="false" aria-controls="menu-compte"
            class="grid h-9 w-9 place-items-center rounded-full bg-blue-500 text-sm font-semibold text-white hover:bg-blue-600" aria-label="Mon compte">
            {{ mb_strtoupper(mb_substr($utilisateur->prenom, 0, 1).mb_substr($utilisateur->nom, 0, 1)) }}
          </button>
          <div id="menu-compte" data-menu-panneau hidden
            class="absolute right-0 top-11 w-64 rounded-lg border border-slate-200 bg-white py-1 text-sm text-slate-700 shadow-lg">
            <div class="border-b border-slate-100 px-4 py-2.5">
              <p class="font-medium text-slate-900">{{ $utilisateur->prenom }} {{ $utilisateur->nom }}</p>
              <p class="text-xs text-slate-500">{{ $roles[$utilisateur->role] ?? $utilisateur->role }}, {{ $utilisateur->email }}</p>
            </div>
            @if($routeProfil)
              <a href="{{ $routeProfil }}" class="block px-4 py-2 hover:bg-slate-50">Mon profil</a>
            @endif
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="block w-full px-4 py-2 text-left hover:bg-slate-50">Se déconnecter</button>
            </form>
          </div>
        </div>
      @else
        <a href="{{ route('login') }}" class="ml-2 rounded-full bg-blue-400 px-4 py-2 text-sm font-medium text-white hover:bg-blue-500">Se connecter</a>
      @endauth

      <details class="relative {{ $navMobile }}">
        <summary class="grid h-9 w-9 cursor-pointer list-none place-items-center rounded-full text-slate-700 hover:bg-slate-100 [&::-webkit-details-marker]:hidden" aria-label="Menu">
          <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
        </summary>
        <nav aria-label="Navigation mobile" class="absolute right-0 top-11 w-64 rounded-lg border border-slate-200 bg-white py-2 text-sm text-slate-700 shadow-lg">
          @foreach($navigation as [$route, $motif, $libelle])
            <a href="{{ route($route) }}" class="flex justify-between px-4 py-2 hover:bg-slate-50 aria-[current=page]:font-semibold aria-[current=page]:text-blue-500" @if(request()->routeIs($motif)) aria-current="page" @endif>
              {{ $libelle }}
              @if($route === 'admin.validations.index' && $enAttente > 0)<span class="text-slate-500">{{ $enAttente }}</span>@endif
            </a>
          @endforeach
          <form action="{{ route('search.index') }}" method="GET" role="search" class="mt-2 border-t border-slate-100 px-4 pt-3">
            <label for="recherche-mobile" class="sr-only">Rechercher dans le catalogue</label>
            <input id="recherche-mobile" type="search" name="query" placeholder="Rechercher un mémoire" class="champ" />
          </form>
        </nav>
      </details>
    </div>
  </div>
</header>

<main id="contenu" class="mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6 sm:py-8">
  @foreach([
    'success' => ['status', 'bg-emerald-50 text-emerald-900'],
    'error' => ['alert', 'bg-red-50 text-red-900'],
    'info' => ['status', 'bg-slate-100 text-slate-800'],
  ] as $cle => [$role, $classes])
    @if(session($cle))
      <p role="{{ $role }}" class="mb-5 rounded-lg px-4 py-3 text-sm {{ $classes }}">{{ session($cle) }}</p>
    @endif
  @endforeach

  @hasSection('entete')
    <h1 class="mb-6 text-3xl font-medium text-slate-900">@yield('entete')</h1>
  @endif

  @yield('content')
</main>

<footer class="border-t border-slate-200 bg-papier py-6 text-sm text-slate-500">
  <div class="mx-auto flex max-w-7xl flex-wrap justify-between gap-3 px-4 sm:px-6">
    <p>BibNum, archive ouverte des mémoires</p>
    <p>{{ config('app.etablissement') }}</p>
  </div>
</footer>

@stack('scripts')
</body>
</html>
