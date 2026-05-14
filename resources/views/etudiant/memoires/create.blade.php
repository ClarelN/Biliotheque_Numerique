@extends('layouts.app')
@section('title', 'Déposer un mémoire')
@section('page-title', 'Déposer un mémoire')

@section('content')
<div class="max-w-3xl">

  @if($errors->any())
  <div class="mb-6 bg-red-50 border border-red-200 rounded-2xl p-4">
    <p class="text-xs font-bold text-red-500 uppercase tracking-widest mb-2">Veuillez corriger les erreurs suivantes :</p>
    <ul class="space-y-1">
      @foreach($errors->all() as $errMsg)
      <li class="text-xs text-red-500 flex items-start gap-1.5">
        <span class="mt-0.5 flex-shrink-0">•</span> {{ $errMsg }}
      </li>
      @endforeach
    </ul>
  </div>
  @endif

  {{-- Stepper --}}
  <div class="flex items-center gap-0 mb-8">
    @foreach([1=>'Informations',2=>'Contenu',3=>'Fichier'] as $n => $label)
      <div class="flex items-center {{ $n < 3 ? 'flex-1' : '' }}">
        <div class="flex items-center gap-2">
          <div id="step-circle-{{ $n }}"
               class="h-8 w-8 rounded-full flex items-center justify-center text-xs font-bold transition-all
                      {{ $n === 1 ? 'bg-blue-400 text-white' : 'bg-blue-50 text-blue-300' }}">
            {{ $n }}
          </div>
          <span id="step-label-{{ $n }}"
                class="text-xs font-semibold transition-all {{ $n === 1 ? 'text-slate-700' : 'text-slate-400' }}">
            {{ $label }}
          </span>
        </div>
        @if($n < 3)
          <div id="step-line-{{ $n }}" class="flex-1 h-px mx-3 bg-blue-100 transition-all"></div>
        @endif
      </div>
    @endforeach
  </div>

  <form id="create-form" method="POST" action="{{ route('etudiant.memoires.store') }}" enctype="multipart/form-data">
    @csrf

    {{-- Étape 1 : Informations --}}
    <div id="step-1" class="step-panel">
      <div class="bg-white border border-blue-50 rounded-2xl p-6 space-y-4">
        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Informations générales</p>

        <div>
          <label class="block text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1.5">Titre du mémoire <span class="text-red-400">*</span></label>
          <input type="text" name="titre" id="titre-input" maxlength="255" value="{{ old('titre') }}"
            placeholder="Entrez le titre complet de votre mémoire"
            class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-3 text-sm text-slate-700 placeholder-blue-200 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition @error('titre') border-red-300 @enderror" />
          <div class="flex justify-between mt-1">
            @error('titre')
              <p class="text-xs text-red-400">{{ $message }}</p>
            @else
              <span></span>
            @enderror
            <p class="text-xs text-slate-400"><span id="titre-count">0</span>/255</p>
          </div>
        </div>

        @php
          $cselArrow = '<svg class="csel-arr flex-shrink-0 h-4 w-4 text-slate-400 mr-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>';
          $oldFiliere    = old('filiere_id', '');
          $oldEnseignant = old('enseignant_id', '');
          $oldAnnee      = old('annee', '');
          $oldLangue     = old('langue', 'Français');
        @endphp

        <div class="grid grid-cols-2 gap-4">
          {{-- Filière --}}
          <div>
            <label class="block text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1.5">Filière <span class="text-red-400">*</span></label>
            <div class="csel relative">
              <button type="button" class="csel-btn w-full bg-[#F7F9FC] border {{ $errors->has('filiere_id') ? 'border-red-300' : 'border-blue-100' }} rounded-xl px-4 py-3 text-sm text-slate-700 flex items-center justify-between gap-2 text-left outline-none transition">
                <span class="csel-lbl truncate">{{ $oldFiliere ? ($filieres->firstWhere('id', $oldFiliere)?->nom ?? 'Sélectionner une filière') : 'Sélectionner une filière' }}</span>
                {!! $cselArrow !!}
              </button>
              <div class="csel-panel bg-white border border-blue-100 rounded-xl shadow-lg overflow-hidden max-h-44 overflow-y-auto">
                <div class="csel-opt py-2 px-4 text-sm text-slate-400 cursor-pointer hover:bg-blue-50 hover:text-blue-500 transition-colors" data-value="">Sélectionner une filière</div>
                @foreach($filieres as $f)
                  <div class="csel-opt py-2 px-4 text-sm text-slate-600 cursor-pointer hover:bg-blue-50 hover:text-blue-500 transition-colors {{ $oldFiliere == $f->id ? 'text-blue-500 font-semibold' : '' }}" data-value="{{ $f->id }}">{{ $f->nom }}</div>
                @endforeach
              </div>
              <input type="hidden" name="filiere_id" value="{{ $oldFiliere }}" />
            </div>
            @error('filiere_id')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
          </div>
          {{-- Encadreur --}}
          <div>
            <label class="block text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1.5">Encadreur <span class="text-red-400">*</span></label>
            <div class="csel relative">
              <button type="button" class="csel-btn w-full bg-[#F7F9FC] border {{ $errors->has('enseignant_id') ? 'border-red-300' : 'border-blue-100' }} rounded-xl px-4 py-3 text-sm text-slate-700 flex items-center justify-between gap-2 text-left outline-none transition">
                <span class="csel-lbl truncate">
                  @php $se = $oldEnseignant ? $enseignants->firstWhere('id', $oldEnseignant) : null; @endphp
                  {{ $se ? $se->user->prenom.' '.$se->user->nom : 'Sélectionner un encadreur' }}
                </span>
                {!! $cselArrow !!}
              </button>
              <div class="csel-panel bg-white border border-blue-100 rounded-xl shadow-lg overflow-hidden max-h-44 overflow-y-auto">
                <div class="csel-opt py-2 px-4 text-sm text-slate-400 cursor-pointer hover:bg-blue-50 hover:text-blue-500 transition-colors" data-value="">Sélectionner un encadreur</div>
                @foreach($enseignants as $e)
                  <div class="csel-opt py-2 px-4 text-sm text-slate-600 cursor-pointer hover:bg-blue-50 hover:text-blue-500 transition-colors {{ $oldEnseignant == $e->id ? 'text-blue-500 font-semibold' : '' }}" data-value="{{ $e->id }}">{{ $e->user->prenom }} {{ $e->user->nom }}</div>
                @endforeach
              </div>
              <input type="hidden" name="enseignant_id" value="{{ $oldEnseignant }}" />
            </div>
            @error('enseignant_id')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
          </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
          {{-- Année --}}
          <div>
            <label class="block text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1.5">Année académique <span class="text-red-400">*</span></label>
            <div class="csel relative">
              <button type="button" class="csel-btn w-full bg-[#F7F9FC] border {{ $errors->has('annee') ? 'border-red-300' : 'border-blue-100' }} rounded-xl px-4 py-3 text-sm text-slate-700 flex items-center justify-between gap-2 text-left outline-none transition">
                <span class="csel-lbl truncate">{{ $oldAnnee ?: 'Sélectionner une année' }}</span>
                {!! $cselArrow !!}
              </button>
              <div class="csel-panel bg-white border border-blue-100 rounded-xl shadow-lg overflow-hidden max-h-44 overflow-y-auto">
                <div class="csel-opt py-2 px-4 text-sm text-slate-400 cursor-pointer hover:bg-blue-50 hover:text-blue-500 transition-colors" data-value="">Sélectionner une année</div>
                @for($y = date('Y'); $y >= date('Y') - 10; $y--)
                  <div class="csel-opt py-2 px-4 text-sm text-slate-600 cursor-pointer hover:bg-blue-50 hover:text-blue-500 transition-colors {{ $oldAnnee == $y ? 'text-blue-500 font-semibold' : '' }}" data-value="{{ $y }}">{{ $y }}</div>
                @endfor
              </div>
              <input type="hidden" name="annee" value="{{ $oldAnnee }}" />
            </div>
            @error('annee')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
          </div>
          {{-- Langue --}}
          <div>
            <label class="block text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1.5">Langue <span class="text-red-400">*</span></label>
            <div class="csel relative">
              <button type="button" class="csel-btn w-full bg-[#F7F9FC] border {{ $errors->has('langue') ? 'border-red-300' : 'border-blue-100' }} rounded-xl px-4 py-3 text-sm text-slate-700 flex items-center justify-between gap-2 text-left outline-none transition">
                <span class="csel-lbl truncate">{{ $oldLangue }}</span>
                {!! $cselArrow !!}
              </button>
              <div class="csel-panel bg-white border border-blue-100 rounded-xl shadow-lg overflow-hidden">
                <div class="csel-opt py-2 px-4 text-sm cursor-pointer hover:bg-blue-50 hover:text-blue-500 transition-colors {{ $oldLangue === 'Français' ? 'text-blue-500 font-semibold' : 'text-slate-600' }}" data-value="Français">Français</div>
                <div class="csel-opt py-2 px-4 text-sm cursor-pointer hover:bg-blue-50 hover:text-blue-500 transition-colors {{ $oldLangue === 'Anglais' ? 'text-blue-500 font-semibold' : 'text-slate-600' }}" data-value="Anglais">Anglais</div>
              </div>
              <input type="hidden" name="langue" value="{{ $oldLangue }}" />
            </div>
            @error('langue')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
          </div>
        </div>

        <div>
          <label class="block text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1.5">Visibilité</label>
          <div class="grid grid-cols-2 gap-3">
            <label class="flex items-center gap-3 bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-3 cursor-pointer hover:border-blue-300 transition">
              <input type="radio" name="visibilite" value="public" {{ old('visibilite','public') === 'public' ? 'checked' : '' }} class="text-blue-400" />
              <div>
                <p class="text-sm font-semibold text-slate-700">Public</p>
                <p class="text-xs text-slate-400">Visible par tous</p>
              </div>
            </label>
            <label class="flex items-center gap-3 bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-3 cursor-pointer hover:border-blue-300 transition">
              <input type="radio" name="visibilite" value="restreint" {{ old('visibilite') === 'restreint' ? 'checked' : '' }} class="text-blue-400" />
              <div>
                <p class="text-sm font-semibold text-slate-700">Restreint</p>
                <p class="text-xs text-slate-400">Membres seulement</p>
              </div>
            </label>
          </div>
        </div>
      </div>

      <div class="flex justify-end mt-4">
        <button type="button" onclick="goToStep(2)"
          class="bg-blue-400 hover:bg-blue-500 text-white font-semibold text-sm px-6 py-2.5 rounded-xl transition shadow-sm shadow-blue-100 flex items-center gap-2">
          Suivant
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
          </svg>
        </button>
      </div>
    </div>

    {{-- Étape 2 : Contenu --}}
    <div id="step-2" class="step-panel hidden">
      <div class="bg-white border border-blue-50 rounded-2xl p-6 space-y-4">
        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Contenu du mémoire</p>

        <div>
          <label class="block text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1.5">Résumé <span class="text-red-400">*</span></label>
          <textarea name="resume" id="resume-input" rows="6" maxlength="2000"
            placeholder="Décrivez brièvement votre mémoire (100 à 2000 caractères)..."
            class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-3 text-sm text-slate-700 placeholder-blue-200 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition resize-none @error('resume') border-red-300 @enderror">{{ old('resume') }}</textarea>
          <div class="flex justify-between mt-1">
            @error('resume')
              <p class="text-xs text-red-400">{{ $message }}</p>
            @else
              <span></span>
            @enderror
            <p class="text-xs text-slate-400"><span id="resume-count">0</span>/2000</p>
          </div>
        </div>

        <div>
          <label class="block text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1.5">Mots-clés <span class="text-red-400">*</span></label>
          <div class="bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-3 flex flex-wrap gap-2 min-h-[52px] focus-within:border-blue-300 focus-within:ring-4 focus-within:ring-blue-50 transition" id="tags-container">
            <div id="tags-list" class="flex flex-wrap gap-2"></div>
            <input type="text" id="tags-input" placeholder="Ajouter un mot-clé (Entrée)"
              class="flex-1 min-w-[120px] bg-transparent text-sm text-slate-700 placeholder-blue-200 outline-none" />
          </div>
          <p class="text-xs text-slate-400 mt-1">Minimum 2 mots-clés requis. Appuyez sur Entrée ou virgule pour en ajouter.</p>
          <div id="tags-hidden"></div>
        </div>
      </div>

      <div class="flex justify-between mt-4">
        <button type="button" onclick="goToStep(1)"
          class="border border-blue-100 text-slate-500 hover:bg-blue-50 font-semibold text-sm px-6 py-2.5 rounded-xl transition flex items-center gap-2">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
          </svg>
          Précédent
        </button>
        <button type="button" onclick="goToStep(3)"
          class="bg-blue-400 hover:bg-blue-500 text-white font-semibold text-sm px-6 py-2.5 rounded-xl transition shadow-sm shadow-blue-100 flex items-center gap-2">
          Suivant
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
          </svg>
        </button>
      </div>
    </div>

    {{-- Étape 3 : Fichier --}}
    <div id="step-3" class="step-panel hidden">
      <div class="bg-white border border-blue-50 rounded-2xl p-6 space-y-4">
        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Fichier PDF</p>

        <div>
          <label class="block text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1.5">Document PDF <span class="text-red-400">*</span></label>
          <div id="drop-zone"
               class="border-2 border-dashed border-blue-200 rounded-2xl p-8 text-center hover:border-blue-400 hover:bg-blue-50/30 transition cursor-pointer @error('fichier_pdf') border-red-300 @enderror"
               onclick="document.getElementById('pdf-input').click()"
               ondragover="handleDragOver(event)"
               ondragleave="handleDragLeave(event)"
               ondrop="handleDrop(event)">
            <div id="drop-content">
              <div class="h-12 w-12 bg-blue-50 rounded-2xl flex items-center justify-center mx-auto mb-3">
                <svg class="h-6 w-6 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                </svg>
              </div>
              <p class="text-sm font-semibold text-slate-600 mb-1">Glissez votre PDF ici</p>
              <p class="text-xs text-slate-400">ou cliquez pour parcourir vos fichiers</p>
              <p class="text-xs text-slate-400 mt-2">PDF uniquement — max. 50 Mo</p>
            </div>
            <div id="file-selected" class="hidden">
              <div class="h-12 w-12 bg-emerald-50 rounded-2xl flex items-center justify-center mx-auto mb-3">
                <svg class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
              </div>
              <p class="text-sm font-semibold text-emerald-600" id="file-name-display">fichier.pdf</p>
              <p class="text-xs text-slate-400 mt-1" id="file-size-display"></p>
            </div>
          </div>
          <input type="file" name="fichier_pdf" id="pdf-input" accept=".pdf" class="hidden" onchange="handleFileSelect(this)" />
          @error('fichier_pdf')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
        </div>

        <div class="bg-blue-50/50 border border-blue-100 rounded-xl p-4">
          <p class="text-xs font-semibold text-slate-600 mb-2">Critères de conformité vérifiés automatiquement :</p>
          <ul class="space-y-1">
            @foreach(['Format PDF valide (20 pts)', 'Présence de contenu textuel (20 pts)', 'Métadonnées complètes (20 pts)', 'Cohérence avec la filière (20 pts)', 'Similarité < 70% (20 pts)'] as $critere)
              <li class="flex items-center gap-2 text-xs text-slate-500">
                <svg class="h-3.5 w-3.5 text-blue-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ $critere }}
              </li>
            @endforeach
          </ul>
          <p class="text-xs text-slate-400 mt-2">Score ≥ 80 → pré-validé automatiquement. Score 50–79 → examen manuel. Score &lt; 50 → rejeté.</p>
        </div>
      </div>

      <div class="flex justify-between mt-4">
        <button type="button" onclick="goToStep(2)"
          class="border border-blue-100 text-slate-500 hover:bg-blue-50 font-semibold text-sm px-6 py-2.5 rounded-xl transition flex items-center gap-2">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
          </svg>
          Précédent
        </button>
        <button type="submit" id="submit-btn"
          class="bg-blue-400 hover:bg-blue-500 text-white font-semibold text-sm px-6 py-2.5 rounded-xl transition shadow-sm shadow-blue-100 flex items-center gap-2">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
          </svg>
          Déposer le mémoire
        </button>
      </div>
    </div>

  </form>
