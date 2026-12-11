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

Prérequis : PHP 8.2 ou plus avec `pdo_mysql`, Composer, Node 20 ou plus, MySQL 8.

La base MySQL de développement se lance avec Docker (identifiants alignés sur `.env.example`, plus une base `bibnum_test` pour les tests) :

```bash
docker compose up -d
```

Sans Docker, créez les bases `bibnum` et `bibnum_test` et l'utilisateur `bibnum` / `bibnum`.

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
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

En production, le planificateur (`php artisan schedule:run` toutes les minutes) traite la file. Il relance aussi chaque nuit les dépôts restés sans rapport, recharge l'entrepôt de données à 2 h et envoie le rapport hebdomadaire.

## Entrepôt de données

Les statistiques ne lisent pas les tables de production : elles interrogent un petit entrepôt en étoile (tables `dw_*`), rechargé chaque nuit par `php artisan entrepot:alimenter`. L'administration peut aussi le recharger depuis la page Statistiques (« Actualiser maintenant »).

Chaque lecture en ligne et chaque téléchargement sont journalisés dans `consultations`, avec le profil du lecteur (visiteur anonyme, étudiant, enseignant, administration).

Le modèle compte deux faits qui partagent leurs dimensions (constellation) :

- **`dw_fait_depots`** : une ligne par mémoire. Mesures : nombre de versions, score de conformité, délai de décision en jours, publié ou rejeté.
- **`dw_fait_consultations`** : une ligne par jour, mémoire, profil et type de consultation. Mesure : nombre de consultations.

```mermaid
erDiagram
    dw_dim_temps      ||--o{ dw_fait_depots        : "date_depot_cle, date_decision_cle"
    dw_dim_filiere    ||--o{ dw_fait_depots        : filiere_cle
    dw_dim_enseignant ||--o{ dw_fait_depots        : encadreur_cle
    dw_dim_statut     ||--o{ dw_fait_depots        : statut_cle
    dw_dim_memoire    ||--|| dw_fait_depots        : memoire_cle
    dw_dim_temps      ||--o{ dw_fait_consultations : date_cle
    dw_dim_memoire    ||--o{ dw_fait_consultations : memoire_cle
    dw_dim_filiere    ||--o{ dw_fait_consultations : filiere_cle
    dw_dim_profil     ||--o{ dw_fait_consultations : profil_cle
```

La dimension temps est un calendrier continu (clé `AAAAMMJJ`) qui porte le mois, le trimestre et l'année universitaire. Ainsi, un mois sans activité apparaît quand même dans les séries. L'alimentation est un rechargement complet dans une transaction : la relancer donne le même résultat, et chaque passage est tracé dans `dw_alimentations`.

Exemple de requête analytique :

```sql
SELECT t.annee_universitaire, f.nom, p.libelle, SUM(c.nb_consultations) AS consultations
FROM dw_fait_consultations c
JOIN dw_dim_temps   t ON t.date_cle    = c.date_cle
JOIN dw_dim_filiere f ON f.filiere_cle = c.filiere_cle
JOIN dw_dim_profil  p ON p.profil_cle  = c.profil_cle
GROUP BY t.annee_universitaire, f.nom, p.libelle;
```

## Développement

```bash
npm run dev          # Vite avec rechargement à chaud
php artisan test     # tests (SQLite en mémoire, moteur de recherche « collection »)
vendor/bin/pint      # formatage
```

Pour lancer les tests sur MySQL, comme en intégration continue :

```bash
DB_CONNECTION=mysql DB_DATABASE=bibnum_test DB_USERNAME=bibnum DB_PASSWORD=bibnum php artisan test
```

## Intégration continue

`.gitlab-ci.yml` définit trois étapes :

- **contrôle** : `pint --test` et `composer audit` ;
- **tests** : PHPUnit sur un service MySQL 8, avec un rapport JUnit affiché dans les merge requests ;
- **build** : `npm ci` puis `npm run build`, et les assets sont conservés une semaine.

Le pipeline se déclenche dès que le dépôt est poussé sur une instance GitLab, par exemple `git remote add gitlab git@gitlab.com:<groupe>/bibnum.git && git push gitlab main`.

Interface :
- **Rendu** : Blade et Tailwind CSS 4 ; tous les fichiers sont servis par Vite, sans CDN.
- **Polices** : Literata pour les titres, Public Sans pour le texte.
- **Lecteur PDF** : `resources/js/lecteur.js`, basé sur pdf.js ; les pages sont rendues à l'approche de l'écran.
- **Graphiques des statistiques** : `resources/js/statistiques.js`, basé sur Chart.js.

## API

Les routes `/api/*` reprennent les fonctions principales avec une authentification JWT (`/api/auth/login`, puis l'en-tête `Authorization: Bearer <jeton>`).
