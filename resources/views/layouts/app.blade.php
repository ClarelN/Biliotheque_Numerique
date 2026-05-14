<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'BibNum') — Archives académiques</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { sans: ['DM Sans', 'sans-serif'] },
          borderRadius: {
            'sm':      '2px',
            'DEFAULT': '4px',
            'md':      '5px',
            'lg':      '6px',
            'xl':      '8px',
            '2xl':     '10px',
            '3xl':     '12px',
            'full':    '9999px',
          },
        }
      }
    }
  </script>
  <style>
    * { font-family: 'DM Sans', sans-serif; }
    body { background-color: #F7F9FC; }
    ::-webkit-scrollbar { width: 5px; height: 5px; }
    ::-webkit-scrollbar-track { background: #F7F9FC; }
    ::-webkit-scrollbar-thumb { background: #BFDBFE; border-radius: 9999px; }

    /* ── Custom select dropdown ─────────────────────────── */
    .csel-panel {
      opacity: 0; transform: translateY(-6px);
      pointer-events: none;
      transition: opacity 0.18s ease, transform 0.18s ease;
      position: absolute; left: 0; right: 0; top: 100%;
      margin-top: 4px; z-index: 60;
    }
    .csel-panel.csel-open {
      opacity: 1; transform: translateY(0); pointer-events: auto;
    }
    .csel-arr { transition: transform 0.2s ease; }
    .csel-arr.csel-open { transform: rotate(180deg); }

    #sidebar {
      width: 240px;
      transition: width 0.25s cubic-bezier(0.4,0,0.2,1),
                  transform 0.25s cubic-bezier(0.4,0,0.2,1);
    }
    #sidebar.collapsed { width: 68px; }
    #sidebar .nav-label {
      opacity: 1;
      transition: opacity 0.15s ease;
      white-space: nowrap;
      overflow: hidden;
    }
    #sidebar.collapsed .nav-label { opacity: 0; width: 0; }
    #sidebar .section-label {
      opacity: 1;
      transition: opacity 0.15s ease;
      overflow: hidden;
      max-height: 30px;
    }
    #sidebar.collapsed .section-label { opacity: 0; max-height: 0; }
    #sidebar .user-meta {
      opacity: 1; transition: opacity 0.15s ease;
    }
    #sidebar.collapsed .user-meta { opacity: 0; width: 0; overflow: hidden; }

    #main-content {
      margin-left: 240px;
      transition: margin-left 0.25s cubic-bezier(0.4,0,0.2,1);
    }
    #main-content.collapsed { margin-left: 68px; }

    @media (max-width: 1023px) {
      #sidebar { transform: translateX(-100%); width: 240px !important; }
      #sidebar.mobile-open { transform: translateX(0); }
      #main-content { margin-left: 0 !important; }
    }
  </style>
  @stack('styles')
</head>
<body class="h-full">

