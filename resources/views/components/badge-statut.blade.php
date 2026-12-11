@props(['statut'])
@php
  $statuts = [
    'en_attente' => ['En attente', 'bg-amber-100 text-amber-900'],
    'pre_valide' => ['Pré-validé', 'bg-sky-100 text-sky-900'],
    'valide' => ['Validé', 'bg-blue-50 text-blue-600'],
    'rejete' => ['Rejeté', 'bg-red-100 text-red-900'],
    'publie' => ['Publié', 'bg-emerald-100 text-emerald-900'],
  ];
  [$libelle, $teinte] = $statuts[$statut] ?? [$statut, 'bg-slate-100 text-slate-700'];
@endphp
<span {{ $attributes->merge(['class' => "statut $teinte"]) }}>{{ $libelle }}</span>
