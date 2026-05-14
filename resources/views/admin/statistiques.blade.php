@extends('layouts.app')
@section('title', 'Statistiques')
@section('page-title', 'Statistiques')

@section('content')
{{-- Stats rapides --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
  <x-stat-card label="Total mémoires" :value="$stats['total']" color="blue"
    icon='<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>'
  />
  <x-stat-card label="Publiés" :value="$stats['publies']" color="emerald"
    icon='<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>'
  />
  <x-stat-card label="Étudiants" :value="$stats['etudiants']" color="sky"
    icon='<path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>'
  />
  <x-stat-card label="Enseignants" :value="$stats['enseignants']" color="amber"
    icon='<path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>'
  />
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-5">
  {{-- Dépôts par mois --}}
  <div class="bg-white border border-blue-50 rounded-2xl p-6">
    <p class="text-sm font-bold text-slate-700 mb-4">Dépôts par mois (12 derniers mois)</p>
    <canvas id="chartDepots" height="220"></canvas>
  </div>

  {{-- Répartition par filière --}}
  <div class="bg-white border border-blue-50 rounded-2xl p-6">
    <p class="text-sm font-bold text-slate-700 mb-4">Répartition par filière</p>
    <canvas id="chartFilieres" height="220"></canvas>
  </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
  {{-- Répartition par statut --}}
  <div class="bg-white border border-blue-50 rounded-2xl p-6">
    <p class="text-sm font-bold text-slate-700 mb-4">Répartition par statut</p>
    <canvas id="chartStatuts" height="220"></canvas>
  </div>

  {{-- Top mots-clés --}}
  <div class="bg-white border border-blue-50 rounded-2xl p-6">
    <p class="text-sm font-bold text-slate-700 mb-4">Mots-clés les plus fréquents</p>
    @if(isset($topMotsCles) && $topMotsCles->isNotEmpty())
      <div class="space-y-2">
        @foreach($topMotsCles->take(10) as $mc)
          <div class="flex items-center gap-3">
            <span class="text-xs text-slate-600 w-36 truncate">{{ $mc->libelle }}</span>
            <div class="flex-1 h-2 bg-slate-100 rounded-full overflow-hidden">
              <div class="h-full bg-blue-400 rounded-full" style="width: {{ $topMotsCles->max('memoires_count') > 0 ? round(($mc->memoires_count / $topMotsCles->max('memoires_count')) * 100) : 0 }}%"></div>
            </div>
            <span class="text-xs font-semibold text-slate-500 w-6 text-right">{{ $mc->memoires_count }}</span>
          </div>
        @endforeach
      </div>
    @else
      <p class="text-sm text-slate-400 text-center py-8">Aucune donnée disponible.</p>
    @endif
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const palette = {
  blue:    '#60a5fa',
  emerald: '#34d399',
  amber:   '#fbbf24',
  red:     '#f87171',
  sky:     '#38bdf8',
  slate:   '#94a3b8',
};

// Dépôts par mois
const depotsData = @json($depotsParMois ?? []);
new Chart(document.getElementById('chartDepots'), {
  type: 'bar',
  data: {
    labels: depotsData.map(d => d.mois),
    datasets: [{
      label: 'Dépôts',
      data: depotsData.map(d => d.total),
      backgroundColor: palette.blue + '55',
      borderColor: palette.blue,
      borderWidth: 1.5,
      borderRadius: 6,
    }]
  },
  options: {
    responsive: true,
    plugins: { legend: { display: false } },
    scales: {
      y: { beginAtZero: true, ticks: { stepSize: 1, color: '#94a3b8', font: { size: 11 } }, grid: { color: '#f1f5f9' } },
      x: { ticks: { color: '#94a3b8', font: { size: 11 } }, grid: { display: false } }
    }
  }
});

// Par filière
const filieresData = @json($parFiliere ?? []);
new Chart(document.getElementById('chartFilieres'), {
  type: 'doughnut',
  data: {
    labels: filieresData.map(f => f.nom),
    datasets: [{
      data: filieresData.map(f => f.total),
      backgroundColor: [palette.blue, palette.emerald, palette.amber, palette.sky, palette.red, palette.slate, '#a78bfa', '#fb923c'],
      borderWidth: 0,
      hoverOffset: 4,
    }]
  },
  options: {
    responsive: true,
    plugins: {
      legend: { position: 'right', labels: { font: { size: 11 }, color: '#64748b', padding: 12 } }
    }
  }
});

// Par statut
const statutsData = @json($parStatut ?? []);
new Chart(document.getElementById('chartStatuts'), {
  type: 'bar',
  data: {
    labels: statutsData.map(s => s.statut),
    datasets: [{
      data: statutsData.map(s => s.total),
      backgroundColor: [palette.amber + '88', palette.sky + '88', palette.emerald + '88', palette.red + '88'],
      borderColor:     [palette.amber, palette.sky, palette.emerald, palette.red],
      borderWidth: 1.5,
      borderRadius: 6,
    }]
  },
  options: {
    responsive: true,
    indexAxis: 'y',
    plugins: { legend: { display: false } },
    scales: {
      x: { beginAtZero: true, ticks: { stepSize: 1, color: '#94a3b8', font: { size: 11 } }, grid: { color: '#f1f5f9' } },
      y: { ticks: { color: '#94a3b8', font: { size: 11 } }, grid: { display: false } }
    }
  }
});
</script>
@endsection