{{-- ─── SIDEBAR ──────────────────────────────────────────────────────────── --}}
<aside id="sidebar" class="fixed inset-y-0 left-0 z-50 flex flex-col bg-white border-r border-blue-50">

  {{-- Logo --}}
  <div class="h-16 flex items-center justify-between px-4 border-b border-blue-50 flex-shrink-0">
    <div class="flex items-center gap-3 min-w-0">
      <div class="flex-shrink-0 h-8 w-8 bg-blue-400 rounded-xl flex items-center justify-center">
        <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
        </svg>
      </div>
      <div class="nav-label">
        <p class="text-sm font-bold text-slate-800 leading-tight">BibNum</p>
        <p class="text-[10px] text-slate-400 leading-tight">Archives académiques</p>
      </div>
    </div>
    <button onclick="toggleCollapse()" class="hidden lg:flex flex-shrink-0 h-7 w-7 items-center justify-center rounded-lg hover:bg-blue-50 transition text-slate-400">
      <svg id="chevron-icon" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
      </svg>
    </button>
  </div>

  {{-- Navigation --}}
  <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1">
    @auth
      @if(auth()->user()->isAdministrateur())
        {{-- Admin nav --}}
        <p class="section-label text-[10px] font-semibold uppercase tracking-widest text-slate-300 px-3 pb-1 pt-2">Vue d'ensemble</p>
        @php $routeGroups = [
          ['route'=>'admin.dashboard','label'=>'Tableau de bord','icon'=>'<path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>'],
          ['route'=>'admin.statistiques','label'=>'Statistiques','icon'=>'<path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>'],
        ]; @endphp
        @foreach($routeGroups as $item)
          <a href="{{ route($item['route']) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs($item['route']) ? 'bg-blue-50 text-blue-500' : 'text-slate-500 hover:bg-blue-50 hover:text-blue-500' }}">
            <div class="flex-shrink-0 h-8 w-8 rounded-lg flex items-center justify-center {{ request()->routeIs($item['route']) ? 'bg-blue-100' : 'bg-transparent' }}">
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">{!! $item['icon'] !!}</svg>
            </div>
            <span class="nav-label text-sm font-medium">{{ $item['label'] }}</span>
          </a>
        @endforeach

        <p class="section-label text-[10px] font-semibold uppercase tracking-widest text-slate-300 px-3 pb-1 pt-3">Gestion</p>
        @php
          $enAttenteCount = \App\Models\Memoire::enAttente()->count();
          $adminItems = [
            ['route'=>'admin.validations.index','label'=>'Validations','badge'=>$enAttenteCount,'icon'=>'<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>'],
            ['route'=>'admin.validations.historique','label'=>'Historique','badge'=>0,'icon'=>'<path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>'],
            ['route'=>'admin.utilisateurs','label'=>'Utilisateurs','badge'=>0,'icon'=>'<path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>'],
            ['route'=>'admin.filieres','label'=>'Filières','badge'=>0,'icon'=>'<path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>'],
          ];
        @endphp
        @foreach($adminItems as $item)
          <a href="{{ route($item['route']) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs($item['route']) ? 'bg-blue-50 text-blue-500' : 'text-slate-500 hover:bg-blue-50 hover:text-blue-500' }}">
            <div class="flex-shrink-0 h-8 w-8 rounded-lg flex items-center justify-center {{ request()->routeIs($item['route']) ? 'bg-blue-100' : 'bg-transparent' }}">
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">{!! $item['icon'] !!}</svg>
            </div>
            <span class="nav-label text-sm font-medium flex-1">{{ $item['label'] }}</span>
            @if($item['badge'] > 0)
              <span class="nav-label flex-shrink-0 text-xs font-bold bg-amber-100 text-amber-600 rounded-lg px-2 py-0.5">{{ $item['badge'] }}</span>
            @endif
          </a>
        @endforeach

      @elseif(auth()->user()->isEnseignant())
        {{-- Enseignant nav --}}
        <p class="section-label text-[10px] font-semibold uppercase tracking-widest text-slate-300 px-3 pb-1 pt-2">Général</p>
        <a href="{{ route('search.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('search.*') ? 'bg-blue-50 text-blue-500' : 'text-slate-500 hover:bg-blue-50 hover:text-blue-500' }}">
          <div class="flex-shrink-0 h-8 w-8 rounded-lg flex items-center justify-center {{ request()->routeIs('search.*') ? 'bg-blue-100' : 'bg-transparent' }}">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
          </div>
          <span class="nav-label text-sm font-medium">Rechercher</span>
        </a>
        <p class="section-label text-[10px] font-semibold uppercase tracking-widest text-slate-300 px-3 pb-1 pt-3">Mon espace</p>
        @php $ensItems = [
          ['route'=>'enseignant.dashboard','label'=>'Tableau de bord','icon'=>'<path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>'],
          ['route'=>'enseignant.encadres','label'=>'Encadrements','icon'=>'<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>'],
          ['route'=>'enseignant.jury','label'=>'Mes jurys','icon'=>'<path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>'],
        ]; @endphp
        @foreach($ensItems as $item)
          <a href="{{ route($item['route']) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs($item['route']) ? 'bg-blue-50 text-blue-500' : 'text-slate-500 hover:bg-blue-50 hover:text-blue-500' }}">
            <div class="flex-shrink-0 h-8 w-8 rounded-lg flex items-center justify-center {{ request()->routeIs($item['route']) ? 'bg-blue-100' : 'bg-transparent' }}">
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">{!! $item['icon'] !!}</svg>
            </div>
            <span class="nav-label text-sm font-medium">{{ $item['label'] }}</span>
          </a>
        @endforeach
        @php $unreadCount = auth()->user()->unreadNotifications()->count(); @endphp
        <a href="{{ route('enseignant.notifications') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('enseignant.notifications') ? 'bg-blue-50 text-blue-500' : 'text-slate-500 hover:bg-blue-50 hover:text-blue-500' }}">
          <div class="flex-shrink-0 h-8 w-8 rounded-lg flex items-center justify-center {{ request()->routeIs('enseignant.notifications') ? 'bg-blue-100' : 'bg-transparent' }}">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
          </div>
          <span class="nav-label text-sm font-medium flex-1">Notifications</span>
          @if($unreadCount > 0)
            <span class="nav-label text-xs font-bold bg-blue-100 text-blue-500 rounded-lg px-2 py-0.5">{{ $unreadCount }}</span>
          @endif
        </a>

      @elseif(auth()->user()->isEtudiant())
        {{-- Etudiant nav --}}
        <p class="section-label text-[10px] font-semibold uppercase tracking-widest text-slate-300 px-3 pb-1 pt-2">Général</p>
        <a href="{{ route('search.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('search.*') ? 'bg-blue-50 text-blue-500' : 'text-slate-500 hover:bg-blue-50 hover:text-blue-500' }}">
          <div class="flex-shrink-0 h-8 w-8 rounded-lg flex items-center justify-center {{ request()->routeIs('search.*') ? 'bg-blue-100' : 'bg-transparent' }}">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
          </div>
          <span class="nav-label text-sm font-medium">Rechercher</span>
        </a>
        <p class="section-label text-[10px] font-semibold uppercase tracking-widest text-slate-300 px-3 pb-1 pt-3">Mon espace</p>
        @php $etdItems = [
          ['route'=>'etudiant.dashboard','label'=>'Tableau de bord','icon'=>'<path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>'],
          ['route'=>'etudiant.memoires.index','label'=>'Mes mémoires','icon'=>'<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>'],
          ['route'=>'etudiant.memoires.create','label'=>'Nouveau dépôt','icon'=>'<path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>'],
        ]; @endphp
        @foreach($etdItems as $item)
          <a href="{{ route($item['route']) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs($item['route']) ? 'bg-blue-50 text-blue-500' : 'text-slate-500 hover:bg-blue-50 hover:text-blue-500' }}">
            <div class="flex-shrink-0 h-8 w-8 rounded-lg flex items-center justify-center {{ request()->routeIs($item['route']) ? 'bg-blue-100' : 'bg-transparent' }}">
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">{!! $item['icon'] !!}</svg>
            </div>
            <span class="nav-label text-sm font-medium">{{ $item['label'] }}</span>
          </a>
        @endforeach
        @php $unreadCount = auth()->user()->unreadNotifications()->count(); @endphp
        <a href="{{ route('etudiant.notifications') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('etudiant.notifications') ? 'bg-blue-50 text-blue-500' : 'text-slate-500 hover:bg-blue-50 hover:text-blue-500' }}">
          <div class="flex-shrink-0 h-8 w-8 rounded-lg flex items-center justify-center {{ request()->routeIs('etudiant.notifications') ? 'bg-blue-100' : 'bg-transparent' }}">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
          </div>
          <span class="nav-label text-sm font-medium flex-1">Notifications</span>
          @if($unreadCount > 0)
            <span class="nav-label text-xs font-bold bg-blue-100 text-blue-500 rounded-lg px-2 py-0.5">{{ $unreadCount }}</span>
          @endif
        </a>
      @endif

      {{-- Compte --}}
      @auth
        <p class="section-label text-[10px] font-semibold uppercase tracking-widest text-slate-300 px-3 pb-1 pt-3">Compte</p>
        @if(auth()->user()->isEtudiant())
          <a href="{{ route('etudiant.profil') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('etudiant.profil') ? 'bg-blue-50 text-blue-500' : 'text-slate-500 hover:bg-blue-50 hover:text-blue-500' }}">
            <div class="flex-shrink-0 h-8 w-8 rounded-lg flex items-center justify-center">
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </div>
            <span class="nav-label text-sm font-medium">Mon profil</span>
          </a>
        @elseif(auth()->user()->isEnseignant())
          <a href="{{ route('enseignant.profil') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('enseignant.profil') ? 'bg-blue-50 text-blue-500' : 'text-slate-500 hover:bg-blue-50 hover:text-blue-500' }}">
            <div class="flex-shrink-0 h-8 w-8 rounded-lg flex items-center justify-center">
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </div>
            <span class="nav-label text-sm font-medium">Mon profil</span>
          </a>
        @endif
      @endauth

    @else
      {{-- Visiteur --}}
      <p class="section-label text-[10px] font-semibold uppercase tracking-widest text-slate-300 px-3 pb-1 pt-2">Général</p>
      <a href="{{ route('search.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('search.*') ? 'bg-blue-50 text-blue-500' : 'text-slate-500 hover:bg-blue-50 hover:text-blue-500' }}">
        <div class="flex-shrink-0 h-8 w-8 rounded-lg flex items-center justify-center {{ request()->routeIs('search.*') ? 'bg-blue-100' : 'bg-transparent' }}">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
        <span class="nav-label text-sm font-medium">Rechercher</span>
      </a>
      <p class="section-label text-[10px] font-semibold uppercase tracking-widest text-slate-300 px-3 pb-1 pt-3">Auth</p>
      <a href="{{ route('login') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition text-slate-500 hover:bg-blue-50 hover:text-blue-500">
        <div class="flex-shrink-0 h-8 w-8 rounded-lg flex items-center justify-center">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
        </div>
        <span class="nav-label text-sm font-medium">Se connecter</span>
      </a>
      <a href="{{ route('register') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition text-slate-500 hover:bg-blue-50 hover:text-blue-500">
        <div class="flex-shrink-0 h-8 w-8 rounded-lg flex items-center justify-center">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
        </div>
        <span class="nav-label text-sm font-medium">Créer un compte</span>
      </a>
    @endauth
  </nav>

  {{-- User card --}}
  @auth
  <div class="border-t border-blue-50 p-3 flex-shrink-0">
    <div class="flex items-center gap-3">
      <div class="flex-shrink-0 h-9 w-9 rounded-xl bg-gradient-to-br from-blue-300 to-blue-500 flex items-center justify-center">
        <span class="text-white text-xs font-bold">{{ strtoupper(substr(auth()->user()->prenom, 0, 1)) . strtoupper(substr(auth()->user()->nom, 0, 1)) }}</span>
      </div>
      <div class="user-meta flex-1 min-w-0">
        <p class="text-xs font-semibold text-slate-700 truncate">{{ auth()->user()->prenom }} {{ auth()->user()->nom }}</p>
        <p class="text-[10px] text-slate-400 truncate capitalize">{{ auth()->user()->role }}</p>
      </div>
      <form method="POST" action="{{ route('logout') }}" class="flex-shrink-0">
        @csrf
        <button type="submit" class="h-8 w-8 flex items-center justify-center rounded-lg hover:bg-red-50 text-slate-400 hover:text-red-400 transition">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
        </button>
      </form>
    </div>
  </div>
  @endauth