</div>

<script>
let currentStep = 1;
const tags = [];

function goToStep(n) {
  if (n > currentStep && !validateStep(currentStep)) return;

  document.getElementById('step-' + currentStep).classList.add('hidden');
  document.getElementById('step-' + n).classList.remove('hidden');

  [1, 2, 3].forEach(i => {
    const circle = document.getElementById('step-circle-' + i);
    const label  = document.getElementById('step-label-' + i);
    if (i < n) {
      circle.className = circle.className.replace('bg-blue-50 text-blue-300', '').replace('bg-blue-400 text-white', '') + ' bg-emerald-400 text-white';
      circle.innerHTML = `<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>`;
    } else if (i === n) {
      circle.className = circle.className.replace('bg-blue-50 text-blue-300', '').replace('bg-emerald-400 text-white', '') + ' bg-blue-400 text-white';
      circle.innerHTML = i;
      label.className = label.className.replace('text-slate-400', 'text-slate-700');
    } else {
      label.className = label.className.replace('text-slate-700', 'text-slate-400');
    }
    if (i < n) {
      const line = document.getElementById('step-line-' + i);
      if (line) line.classList.add('bg-blue-400');
    }
  });

  currentStep = n;
}

function jumpToStep(n) {
  document.getElementById('step-' + currentStep).classList.add('hidden');
  document.getElementById('step-' + n).classList.remove('hidden');
  [1, 2, 3].forEach(i => {
    const circle = document.getElementById('step-circle-' + i);
    const label  = document.getElementById('step-label-' + i);
    const checkSvg = `<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>`;
    if (i < n) {
      circle.className = 'h-8 w-8 rounded-full flex items-center justify-center text-xs font-bold transition-all bg-emerald-400 text-white';
      circle.innerHTML = checkSvg;
    } else if (i === n) {
      circle.className = 'h-8 w-8 rounded-full flex items-center justify-center text-xs font-bold transition-all bg-blue-400 text-white';
      circle.innerHTML = String(i);
      label.className = label.className.replace('text-slate-400', 'text-slate-700');
    } else {
      circle.className = 'h-8 w-8 rounded-full flex items-center justify-center text-xs font-bold transition-all bg-blue-50 text-blue-300';
      circle.innerHTML = String(i);
      label.className = label.className.replace('text-slate-700', 'text-slate-400');
    }
    const line = document.getElementById('step-line-' + i);
    if (line) { if (i < n) line.classList.add('bg-blue-400'); else line.classList.remove('bg-blue-400'); }
  });
  currentStep = n;
}

