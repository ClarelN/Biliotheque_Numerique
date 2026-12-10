@props(['label', 'value', 'color' => 'blue', 'icon' => null])
@php
  $filets = [
    'blue' => 'border-blue-400',
    'emerald' => 'border-emerald-700',
    'amber' => 'border-amber-600',
    'red' => 'border-red-700',
    'sky' => 'border-sky-700',
    'slate' => 'border-slate-400',
  ];
@endphp
<div {{ $attributes->merge(['class' => 'border-l-4 bg-white px-5 py-4 '.($filets[$color] ?? $filets['blue'])]) }}>
  <p class="text-sm text-slate-500">{{ $label }}</p>
  <p class="mt-1 font-serif text-3xl font-semibold tabular-nums text-slate-900">{{ $value }}</p>
</div>
