@extends('layouts.app')
@section('title', $memoire->titre)
@section('page-title', 'Lecture du mémoire')

@push('styles')
<style>
  #pdf-container { scroll-behavior: smooth; }
  .pdf-page-wrapper { margin-bottom: 12px; border-radius: 4px; overflow: hidden; }
  #pdf-container:fullscreen,
  #pdf-container:-webkit-full-screen,
  #pdf-container:-moz-full-screen {
    background: #374151; padding: 20px; overflow-y: auto;
  }
  .pdf-toolbar button { user-select: none; }
</style>
@endpush

@section('content')
<div class="grid grid-cols-4 gap-4 items-start">

  {{-- ── Colonne gauche : Métadonnées ──────────────────────────────── --}}
  <div class="col-span-1 sticky top-20 space-y-4">
    <div class="bg-white border border-blue-50 rounded-2xl p-5">

      {{-- Badges --}}
      <div class="flex flex-wrap gap-1.5 mb-3">
        <span class="text-xs font-semibold bg-blue-50 text-blue-400 px-2.5 py-1 rounded-xl">{{ $memoire->filiere->nom }}</span>
        @auth
          <x-badge-statut :statut="$memoire->statut" />
        @endauth
      </div>

      {{-- Titre --}}
      <p class="text-sm font-semibold text-slate-800 leading-snug mb-4">{{ $memoire->titre }}</p>

      <div class="border-t border-blue-50 pt-4 space-y-2.5">
        <div>
          <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-0.5">Auteur</p>
          <p class="text-xs text-slate-700">{{ $memoire->etudiant->user->prenom }} {{ $memoire->etudiant->user->nom }}</p>
        </div>
        @if($memoire->encadreur)
        <div>
          <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-0.5">Encadreur</p>
          <p class="text-xs text-slate-700">{{ $memoire->encadreur->user->prenom }} {{ $memoire->encadreur->user->nom }}</p>
        </div>
        @endif
        <div>
          <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-0.5">Année</p>
          <p class="text-xs text-slate-700">{{ $memoire->annee }}</p>
        </div>
        <div>
          <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-0.5">Langue</p>
          <p class="text-xs text-slate-700">{{ $memoire->langue }}</p>
        </div>
      </div>

      {{-- Mots-clés --}}
      @if($memoire->motsCles->isNotEmpty())
        <div class="border-t border-blue-50 pt-4 mt-4">
          <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-2">Mots-clés</p>
          <div class="flex flex-wrap gap-1.5">
            @foreach($memoire->motsCles as $mc)
              <a href="{{ route('search.index', ['mot_cle' => $mc->libelle]) }}"
                 class="text-xs bg-blue-50 text-blue-400 hover:bg-blue-100 px-2.5 py-1 rounded-xl transition font-medium">
                {{ $mc->libelle }}
              </a>
            @endforeach
          </div>
        </div>
      @endif

      {{-- Actions --}}
      <div class="border-t border-blue-50 pt-4 mt-4 space-y-2">
        @auth
          <a href="{{ route('search.telecharger', $memoire) }}"
             class="flex items-center gap-2 border border-blue-100 text-slate-600 hover:bg-blue-50 font-medium text-xs px-4 py-2.5 rounded-xl transition justify-center">
            <svg class="h-3.5 w-3.5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Télécharger PDF
          </a>
        @endauth
        <a href="{{ url()->previous() }}"
           class="flex items-center gap-2 border border-slate-100 text-slate-500 hover:bg-slate-50 font-medium text-xs px-4 py-2.5 rounded-xl transition justify-center">
          <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
          </svg>
          Retour
        </a>
      </div>

    </div>
  </div>

  {{-- ── Colonne droite : Viewer PDF ────────────────────────────────── --}}
  <div class="col-span-3">
    <div class="bg-white border border-blue-50 rounded-2xl overflow-hidden">

      {{-- Toolbar --}}
      <div class="pdf-toolbar h-12 bg-[#F7F9FC] border-b border-blue-50 flex items-center justify-between px-4 gap-3">

        {{-- Nom fichier --}}
        <p class="text-xs text-slate-400 truncate max-w-[160px] hidden sm:block">
          {{ Str::slug($memoire->titre) }}.pdf
        </p>

        {{-- Navigation pages --}}
        <div class="flex items-center gap-2 mx-auto">
          <button id="btn-prev" title="Page précédente"
            class="h-7 w-7 flex items-center justify-center rounded-lg hover:bg-blue-100 text-slate-500 transition disabled:opacity-40">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
          </button>
          <div class="flex items-center gap-1.5 text-xs text-slate-500">
            <input id="page-input" type="number" value="1" min="1"
              class="w-10 text-center bg-white border border-blue-100 rounded-lg py-0.5 text-xs text-slate-700 outline-none focus:border-blue-300 transition" />
            <span>sur <span id="total-pages">—</span></span>
          </div>
          <button id="btn-next" title="Page suivante"
            class="h-7 w-7 flex items-center justify-center rounded-lg hover:bg-blue-100 text-slate-500 transition">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
          </button>
        </div>

        {{-- Zoom + plein écran + télécharger --}}
        <div class="flex items-center gap-1">
          <button id="btn-zoom-out" title="Zoom -"
            class="h-7 w-7 flex items-center justify-center rounded-lg hover:bg-blue-100 text-slate-500 transition text-sm font-bold">
            −
          </button>
          <span id="zoom-display" class="text-xs text-slate-500 w-10 text-center">120%</span>
          <button id="btn-zoom-in" title="Zoom +"
            class="h-7 w-7 flex items-center justify-center rounded-lg hover:bg-blue-100 text-slate-500 transition text-sm font-bold">
            +
          </button>
          <button id="btn-fullscreen" title="Plein écran"
            class="h-7 w-7 flex items-center justify-center rounded-lg hover:bg-blue-100 text-slate-500 transition ml-1">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4m0 0h4M4 4l5 5m11-5h-4m4 0v4m0 0l-5-5m-7 14H4m0 0v-4m0 4l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
            </svg>
          </button>
          <a id="btn-dl" href="{{ $streamUrl }}" download
             title="Télécharger"
             class="h-7 w-7 flex items-center justify-center rounded-lg hover:bg-blue-100 text-slate-500 transition ml-0.5">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
          </a>
        </div>

      </div>

      {{-- Zone PDF --}}
      <div id="pdf-container"
           class="w-full overflow-auto bg-slate-100 flex flex-col items-center py-4 space-y-3"
           style="height: calc(100vh - 220px); min-height: 600px;">

        {{-- Loading --}}
        <div id="pdf-loading" class="flex flex-col items-center justify-center h-full w-full">
          <div class="h-10 w-10 border-4 border-blue-200 border-t-blue-400 rounded-full animate-spin mb-4"></div>
          <p class="text-slate-400 text-sm">Chargement du document...</p>
        </div>

        {{-- Erreur --}}
        <div id="pdf-error" class="hidden flex-col items-center justify-center h-full w-full">
          <div class="h-12 w-12 bg-red-50 rounded-2xl flex items-center justify-center mb-3">
            <svg class="h-6 w-6 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
            </svg>
          </div>
          <p class="text-slate-600 font-medium text-sm">Impossible d'afficher le PDF</p>
          <p class="text-slate-400 text-xs mt-1">Vous pouvez le télécharger pour le consulter</p>
          <a href="{{ $streamUrl }}" download
             class="mt-4 bg-blue-400 hover:bg-blue-500 text-white px-5 py-2 rounded-xl text-sm font-semibold transition">
            Télécharger le PDF
          </a>
        </div>

      </div>

    </div>
  </div>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script>
  pdfjsLib.GlobalWorkerOptions.workerSrc =
    'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

  const pdfUrl       = '{{ $streamUrl }}';
  const container    = document.getElementById('pdf-container');
  const loadingEl    = document.getElementById('pdf-loading');
  const errorEl      = document.getElementById('pdf-error');
  const pageInput    = document.getElementById('page-input');
  const totalPagesEl = document.getElementById('total-pages');
  const zoomDisplay  = document.getElementById('zoom-display');

  let pdfDoc       = null;
  let currentPage  = 1;
  let totalPages   = 0;
  let currentScale = 1.2;

  // ── Chargement ──────────────────────────────────────────────────────────
  async function loadPDF() {
    try {
      const task = pdfjsLib.getDocument({ url: pdfUrl, withCredentials: true });
      pdfDoc     = await task.promise;
      totalPages = pdfDoc.numPages;

      if (totalPagesEl) totalPagesEl.textContent = totalPages;
      if (pageInput)    pageInput.max = totalPages;

      loadingEl.style.display = 'none';

      for (let i = 1; i <= totalPages; i++) {
        await renderPage(i);
      }

      // Observer le scroll pour mettre à jour le n° de page
      const io = new IntersectionObserver(entries => {
        entries.forEach(e => {
          if (e.isIntersecting) {
            const n = parseInt(e.target.id.replace('page-', ''));
            if (!isNaN(n)) { currentPage = n; if (pageInput) pageInput.value = n; }
          }
        });
      }, { root: container, threshold: 0.4 });

      document.querySelectorAll('.pdf-page-wrapper').forEach(p => io.observe(p));

    } catch (err) {
      console.error('PDF.js erreur:', err);
      loadingEl.style.display = 'none';
      errorEl.classList.remove('hidden');
      errorEl.style.display = 'flex';
    }
  }

  // ── Rendu d'une page ────────────────────────────────────────────────────
  async function renderPage(pageNum) {
    const page     = await pdfDoc.getPage(pageNum);
    const viewport = page.getViewport({ scale: currentScale });
    const dpr      = window.devicePixelRatio || 1;

    const w = Math.floor(viewport.width);
    const h = Math.floor(viewport.height);

    const wrapper  = document.createElement('div');
    wrapper.className = 'pdf-page-wrapper relative shadow-md';
    wrapper.id    = 'page-' + pageNum;
    wrapper.style.cssText = `width:${w}px;height:${h}px;background:white;flex-shrink:0;`;

    const canvas  = document.createElement('canvas');
    canvas.width  = Math.floor(w * dpr);
    canvas.height = Math.floor(h * dpr);
    canvas.style.width  = w + 'px';
    canvas.style.height = h + 'px';
    canvas.style.display = 'block';
    wrapper.appendChild(canvas);

    container.appendChild(wrapper);

    await page.render({
      canvasContext: canvas.getContext('2d'),
      viewport,
      transform: [dpr, 0, 0, dpr, 0, 0],
    }).promise;

    const badge = document.createElement('div');
    badge.className = 'absolute bottom-2 right-3 text-xs text-slate-300 select-none pointer-events-none';
    badge.textContent = pageNum + ' / ' + totalPages;
    wrapper.appendChild(badge);
  }

  // ── Navigation ──────────────────────────────────────────────────────────
  function goToPage(num) {
    const el = document.getElementById('page-' + num);
    if (el) {
      el.scrollIntoView({ behavior: 'smooth', block: 'start' });
      currentPage = num;
      if (pageInput) pageInput.value = num;
    }
  }

  // ── Zoom ────────────────────────────────────────────────────────────────
  async function applyZoom(newScale) {
    currentScale = Math.max(0.5, Math.min(3.0, newScale));
    if (zoomDisplay) zoomDisplay.textContent = Math.round(currentScale * 100) + '%';
    container.querySelectorAll('.pdf-page-wrapper').forEach(p => p.remove());
    for (let i = 1; i <= totalPages; i++) { await renderPage(i); }
  }

  // ── Listeners ───────────────────────────────────────────────────────────
  document.getElementById('btn-prev')?.addEventListener('click', () => {
    if (currentPage > 1) goToPage(currentPage - 1);
  });
  document.getElementById('btn-next')?.addEventListener('click', () => {
    if (currentPage < totalPages) goToPage(currentPage + 1);
  });
  pageInput?.addEventListener('change', () => {
    const n = parseInt(pageInput.value);
    if (n >= 1 && n <= totalPages) goToPage(n);
  });
  document.getElementById('btn-zoom-in')?.addEventListener('click', () => applyZoom(currentScale + 0.2));
  document.getElementById('btn-zoom-out')?.addEventListener('click', () => applyZoom(currentScale - 0.2));
  document.getElementById('btn-fullscreen')?.addEventListener('click', () => {
    const el = container;
    if (el.requestFullscreen)       el.requestFullscreen();
    else if (el.webkitRequestFullscreen) el.webkitRequestFullscreen();
    else if (el.mozRequestFullScreen)    el.mozRequestFullScreen();
  });

  // ── Démarrage ───────────────────────────────────────────────────────────
  if (zoomDisplay) zoomDisplay.textContent = Math.round(currentScale * 100) + '%';
  loadPDF();
</script>
@endsection
