import Chart from 'chart.js/auto';

/*
 * Graphiques de la page Statistiques. Chaque <canvas data-graphique> porte
 * ses données en JSON, sous l'une de deux formes :
 *  - une série :  [{ label, count }, ...]
 *  - plusieurs :  { labels: [...], series: [{ label, data: [...] }, ...] }
 * Les séries multiples sont empilées, avec légende ; teintes en ordre fixe.
 */
const TEINTES = ['#9e2f48', '#2f78b8'];
const TEXTE = '#5b6058';
const GRILLE = '#e8e9e5';

Chart.defaults.font.family = "'Public Sans Variable', system-ui, sans-serif";
Chart.defaults.font.size = 12;
Chart.defaults.color = TEXTE;

function normaliser(brut) {
    if (Array.isArray(brut)) {
        return { labels: brut.map((l) => l.label), series: [{ label: 'Mémoires', data: brut.map((l) => Number(l.count)) }] };
    }
    return brut;
}

document.querySelectorAll('canvas[data-graphique]').forEach((toile) => {
    const { labels, series } = normaliser(JSON.parse(toile.dataset.graphique));
    const horizontal = toile.dataset.orientation === 'horizontale';
    const empile = series.length > 1;
    const axeValeurs = { beginAtZero: true, stacked: empile, ticks: { precision: 0 }, grid: { color: GRILLE }, border: { display: false } };
    const axeCategories = { stacked: empile, grid: { display: false }, border: { color: GRILLE } };

    new Chart(toile, {
        type: 'bar',
        data: {
            labels,
            datasets: series.map((serie, rang) => ({
                label: serie.label,
                data: serie.data,
                backgroundColor: TEINTES[rang],
                borderColor: '#fff',
                borderWidth: empile ? { top: 2 } : 0,
                borderRadius: 4,
                borderSkipped: 'start',
                maxBarThickness: 28,
            })),
        },
        options: {
            indexAxis: horizontal ? 'y' : 'x',
            maintainAspectRatio: false,
            animation: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? false : undefined,
            interaction: { mode: empile ? 'index' : 'nearest', intersect: !empile },
            plugins: {
                legend: { display: empile, position: 'top', align: 'start', labels: { boxWidth: 12, boxHeight: 12, useBorderRadius: true, borderRadius: 2 } },
                tooltip: { backgroundColor: '#24261f', boxPadding: 4 },
            },
            scales: horizontal ? { x: axeValeurs, y: axeCategories } : { x: axeCategories, y: axeValeurs },
        },
    });
});
