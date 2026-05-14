@props(['title', 'description' => null, 'icon', 'action' => null, 'actionLabel' => null])
<div class="text-center py-16">
  <div class="flex justify-center mb-4">
    <div class="h-12 w-12 bg-blue-50 rounded-2xl flex items-center justify-center">
      <svg class="h-5 w-5 text-blue-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
        {!! $icon !!}
      </svg>
    </div>
  </div>
  <p class="text-sm font-semibold text-slate-500">{{ $title }}</p>
  @if($description)
    <p class="text-xs text-slate-400 mt-1">{{ $description }}</p>
  @endif
  @if($action && $actionLabel)
    <a href="{{ $action }}" class="inline-flex items-center mt-4 bg-blue-400 hover:bg-blue-500 text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition shadow-sm shadow-blue-100">
      {{ $actionLabel }}
    </a>
  @endif
</div>