</aside>

{{-- ─── OVERLAY MOBILE ───────────────────────────────────────────────────────── --}}
<div id="sidebar-overlay" onclick="closeMobileSidebar()" class="fixed inset-0 z-40 bg-slate-900/40 backdrop-blur-sm opacity-0 pointer-events-none transition-opacity duration-200"></div>

{{-- ─── MAIN CONTENT ─────────────────────────────────────────────────────────── --}}
<div id="main-content" class="flex flex-col min-h-screen">

  {{-- Topbar --}}
  <header class="h-16 bg-white border-b border-blue-50 sticky top-0 z-30 flex items-center justify-between px-5 gap-4">
    <div class="flex items-center gap-3">
      <button onclick="openMobileSidebar()" class="lg:hidden h-9 w-9 flex items-center justify-center rounded-xl hover:bg-blue-50 text-slate-500 transition">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
      </button>
      <div class="hidden md:flex items-center text-sm text-slate-400 gap-1">
        <span>Pages</span>
        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        <span class="text-slate-600 font-medium">@yield('page-title', 'Accueil')</span>
      </div>
    </div>

    <div class="flex items-center gap-3">
      <form action="{{ route('search.index') }}" method="GET" class="hidden md:flex items-center">
        <div class="relative">
          <input type="text" name="query" placeholder="Rechercher un mémoire..." value="{{ request('query') }}"
            class="w-56 bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-2 text-sm text-slate-700 placeholder-blue-200 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition" />
          <svg class="absolute right-3 top-2.5 h-4 w-4 text-blue-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
      </form>

      @auth
      <div class="relative" id="notif-wrapper">
        <button onclick="toggleNotifDropdown(event)" class="relative h-9 w-9 flex items-center justify-center rounded-xl hover:bg-blue-50 text-slate-500 transition">
          <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
          @if(auth()->user()->unreadNotifications()->count() > 0)
            <span class="absolute top-1.5 right-1.5 h-2 w-2 bg-blue-400 rounded-full"></span>
          @endif
        </button>
        <div id="notif-dropdown" class="hidden absolute right-0 top-12 w-80 bg-white border border-blue-50 rounded-2xl shadow-lg z-50">
          <x-notification-dropdown />
        </div>
      </div>

      <div class="hidden md:flex items-center gap-3 pl-3 border-l border-slate-100">
        <div class="h-8 w-8 rounded-xl bg-gradient-to-br from-blue-300 to-blue-500 flex items-center justify-center">
          <span class="text-white text-xs font-bold">{{ strtoupper(substr(auth()->user()->prenom, 0, 1)) . strtoupper(substr(auth()->user()->nom, 0, 1)) }}</span>
        </div>
        <div class="hidden md:block">
          <p class="text-xs font-semibold text-slate-700 leading-tight">{{ auth()->user()->prenom }} {{ auth()->user()->nom }}</p>
          <p class="text-[10px] text-slate-400 capitalize leading-tight">{{ auth()->user()->role }}</p>
        </div>
      </div>
      @else
      <a href="{{ route('login') }}" class="bg-blue-400 hover:bg-blue-500 text-white font-semibold text-sm px-5 py-2 rounded-xl transition shadow-sm shadow-blue-100">
        Se connecter
      </a>
      @endauth
    </div>
  </header>

  {{-- Flash messages --}}
  <div class="px-4 pt-3 space-y-2">
    @if(session('success'))
      <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-100 rounded-2xl px-5 py-3 text-sm text-emerald-700">
        <svg class="h-4 w-4 text-emerald-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        {{ session('success') }}
      </div>
    @endif
    @if(session('error'))
      <div class="flex items-center gap-3 bg-red-50 border border-red-100 rounded-2xl px-5 py-3 text-sm text-red-600">
        <svg class="h-4 w-4 text-red-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        {{ session('error') }}
      </div>
    @endif
    @if(session('info'))
      <div class="flex items-center gap-3 bg-blue-50 border border-blue-100 rounded-2xl px-5 py-3 text-sm text-blue-600">
        <svg class="h-4 w-4 text-blue-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        {{ session('info') }}
      </div>
    @endif
  </div>

  {{-- Content --}}
  <main class="flex-1 px-4 py-4">
    @yield('content')
  </main>

  <footer class="text-xs text-slate-300 text-center py-4 border-t border-blue-50">
    BibNum &mdash; Bibliothèque Numérique Institutionnelle &copy; {{ date('Y') }}
  </footer>
