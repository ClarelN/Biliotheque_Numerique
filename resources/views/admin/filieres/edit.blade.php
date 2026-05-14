@extends('layouts.app')
@section('title', 'Modifier la filière')
@section('page-title', 'Modifier la filière')

@section('content')
<div class="max-w-xl">
  <a href="{{ route('admin.filieres') }}" class="inline-flex items-center gap-1.5 text-sm text-slate-400 hover:text-blue-500 transition mb-5">
    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
      <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
    </svg>
    Filières
  </a>

  <div class="bg-white border border-blue-50 rounded-2xl">
    <div class="px-6 py-4 border-b border-blue-50">
      <p class="text-sm font-bold text-slate-700">Modifier : {{ $filiere->nom }}</p>
    </div>
    <form method="POST" action="{{ route('admin.filieres.update', $filiere) }}" class="px-6 py-5 space-y-4">
      @csrf @method('PUT')
      <div>
        <label class="block text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1.5">Nom de la filière <span class="text-red-400">*</span></label>
        <input type="text" name="nom" value="{{ old('nom', $filiere->nom) }}"
          class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-3 text-sm text-slate-700 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition @error('nom') border-red-300 @enderror" />
        @error('nom')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
      </div>
      <div>
        <label class="block text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1.5">Description</label>
        <textarea name="description" rows="4"
          class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-3 text-sm text-slate-700 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition resize-none">{{ old('description', $filiere->description) }}</textarea>
      </div>

      {{-- Infos lecture seule --}}
      <div class="bg-[#F7F9FC] rounded-xl p-4 grid grid-cols-2 gap-3 text-xs text-slate-500">
        <div>
          <p class="text-slate-400 mb-0.5">Étudiants inscrits</p>
          <p class="font-semibold text-slate-700">{{ $filiere->etudiants->count() }}</p>
        </div>
        <div>
          <p class="text-slate-400 mb-0.5">Mémoires déposés</p>
          <p class="font-semibold text-slate-700">{{ $filiere->memoires->count() }}</p>
        </div>
      </div>

      <div class="pt-1 flex gap-3">
        <button type="submit" class="bg-blue-400 hover:bg-blue-500 text-white font-semibold text-sm px-6 py-2.5 rounded-xl transition shadow-sm shadow-blue-100">
          Enregistrer
        </button>
        <a href="{{ route('admin.filieres') }}" class="border border-blue-100 text-slate-500 hover:bg-blue-50 font-medium text-sm px-6 py-2.5 rounded-xl transition">
          Annuler
        </a>
      </div>
    </form>
  </div>
</div>
@endsection
