# BibNum, bibliothèque numérique des mémoires

Application Laravel de dépôt, de validation et de consultation des mémoires de fin d'études d'un établissement.

- **Étudiants** : dépôt du mémoire en PDF, nouvelles versions après correction, suivi du statut.
- **Enseignants** : suivi des mémoires encadrés et des jurys auxquels ils participent.
- **Administration** : file des dépôts à décider, publication ou rejet, gestion des comptes et des filières, statistiques.
- **Public** : catalogue en ligne avec recherche plein texte, filtres, lecteur PDF intégré et export de la référence (APA, BibTeX).

## Circuit d'un dépôt

1. L'étudiant dépose son PDF. Le fichier est refusé s'il est invalide ou s'il ne contient pas de texte (scan sans OCR).
2. Une tâche de fond note la conformité sur 100 : validité du PDF, texte, métadonnées, cohérence de la filière, similarité avec les titres existants.
   - 80 et plus : **pré-validé** ;
   - de 50 à 79 : **en attente**, avec examen attentif par l'administration ;
   - moins de 50 : **rejeté** automatiquement.
3. Les dépôts pré-validés et en attente arrivent dans la file « Dépôts à décider ». L'administration publie ou rejette, avec commentaire.
4. Un mémoire publié apparaît dans le catalogue selon sa visibilité :
   - public : tout le monde ;
   - restreint : membres connectés ;
   - privé : auteur, encadreur, jury et administration.

Chaque mémoire reçoit une cote de rangement, par exemple `MEM GL 2024/007` : sigle de la filière, année, numéro.

## Installation

Prérequis : PHP 8.2 ou plus, Composer, Node 20 ou plus.

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
touch database/database.sqlite
php artisan migrate --seed
php artisan scout:import "App\Models\Memoire"
npm run build
php artisan serve
```

En environnement `local`, le seeder ajoute des mémoires de démonstration. Comptes créés :

| Rôle           | E-mail                  | Mot de passe     |
|----------------|-------------------------|------------------|
| Administration | admin@bibnum.com        | `Admin@1234`     |
| Enseignant     | enseignant@bibnum.com   | `Enseignant@1234`|
| Étudiant       | etudiant@bibnum.com     | `Etudiant@1234`  |

Les vérifications de conformité et les notifications passent par la file `database`. En développement :

```bash
php artisan queue:work
```

En production, le planificateur (`php artisan schedule:run` toutes les minutes) traite la file. Il relance aussi chaque nuit les dépôts restés sans rapport et envoie le rapport hebdomadaire.

## Développement

```bash
npm run dev          # Vite avec rechargement à chaud
php artisan test     # tests (SQLite en mémoire, moteur de recherche « collection »)
```

Interface :
- **Rendu** : Blade et Tailwind CSS 4 ; tous les fichiers sont servis par Vite, sans CDN.
- **Polices** : Literata pour les titres, Public Sans pour le texte.
- **Lecteur PDF** : `resources/js/lecteur.js`, basé sur pdf.js ; les pages sont rendues à l'approche de l'écran.
- **Graphiques des statistiques** : `resources/js/statistiques.js`, basé sur Chart.js.

## API

Les routes `/api/*` reprennent les fonctions principales avec une authentification JWT (`/api/auth/login`, puis l'en-tête `Authorization: Bearer <jeton>`).