</div>

<script>
  function toggleCollapse() {
    const sidebar = document.getElementById('sidebar');
    const main    = document.getElementById('main-content');
    const icon    = document.getElementById('chevron-icon');
    sidebar.classList.toggle('collapsed');
    main.classList.toggle('collapsed');
    const collapsed = sidebar.classList.contains('collapsed');
    localStorage.setItem('sidebarCollapsed', collapsed);
    if (icon) {
      icon.style.transform = collapsed ? 'rotate(180deg)' : '';
    }
  }

  function openMobileSidebar() {
    document.getElementById('sidebar').classList.add('mobile-open');
    const overlay = document.getElementById('sidebar-overlay');
    overlay.classList.remove('opacity-0','pointer-events-none');
    overlay.classList.add('opacity-100');
  }

  function closeMobileSidebar() {
    document.getElementById('sidebar').classList.remove('mobile-open');
    const overlay = document.getElementById('sidebar-overlay');
    overlay.classList.add('opacity-0','pointer-events-none');
    overlay.classList.remove('opacity-100');
  }

  function toggleNotifDropdown(e) {
    e.stopPropagation();
    document.getElementById('notif-dropdown').classList.toggle('hidden');
  }

  document.addEventListener('click', function(e) {
    const wrapper = document.getElementById('notif-wrapper');
    if (wrapper && !wrapper.contains(e.target)) {
      document.getElementById('notif-dropdown')?.classList.add('hidden');
    }
  });

  // Restore sidebar state
  (function() {
    const collapsed = localStorage.getItem('sidebarCollapsed') === 'true';
    if (collapsed) {
      document.getElementById('sidebar')?.classList.add('collapsed');
      document.getElementById('main-content')?.classList.add('collapsed');
      const icon = document.getElementById('chevron-icon');
      if (icon) icon.style.transform = 'rotate(180deg)';
    }
  })();

  function openModal(id) {
    const el = document.getElementById('modal-' + id);
    if (el) {
      el.classList.remove('hidden');
      document.body.style.overflow = 'hidden';
    }
  }

  function closeModal(id) {
    const el = document.getElementById('modal-' + id);
    if (el) {
      el.classList.add('hidden');
      document.body.style.overflow = '';
    }
  }

  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
      document.querySelectorAll('[id^="modal-"]').forEach(el => {
        el.classList.add('hidden');
        document.body.style.overflow = '';
      });
    }
  });
