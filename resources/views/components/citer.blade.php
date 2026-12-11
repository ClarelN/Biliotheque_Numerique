@props(['id', 'apa', 'bibtex', 'memoire'])
{{-- Fenêtre « Citer » : référence prête à copier, comme sur Google Scholar. --}}
<dialog id="citer-{{ $id }}" aria-labelledby="citer-{{ $id }}-titre"
  class="m-auto w-[min(40rem,calc(100%-2rem))] rounded-xl bg-white p-0 text-slate-800 shadow-2xl">
  <div class="flex items-center justify-between border-b border-slate-200 px-5 py-3">
    <h2 id="citer-{{ $id }}-titre" class="text-lg font-medium">Citer</h2>
    <form method="dialog"><button class="grid h-8 w-8 place-items-center rounded-full text-xl text-slate-500 hover:bg-slate-100" aria-label="Fermer">×</button></form>
  </div>
  <dl class="divide-y divide-slate-100 px-5">
    <div class="grid gap-2 py-4 sm:grid-cols-[5rem_1fr]">
      <dt class="text-sm text-slate-500">APA</dt>
      <dd class="min-w-0">
        <p id="citer-{{ $id }}-apa" class="font-serif leading-relaxed">{{ $apa }}</p>
        <button type="button" data-copier="citer-{{ $id }}-apa" class="mt-2 text-sm text-blue-400 hover:underline">Copier</button>
      </dd>
    </div>
    <div class="grid gap-2 py-4 sm:grid-cols-[5rem_1fr]">
      <dt class="text-sm text-slate-500">BibTeX</dt>
      <dd class="min-w-0">
        <pre id="citer-{{ $id }}-bibtex" class="overflow-x-auto rounded-lg bg-papier p-3 text-xs leading-relaxed">{{ $bibtex }}</pre>
        <button type="button" data-copier="citer-{{ $id }}-bibtex" class="mt-2 text-sm text-blue-400 hover:underline">Copier</button>
      </dd>
    </div>
  </dl>
  @auth
    <p class="border-t border-slate-200 px-5 py-3 text-sm text-slate-600">
      Fichiers :
      <a href="{{ route('search.exporter', [$memoire, 'apa']) }}" class="text-blue-400 hover:underline">APA (.txt)</a>,
      <a href="{{ route('search.exporter', [$memoire, 'bibtex']) }}" class="text-blue-400 hover:underline">BibTeX (.bib)</a>
    </p>
  @endauth
</dialog>
