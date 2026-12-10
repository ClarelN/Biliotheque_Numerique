@props(['statut'])
@php
  $tampons = [
    'en_attente' => ['En attente', 'text-amber-700'],
    'pre_valide' => ['Pré-validé', 'text-sky-800'],
    'valide' => ['Validé', 'text-blue-400'],
    'rejete' => ['Rejeté', 'text-red-700'],
    'publie' => ['Publié', 'text-emerald-800'],
  ];
  [$libelle, $encre] = $tampons[$statut] ?? [$statut, 'text-slate-500'];
@endphp
<span {{ $attributes->merge(['class' => "tampon $encre"]) }}>{{ $libelle }}</span>
