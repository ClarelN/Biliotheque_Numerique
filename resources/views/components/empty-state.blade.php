@props(['title', 'description' => null, 'icon' => null, 'action' => null, 'actionLabel' => null])
<div {{ $attributes->merge(['class' => 'border border-dashed border-slate-300 bg-papier px-6 py-14 text-center']) }}>
  <p class="font-serif text-lg text-slate-700">{{ $title }}</p>
  @if($description)
    <p class="mx-auto mt-1 max-w-md text-sm text-slate-500">{{ $description }}</p>
  @endif
  @if($action && $actionLabel)
    <a href="{{ $action }}" class="mt-5 inline-flex items-center rounded-xl bg-blue-400 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-500">
      {{ $actionLabel }}
    </a>
  @endif
</div>
