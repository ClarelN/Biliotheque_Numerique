
/*
 * Comportements communs à toutes les pages. Les vues déclenchent les
 * fenêtres modales via onclick="openModal('id')" : ces fonctions restent
 * donc exposées sur window.
 */

function ouvrirModale(id) {
    const modale = document.getElementById(`modal-${id}`);
    if (!modale) return;
    modale.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    modale.querySelector('input, textarea, select, button')?.focus();
}

function fermerModale(id) {
    const modale = document.getElementById(`modal-${id}`);
    if (!modale) return;
    modale.classList.add('hidden');
    document.body.style.overflow = '';
}

window.openModal = ouvrirModale;
window.closeModal = fermerModale;

/* Menus déroulants du bandeau (notifications, compte) : bouton + panneau. */
function fermerMenus(sauf = null) {
    document.querySelectorAll('[data-menu-bouton][aria-expanded="true"]').forEach((bouton) => {
        if (bouton === sauf) return;
        bouton.setAttribute('aria-expanded', 'false');
        document.getElementById(bouton.getAttribute('aria-controls'))?.setAttribute('hidden', '');
    });
}

document.addEventListener('click', (event) => {
    const bouton = event.target.closest('[data-menu-bouton]');
    if (bouton) {
        const panneau = document.getElementById(bouton.getAttribute('aria-controls'));
        const ouvert = bouton.getAttribute('aria-expanded') === 'true';
        fermerMenus(bouton);
        bouton.setAttribute('aria-expanded', String(!ouvert));
        panneau?.toggleAttribute('hidden', ouvert);
        return;
    }
    if (!event.target.closest('[data-menu-panneau]')) {
        fermerMenus();
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    fermerMenus();
    document.querySelectorAll('[id^="modal-"]:not(.hidden)').forEach((modale) => {
        fermerModale(modale.id.replace(/^modal-/, ''));
    });
});

/* Afficher / masquer un mot de passe : <button data-voir-mdp="id-du-champ">. */
document.addEventListener('click', (event) => {
    const bouton = event.target.closest('[data-voir-mdp]');
    if (!bouton) return;
    const champ = document.getElementById(bouton.dataset.voirMdp);
    if (!champ) return;
    const visible = champ.type === 'text';
    champ.type = visible ? 'password' : 'text';
    bouton.setAttribute('aria-pressed', String(!visible));
    bouton.setAttribute('aria-label', visible ? 'Afficher le mot de passe' : 'Masquer le mot de passe');
    if (bouton.dataset.libelle !== 'icone') bouton.textContent = visible ? 'Afficher' : 'Masquer';
});

/*
 * Blocs de formulaire propres à un rôle : <fieldset data-pour-role="etudiant">.
 * Le bloc masqué est aussi désactivé, pour sortir ses champs de la
 * tabulation et de l'envoi.
 */
function synchroniserRoles(formulaire) {
    const role = formulaire.querySelector('[name="role"]:checked, select[name="role"]')?.value;
    formulaire.querySelectorAll('[data-pour-role]').forEach((bloc) => {
        const actif = bloc.dataset.pourRole.split(' ').includes(role);
        bloc.hidden = !actif;
        bloc.disabled = !actif;
    });
}

document.querySelectorAll('form:has([data-pour-role])').forEach((formulaire) => {
    synchroniserRoles(formulaire);
    formulaire.addEventListener('change', (event) => {
        if (event.target.name === 'role') synchroniserRoles(formulaire);
    });
});

/* Filtres de recherche : un changement de liste relance la recherche. */
document.querySelectorAll('form[data-soumission-auto]').forEach((formulaire) => {
    formulaire.addEventListener('change', (event) => {
        if (event.target.matches('select')) formulaire.requestSubmit();
    });
});

/* Panneaux repliables ouverts d'office sur grand écran, repliés sur mobile. */
const grandEcran = window.matchMedia('(min-width: 1024px)');
document.querySelectorAll('details[data-ouvert-sur-bureau]').forEach((panneau) => {
    if (grandEcran.matches) panneau.open = true;
});

/* Fenêtres <dialog> : <button data-ouvrir="id">. */
document.addEventListener('click', (event) => {
    const bouton = event.target.closest('[data-ouvrir]');
    if (bouton) document.getElementById(bouton.dataset.ouvrir)?.showModal();
});

/* Copie d'une référence : <button data-copier="id-du-texte">. */
document.addEventListener('click', async (event) => {
    const bouton = event.target.closest('[data-copier]');
    if (!bouton) return;
    const texte = document.getElementById(bouton.dataset.copier)?.textContent.trim() ?? '';
    try {
        await navigator.clipboard.writeText(texte);
        bouton.textContent = 'Copié';
    } catch {
        bouton.textContent = 'Copie impossible, sélectionnez le texte';
    }
    setTimeout(() => (bouton.textContent = 'Copier'), 2000);
});
