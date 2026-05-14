@extends('layouts.app')
@section('title', 'Filières')
@section('page-title', 'Filières')

@section('content')
<div class="flex items-center justify-between mb-5">
  <p class="text-sm text-slate-500">
    <span class="font-semibold text-slate-700">{{ $filieres->count() }}</span> filière(s)
  </p>
  <a href="{{ route('admin.filieres.create') }}"
     class="inline-flex items-center gap-2 bg-blue-400 hover:bg-blue-500 text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition shadow-sm shadow-blue-100">
    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
      <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
    </svg>
    Nouvelle filière
  </a>
</div>

@if($filieres->isEmpty())
  <x-empty-state
    title="Aucune filière"
    description="Créez la première filière pour commencer."
    icon='<path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>'
    :action="route('admin.filieres.create')"
    actionLabel="Créer une filière"
  />
@else
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
    @foreach($filieres as $f)
      <div class="bg-white border border-blue-50 rounded-2xl p-5 hover:border-blue-200 hover:shadow-sm transition">
        <div class="flex items-start justify-between mb-3">
          <div class="h-10 w-10 bg-blue-50 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="h-5 w-5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
          </div>
          <a href="{{ route('admin.filieres.edit', $f) }}"
             class="h-8 w-8 flex items-center justify-center rounded-lg hover:bg-blue-50 text-slate-400 hover:text-blue-400 transition">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
          </a>
        </div>
        <p class="text-sm font-bold text-slate-700 mb-1">{{ $f->nom }}</p>
        @if($f->description)
          <p class="text-xs text-slate-400 line-clamp-2 mb-3">{{ $f->description }}</p>
        @endif
        <div class="flex items-center gap-3 text-xs text-slate-400">
          <span class="flex items-center gap-1">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            {{ $f->etudiants->count() }} étudiant(s)
          </span>
          <span class="flex items-center gap-1">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
            {{ $f->memoires->count() }} mémoire(s)
          </span>
        </div>
      </div>
    @endforeach
  </div>
@endif
@endsection