function validateStep(step) {
  if (step === 1) {
    const titre = document.querySelector('[name="titre"]').value.trim();
    const filiere = document.querySelector('[name="filiere_id"]').value;
    const enseignant = document.querySelector('[name="enseignant_id"]').value;
    const annee = document.querySelector('[name="annee"]').value;
    if (!titre) { alert('Le titre est obligatoire.'); return false; }
    if (!filiere) { alert('Veuillez sélectionner une filière.'); return false; }
    if (!enseignant) { alert('Veuillez sélectionner un encadreur.'); return false; }
    if (!annee) { alert('Veuillez sélectionner une année.'); return false; }
  }
  if (step === 2) {
    const resume = document.querySelector('[name="resume"]').value.trim();
    if (!resume || resume.length < 100) { alert('Le résumé doit contenir au moins 100 caractères.'); return false; }
    if (tags.length < 2) { alert('Veuillez ajouter au moins 2 mots-clés avant de continuer.'); return false; }
  }
  return true;
}

// Character counters
document.getElementById('titre-input').addEventListener('input', function() {
  document.getElementById('titre-count').textContent = this.value.length;
});
document.getElementById('resume-input').addEventListener('input', function() {
  document.getElementById('resume-count').textContent = this.value.length;
});
// Pre-fill counts on load (old() values); jump to step with server errors
window.addEventListener('DOMContentLoaded', function() {
  document.getElementById('titre-count').textContent = document.getElementById('titre-input').value.length;
  document.getElementById('resume-count').textContent = document.getElementById('resume-input').value.length;
  @if($errors->hasAny(['fichier_pdf']))
  jumpToStep(3);
  @elseif($errors->hasAny(['mots_cles', 'mots_cles.*', 'resume']))
  jumpToStep(2);
  @endif
});

