@props(['statut'])
@php
  $classes = [
    'en_attente' => 'bg-amber-50 text-amber-500',
    'pre_valide' => 'bg-sky-50 text-sky-500',
    'valide'     => 'bg-blue-50 text-blue-400',
    'rejete'     => 'bg-red-50 text-red-400',
    'publie'     => 'bg-emerald-50 text-emerald-500',
  ];
  $labels = [
    'en_attente' => 'En attente',
    'pre_valide' => 'Pré-validé',
    'valide'     => 'Validé',
    'rejete'     => 'Rejeté',
    'publie'     => 'Publié',
  ];
@endphp
<span class="inline-flex items-center text-xs font-semibold px-3 py-1 rounded-xl {{ $classes[$statut] ?? 'bg-slate-50 text-slate-400' }}">
  {{ $labels[$statut] ?? $statut }}
</span>