</script>
<script>
  // ── Custom animated select dropdowns (.csel) ──────────────────────────────
  (function initCsel() {
    function setup() {
      document.querySelectorAll('.csel:not([data-csel-init])').forEach(function(sel) {
        sel.setAttribute('data-csel-init', '1');
        var btn   = sel.querySelector('.csel-btn');
        var panel = sel.querySelector('.csel-panel');
        var arr   = sel.querySelector('.csel-arr');
        var input = sel.querySelector('input[type="hidden"]');
        var lbl   = sel.querySelector('.csel-lbl');

        btn.addEventListener('click', function(e) {
          e.stopPropagation();
          var isOpen = panel.classList.contains('csel-open');
          // close all
          document.querySelectorAll('.csel-panel.csel-open').forEach(function(p) {
            p.classList.remove('csel-open');
            p.closest('.csel').querySelector('.csel-arr').classList.remove('csel-open');
          });
          if (!isOpen) {
            panel.classList.add('csel-open');
            arr.classList.add('csel-open');
          }
        });

        sel.querySelectorAll('.csel-opt').forEach(function(opt) {
          opt.addEventListener('click', function() {
            input.value  = opt.dataset.value;
            lbl.textContent = opt.textContent.trim();
            panel.classList.remove('csel-open');
            arr.classList.remove('csel-open');
            sel.querySelectorAll('.csel-opt').forEach(function(o) {
              o.classList.toggle('text-blue-500', o === opt);
              o.classList.toggle('font-semibold',  o === opt);
            });
            input.dispatchEvent(new Event('change', { bubbles: true }));
          });
        });
      });

      document.addEventListener('click', function(e) {
        if (!e.target.closest('.csel')) {
          document.querySelectorAll('.csel-panel.csel-open').forEach(function(p) {
            p.classList.remove('csel-open');
            p.closest('.csel').querySelector('.csel-arr').classList.remove('csel-open');
          });
        }
      }, { capture: true, once: false });
    }

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', setup);
    } else {
      setup();
    }
  })();
</script>
@stack('scripts')
</body>
</html>