// Tags input
const tagsInput = document.getElementById('tags-input');
tagsInput.addEventListener('keydown', function(e) {
  if (e.key === 'Enter' || e.key === ',') {
    e.preventDefault();
    addTag(this.value.trim().replace(/,$/, ''));
    this.value = '';
  }
});

function addTag(val) {
  if (!val || tags.includes(val) || tags.length >= 10) return;
  tags.push(val);
  renderTags();
}

function removeTag(i) {
  tags.splice(i, 1);
  renderTags();
}

function renderTags() {
  document.getElementById('tags-list').innerHTML = tags.map((t, i) =>
    `<span class="inline-flex items-center gap-1 bg-blue-100 text-blue-500 text-xs font-medium px-2.5 py-1 rounded-lg">
       ${t}
       <button type="button" onclick="removeTag(${i})" class="hover:text-blue-700 leading-none">&times;</button>
     </span>`
  ).join('');
  document.getElementById('tags-hidden').innerHTML = tags.map(t =>
    `<input type="hidden" name="mots_cles[]" value="${t}" />`
  ).join('');
}

// File drag-and-drop
function handleDragOver(e) {
  e.preventDefault();
  document.getElementById('drop-zone').classList.add('border-blue-400','bg-blue-50/30');
}
function handleDragLeave(e) {
  document.getElementById('drop-zone').classList.remove('border-blue-400','bg-blue-50/30');
}
function handleDrop(e) {
  e.preventDefault();
  handleDragLeave(e);
  const file = e.dataTransfer.files[0];
  if (file && file.type === 'application/pdf') {
    const dt = new DataTransfer();
    dt.items.add(file);
    document.getElementById('pdf-input').files = dt.files;
    showFileSelected(file);
  }
}
function handleFileSelect(input) {
  if (input.files[0]) showFileSelected(input.files[0]);
}
function showFileSelected(file) {
  document.getElementById('drop-content').classList.add('hidden');
  document.getElementById('file-selected').classList.remove('hidden');
  document.getElementById('file-name-display').textContent = file.name;
  document.getElementById('file-size-display').textContent = (file.size / 1024 / 1024).toFixed(2) + ' Mo';
}

// Disable submit on click to prevent double-submit
document.getElementById('create-form').addEventListener('submit', function() {
  document.getElementById('submit-btn').disabled = true;
  document.getElementById('submit-btn').innerHTML = `
    <svg class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
      <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
    </svg>
    Dépôt en cours...`;
});
</script>
@endsection
