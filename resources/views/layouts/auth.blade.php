<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Connexion') — BibNum</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { theme: { extend: { fontFamily: { sans: ['DM Sans','sans-serif'] } } } }
  </script>
  <style>* { font-family: 'DM Sans', sans-serif; } body { background-color: #F7F9FC; }</style>
</head>
<body class="h-full">
<div class="min-h-screen flex flex-col lg:flex-row">

  {{-- Panneau gauche --}}
  <div class="hidden lg:flex lg:w-1/2 flex-col justify-center bg-white border-r border-blue-50 px-16 py-12">
    <div class="max-w-md mx-auto w-full">

      {{-- Logo --}}
      <div class="flex items-center gap-3 mb-10">
        <div class="h-10 w-10 bg-blue-400 rounded-xl flex items-center justify-center">
          <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
          </svg>
        </div>
        <div>
          <p class="text-lg font-bold text-slate-800 leading-tight">BibNum</p>
          <p class="text-xs text-slate-400 leading-tight">Archives académiques</p>
        </div>
      </div>

      <h1 class="text-2xl font-bold text-slate-800 mb-2">Bibliothèque Numérique Institutionnelle</h1>
      <p class="text-sm text-slate-400 mb-10 leading-relaxed">
        Accédez à l'ensemble des mémoires et travaux académiques de votre institution.
        Déposez, consultez et gérez vos documents en toute sécurité.
      </p>

      <div class="space-y-3">
        <div class="bg-blue-50/60 rounded-2xl p-4 flex items-start gap-3">
          <div class="h-8 w-8 rounded-xl bg-blue-100 flex items-center justify-center flex-shrink-0">
            <svg class="h-4 w-4 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
            </svg>
          </div>
          <div>
            <p class="text-sm font-semibold text-slate-700">Dépôt sécurisé</p>
            <p class="text-xs text-slate-400 mt-0.5">Téléversez vos mémoires en PDF avec vérification automatique de conformité.</p>
          </div>
        </div>
        <div class="bg-blue-50/60 rounded-2xl p-4 flex items-start gap-3">
          <div class="h-8 w-8 rounded-xl bg-blue-100 flex items-center justify-center flex-shrink-0">
            <svg class="h-4 w-4 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
          </div>
          <div>
            <p class="text-sm font-semibold text-slate-700">Recherche avancée</p>
            <p class="text-xs text-slate-400 mt-0.5">Retrouvez n'importe quel document par titre, auteur, filière ou mots-clés.</p>
          </div>
        </div>
        <div class="bg-blue-50/60 rounded-2xl p-4 flex items-start gap-3">
          <div class="h-8 w-8 rounded-xl bg-blue-100 flex items-center justify-center flex-shrink-0">
            <svg class="h-4 w-4 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
          </div>
          <div>
            <p class="text-sm font-semibold text-slate-700">Accès contrôlé</p>
            <p class="text-xs text-slate-400 mt-0.5">Gérez les droits d'accès par rôle : étudiant, enseignant et administrateur.</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Panneau droit --}}
  <div class="flex-1 flex flex-col justify-center px-6 py-12 lg:px-16">
    <div class="max-w-sm mx-auto w-full">
      {{-- Logo mobile --}}
      <div class="flex lg:hidden items-center gap-3 mb-8 justify-center">
        <div class="h-9 w-9 bg-blue-400 rounded-xl flex items-center justify-center">
          <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
          </svg>
        </div>
        <p class="text-base font-bold text-slate-800">BibNum</p>
      </div>
      @yield('content')
    </div>
  </div>
</div>
</body>
</html>
