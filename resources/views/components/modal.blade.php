@props(['id', 'title', 'size' => 'md'])
@php
  $sizes = ['sm' => 'max-w-sm', 'md' => 'max-w-lg', 'lg' => 'max-w-2xl'];
  $maxW  = $sizes[$size] ?? 'max-w-lg';
@endphp
<div id="modal-{{ $id }}" role="dialog" aria-modal="true" aria-labelledby="modal-{{ $id }}-titre" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
  <div class="absolute inset-0 bg-slate-900/50" onclick="closeModal('{{ $id }}')"></div>
  <div class="relative bg-white rounded-2xl shadow-xl w-full {{ $maxW }} z-10">
    <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
      <h3 id="modal-{{ $id }}-titre" class="font-serif text-lg font-semibold text-slate-800">{{ $title }}</h3>
      <button type="button" aria-label="Fermer" onclick="closeModal('{{ $id }}')" class="h-8 w-8 flex items-center justify-center rounded-xl hover:bg-slate-100 text-slate-400 transition">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
        </svg>
      </button>
    </div>
    @if(isset($body))
      <div class="px-6 py-5">{{ $body }}</div>
    @else
      <div class="px-6 py-5">{{ $slot }}</div>
    @endif
    @if(isset($footer))
      <div class="px-6 py-4 border-t border-slate-100 flex justify-end gap-3">{{ $footer }}</div>
    @endif
  </div>
</div>
