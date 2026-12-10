import Chart from 'chart.js/auto';

/*
 * Graphiques de la page Statistiques. Chaque <canvas data-graphique> porte
 * ses données en JSON ({ label, count }[]) ; une seule série par graphique,
 * donc une seule teinte et pas de légende.
 */
const ENCRE = '#9e2f48';
const TEXTE = '#5b6058';
const GRILLE = '#e4e6e0';

Chart.defaults.font.family = "'Public Sans Variable', system-ui, sans-serif";
Chart.defaults.font.size = 12;
Chart.defaults.color = TEXTE;

function options(horizontal) {
    const axeValeurs = {
        beginAtZero: true,
        ticks: { precision: 0 },
        grid: { color: GRILLE },
        border: { display: false },
    };
    const axeCategories = { grid: { display: false }, border: { color: GRILLE } };

    return {
        indexAxis: horizontal ? 'y' : 'x',
        maintainAspectRatio: false,
        animation: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? false : undefined,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#24261f',
                displayColors: false,
                callbacks: {
                    label: (contexte) => `${contexte.formattedValue} mémoire${contexte.parsed[horizontal ? 'x' : 'y'] > 1 ? 's' : ''}`,
                },
            },
        },
        scales: horizontal ? { x: axeValeurs, y: axeCategories } : { x: axeCategories, y: axeValeurs },
    };
}

document.querySelectorAll('canvas[data-graphique]').forEach((toile) => {
    const donnees = JSON.parse(toile.dataset.graphique);
    const horizontal = toile.dataset.orientation === 'horizontale';

    new Chart(toile, {
        type: 'bar',
        data: {
            labels: donnees.map((ligne) => ligne.label),
            datasets: [
                {
                    data: donnees.map((ligne) => ligne.count),
                    backgroundColor: ENCRE,
                    hoverBackgroundColor: '#7a2236',
                    borderRadius: 4,
                    borderSkipped: 'start',
                    maxBarThickness: 28,
                },
            ],
        },
        options: options(horizontal),
    });
});
