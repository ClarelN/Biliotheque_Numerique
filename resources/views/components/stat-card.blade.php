@props(['label', 'value', 'color' => null, 'icon' => null, 'detail' => null])
<div {{ $attributes->merge(['class' => 'rounded-xl bg-papier px-5 py-4']) }}>
  <p class="text-sm text-slate-600">{{ $label }}</p>
  <p class="mt-1 font-serif text-3xl font-semibold tabular-nums text-slate-900">{{ $value }}</p>
  @if($detail)<p class="mt-0.5 text-xs text-slate-500">{{ $detail }}</p>@endif
</div>
