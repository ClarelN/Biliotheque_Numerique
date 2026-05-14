@props(['label', 'value', 'color' => 'blue', 'icon'])
<div class="bg-white border border-blue-200 rounded-2xl p-5 hover:-translate-y-0.5 transition shadow-sm">
  <div class="flex items-start justify-between">
    <div>
      <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-2">{{ $label }}</p>
      <p class="text-2xl font-bold text-slate-800">{{ $value }}</p>
    </div>
    <div class="h-9 w-9 rounded-xl bg-{{ $color }}-50 flex items-center justify-center flex-shrink-0">
      <svg class="h-4 w-4 text-{{ $color }}-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        {!! $icon !!}
      </svg>
    </div>
  </div>
</div>
