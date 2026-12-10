import * as pdfjsLib from 'pdfjs-dist';
import workerUrl from 'pdfjs-dist/build/pdf.worker.min.mjs?url';

pdfjsLib.GlobalWorkerOptions.workerSrc = workerUrl;

const ZOOM_MIN = 0.5;
const ZOOM_MAX = 3;
const PAS_ZOOM = 0.2;

/*
 * Lecteur PDF en ligne. Les pages sont dimensionnées dès l'ouverture mais
 * rendues seulement à l'approche de la zone visible : un mémoire de
 * 150 pages s'ouvre aussi vite qu'un article de dix.
 */
class Lecteur {
    constructor(racine) {
        this.racine = racine;
        this.zone = racine.querySelector('[data-lecteur-pages]');
        this.chargement = racine.querySelector('[data-lecteur-chargement]');
        this.erreur = racine.querySelector('[data-lecteur-erreur]');
        this.champPage = racine.querySelector('[data-lecteur-page]');
        this.total = racine.querySelector('[data-lecteur-total]');
        this.affichageZoom = racine.querySelector('[data-lecteur-zoom]');

        this.document = null;
        this.echelle = Number(racine.dataset.echelle || 1.2);
        this.pageCourante = 1;
        this.generation = 0;
        this.rendues = new Map();

        this.observateurRendu = new IntersectionObserver((entrees) => this.surApproche(entrees), {
            root: this.zone,
            rootMargin: '600px 0px',
        });
        this.observateurPage = new IntersectionObserver((entrees) => this.surLecture(entrees), {
            root: this.zone,
            threshold: 0.5,
        });

        this.brancherCommandes();
    }

    async ouvrir(url) {
        try {
            this.document = await pdfjsLib.getDocument({ url, withCredentials: true }).promise;
            this.total.textContent = this.document.numPages;
            this.champPage.max = this.document.numPages;
            this.chargement.hidden = true;
            await this.construirePages();
        } catch (erreur) {
            console.error('Lecture du PDF impossible', erreur);
            this.chargement.hidden = true;
            this.erreur.hidden = false;
        }
    }

    async construirePages() {
        const generation = ++this.generation;
        this.observateurRendu.disconnect();
        this.observateurPage.disconnect();
        this.rendues.clear();
        this.zone.querySelectorAll('.page-pdf').forEach((page) => page.remove());
        this.affichageZoom.textContent = `${Math.round(this.echelle * 100)} %`;

        for (let numero = 1; numero <= this.document.numPages; numero++) {
            const page = await this.document.getPage(numero);
            if (generation !== this.generation) return;

            const { width, height } = page.getViewport({ scale: this.echelle });
            const cadre = document.createElement('div');
            cadre.className = 'page-pdf';
            cadre.dataset.numero = numero;
            cadre.style.width = `${Math.floor(width)}px`;
            cadre.style.height = `${Math.floor(height)}px`;
            cadre.setAttribute('aria-label', `Page ${numero}`);
            cadre.setAttribute('role', 'img');
            this.zone.appendChild(cadre);

            this.observateurRendu.observe(cadre);
            this.observateurPage.observe(cadre);
        }

        this.allerA(this.pageCourante, 'instant');
    }

    surApproche(entrees) {
        entrees
            .filter((entree) => entree.isIntersecting)
            .forEach((entree) => this.rendre(entree.target));
    }

    surLecture(entrees) {
        const visible = entrees.find((entree) => entree.isIntersecting);
        if (!visible) return;
        this.pageCourante = Number(visible.target.dataset.numero);
        this.champPage.value = this.pageCourante;
    }

    async rendre(cadre) {
        const numero = Number(cadre.dataset.numero);
        if (this.rendues.has(numero)) return;
        const generation = this.generation;
        this.rendues.set(numero, true);

        const page = await this.document.getPage(numero);
        const viewport = page.getViewport({ scale: this.echelle });
        const densite = window.devicePixelRatio || 1;
        const toile = document.createElement('canvas');
        toile.width = Math.floor(viewport.width * densite);
        toile.height = Math.floor(viewport.height * densite);

        await page.render({
            canvas: toile,
            canvasContext: toile.getContext('2d'),
            viewport,
            transform: densite === 1 ? undefined : [densite, 0, 0, densite, 0, 0],
        }).promise;

        if (generation === this.generation) cadre.replaceChildren(toile);
    }

    allerA(numero, comportement = 'smooth') {
        if (!this.document) return;
        const cible = Math.min(Math.max(1, numero), this.document.numPages);
        const cadre = this.zone.querySelector(`.page-pdf[data-numero="${cible}"]`);
        if (cadre) this.zone.scrollTo({ top: cadre.offsetTop - 16, behavior: comportement });
        this.pageCourante = cible;
        this.champPage.value = cible;
    }

    zoomer(delta) {
        const echelle = Math.min(ZOOM_MAX, Math.max(ZOOM_MIN, this.echelle + delta));
        if (!this.document || echelle === this.echelle) return;
        this.echelle = Math.round(echelle * 10) / 10;
        this.construirePages();
    }

    brancherCommandes() {
        const action = (nom, rappel) =>
            this.racine.querySelector(`[data-lecteur-action="${nom}"]`)?.addEventListener('click', rappel);

        action('precedente', () => this.allerA(this.pageCourante - 1));
        action('suivante', () => this.allerA(this.pageCourante + 1));
        action('zoom-moins', () => this.zoomer(-PAS_ZOOM));
        action('zoom-plus', () => this.zoomer(PAS_ZOOM));
        action('plein-ecran', () => this.racine.requestFullscreen?.());

        this.champPage.addEventListener('change', () => this.allerA(Number(this.champPage.value)));

        this.zone.addEventListener('keydown', (event) => {
            if (event.key === 'PageDown' || event.key === 'ArrowRight') {
                event.preventDefault();
                this.allerA(this.pageCourante + 1);
            } else if (event.key === 'PageUp' || event.key === 'ArrowLeft') {
                event.preventDefault();
                this.allerA(this.pageCourante - 1);
            }
        });
    }
}

const racine = document.querySelector('[data-lecteur]');
if (racine) {
    new Lecteur(racine).ouvrir(racine.dataset.lecteur);
}
