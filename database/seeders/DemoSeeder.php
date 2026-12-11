<?php

namespace Database\Seeders;

use App\Entrepot\Alimentation;
use App\Models\ConformiteRapport;
use App\Models\Enseignant;
use App\Models\Etudiant;
use App\Models\Filiere;
use App\Models\MotCle;
use App\Models\Memoire;
use App\Models\User;
use App\Models\Validation;
use App\Models\Version;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        Storage::disk('memoires')->put('demo_memoire.pdf', $this->pdfDeDemonstration());

        $filieres = Filiere::all()->keyBy('nom');

        // ── Enseignants supplémentaires ──────────────────────────────────────
        $ens1 = User::firstOrCreate(['email' => 'enseignant@bibnum.com']);
        $ens2User = User::firstOrCreate(
            ['email' => 'kamara@bibnum.com'],
            ['nom' => 'Kamara', 'prenom' => 'Ibrahima', 'password' => 'Enseignant@1234',
             'role' => 'enseignant', 'email_verified_at' => now()]
        );
        if (!$ens2User->enseignant) {
            Enseignant::create(['user_id' => $ens2User->id, 'grade' => 'Professeur', 'specialite' => 'Réseaux & Télécommunications']);
        }

        $ens3User = User::firstOrCreate(
            ['email' => 'diallo@bibnum.com'],
            ['nom' => 'Diallo', 'prenom' => 'Mariama', 'password' => 'Enseignant@1234',
             'role' => 'enseignant', 'email_verified_at' => now()]
        );
        if (!$ens3User->enseignant) {
            Enseignant::create(['user_id' => $ens3User->id, 'grade' => 'Maître assistante', 'specialite' => 'Génie Civil']);
        }

        // ── Étudiants supplémentaires ────────────────────────────────────────
        $etu1User = User::firstOrCreate(['email' => 'etudiant@bibnum.com']);
        $etu1 = $etu1User->etudiant;

        $etu2User = User::firstOrCreate(
            ['email' => 'traore@bibnum.com'],
            ['nom' => 'Traoré', 'prenom' => 'Moussa', 'password' => 'Etudiant@1234',
             'role' => 'etudiant', 'email_verified_at' => now()]
        );
        if (!$etu2User->etudiant) {
            Etudiant::create([
                'user_id'   => $etu2User->id,
                'filiere_id' => $filieres['Génie Informatique']->id,
                'matricule' => 'ETU-2024-002',
                'annee_promotion' => 2024,
            ]);
        }
        $etu2 = $etu2User->refresh()->etudiant;

        $etu3User = User::firstOrCreate(
            ['email' => 'barry@bibnum.com'],
            ['nom' => 'Barry', 'prenom' => 'Fatoumata', 'password' => 'Etudiant@1234',
             'role' => 'etudiant', 'email_verified_at' => now()]
        );
        if (!$etu3User->etudiant) {
            Etudiant::create([
                'user_id'   => $etu3User->id,
                'filiere_id' => $filieres['Gestion des Entreprises']->id,
                'matricule' => 'ETU-2024-003',
                'annee_promotion' => 2024,
            ]);
        }
        $etu3 = $etu3User->refresh()->etudiant;

        $ens1Ens = $ens1->enseignant;
        $ens2    = $ens2User->refresh()->enseignant;
        $ens3    = $ens3User->refresh()->enseignant;

        $adminUser = User::where('role', 'administrateur')->first();

        // ── Mots-clés ────────────────────────────────────────────────────────
        $mcs = collect([
            'intelligence artificielle', 'apprentissage automatique', 'réseaux de neurones',
            'cybersécurité', 'cloud computing', 'base de données', 'développement web',
            'génie logiciel', 'algorithme', 'optimisation', 'gestion de projet',
            'finance', 'comptabilité', 'marketing digital',
        ])->mapWithKeys(fn ($lib) => [
            $lib => MotCle::firstOrCreate(['libelle' => $lib])
        ]);

        // ── Mémoires ─────────────────────────────────────────────────────────

        // 1. PUBLIÉ — score 100 — avec jury + validation
        $m1 = Memoire::firstOrCreate(
            ['titre' => 'Détection d\'intrusions réseau par apprentissage automatique'],
            [
                'resume'      => 'Ce mémoire propose une approche basée sur les réseaux de neurones convolutifs pour détecter les intrusions dans les systèmes d\'information. Nous avons évalué plusieurs algorithmes sur le dataset NSL-KDD et obtenu un taux de détection de 98,4% avec un faible taux de faux positifs.',
                'annee'       => 2024,
                'langue'      => 'Français',
                'statut'      => 'publie',
                'visibilite'  => 'public',
                'fichier_pdf' => 'demo_memoire.pdf',
                'date_depot'  => now()->subDays(45),
                'date_validation' => now()->subDays(30),
                'etudiant_id' => $etu1->id,
                'enseignant_id' => $ens1Ens->id,
                'filiere_id'  => $filieres['Génie Informatique']->id,
            ]
        );
        $m1->motsCles()->syncWithoutDetaching([$mcs['cybersécurité']->id, $mcs['apprentissage automatique']->id, $mcs['réseaux de neurones']->id]);
        $this->makeConformite($m1, true, true, true, true, 0.15, 100, 'pre_valide');
        $this->makeValidation($m1, $adminUser, 'approuve', 'Excellent travail, publication approuvée.');
        $this->makeVersion($m1, 1);
        $m1->jury()->syncWithoutDetaching([
            $ens2->id => ['role_jury' => 'president'],
            $ens3->id => ['role_jury' => 'rapporteur'],
        ]);

        // 2. PUBLIÉ — second mémoire pour la bibliothèque
        $m2 = Memoire::firstOrCreate(
            ['titre' => 'Optimisation des performances des bases de données distribuées'],
            [
                'resume'      => 'Étude comparative des systèmes de gestion de bases de données distribuées (Cassandra, MongoDB, CockroachDB). Analyse des performances en termes de latence, débit et cohérence selon le théorème CAP.',
                'annee'       => 2024,
                'langue'      => 'Français',
                'statut'      => 'publie',
                'visibilite'  => 'public',
                'fichier_pdf' => 'demo_memoire.pdf',
                'date_depot'  => now()->subDays(60),
                'date_validation' => now()->subDays(40),
                'etudiant_id' => $etu2->id,
                'enseignant_id' => $ens2->id,
                'filiere_id'  => $filieres['Génie Informatique']->id,
            ]
        );
        $m2->motsCles()->syncWithoutDetaching([$mcs['base de données']->id, $mcs['optimisation']->id, $mcs['cloud computing']->id]);
        $this->makeConformite($m2, true, true, true, true, 0.22, 100, 'pre_valide');
        $this->makeValidation($m2, $adminUser, 'approuve', 'Travail rigoureux et bien documenté.');
        $this->makeVersion($m2, 1);

        // 3. PRÉ-VALIDÉ — score 85
        $m3 = Memoire::firstOrCreate(
            ['titre' => 'Conception d\'une architecture microservices pour une plateforme e-commerce'],
            [
                'resume'      => 'Ce projet propose une migration d\'une architecture monolithique vers une architecture microservices pour améliorer la scalabilité et la maintenabilité d\'une plateforme e-commerce. Les technologies Docker, Kubernetes et API Gateway sont utilisées.',
                'annee'       => 2024,
                'langue'      => 'Français',
                'statut'      => 'pre_valide',
                'visibilite'  => 'public',
                'fichier_pdf' => 'demo_memoire.pdf',
                'date_depot'  => now()->subDays(10),
                'etudiant_id' => $etu1->id,
                'enseignant_id' => $ens2->id,
                'filiere_id'  => $filieres['Génie Informatique']->id,
            ]
        );
        $m3->motsCles()->syncWithoutDetaching([$mcs['développement web']->id, $mcs['génie logiciel']->id, $mcs['cloud computing']->id]);
        $this->makeConformite($m3, true, true, true, true, 0.30, 85, 'pre_valide');
        $this->makeVersion($m3, 1);

        // 4. EN ATTENTE ADMIN — score 65
        $m4 = Memoire::firstOrCreate(
            ['titre' => 'Analyse de l\'impact du marketing digital sur les PME en Afrique'],
            [
                'resume'      => 'Cette étude examine l\'adoption des outils de marketing digital (réseaux sociaux, SEO, email marketing) par les petites et moyennes entreprises africaines et mesure leur impact sur la croissance du chiffre d\'affaires.',
                'annee'       => 2024,
                'langue'      => 'Français',
                'statut'      => 'en_attente',
                'visibilite'  => 'public',
                'fichier_pdf' => 'demo_memoire.pdf',
                'date_depot'  => now()->subDays(5),
                'etudiant_id' => $etu3->id,
                'enseignant_id' => $ens3->id,
                'filiere_id'  => $filieres['Gestion des Entreprises']->id,
            ]
        );
        $m4->motsCles()->syncWithoutDetaching([$mcs['marketing digital']->id, $mcs['gestion de projet']->id]);
        $this->makeConformite($m4, true, true, false, true, 0.45, 65, 'en_attente_admin');
        $this->makeVersion($m4, 1);

        // 5. REJETÉ — score 35
        $m5 = Memoire::firstOrCreate(
            ['titre' => 'Mise en place d\'un système ERP pour une entreprise de négoce'],
            [
                'resume'      => 'Ce mémoire porte sur l\'implémentation d\'un système ERP (Odoo) dans une entreprise de négoce de taille moyenne. L\'objectif est d\'intégrer les processus comptables, logistiques et commerciaux dans une solution unifiée.',
                'annee'       => 2023,
                'langue'      => 'Français',
                'statut'      => 'rejete',
                'visibilite'  => 'public',
                'fichier_pdf' => 'demo_memoire.pdf',
                'date_depot'  => now()->subDays(20),
                'etudiant_id' => $etu1->id,
                'enseignant_id' => $ens1Ens->id,
                'filiere_id'  => $filieres['Gestion des Entreprises']->id,
            ]
        );
        $m5->motsCles()->syncWithoutDetaching([$mcs['gestion de projet']->id, $mcs['comptabilité']->id]);
        $this->makeConformite($m5, true, false, false, false, 0.78, 35, 'rejete');
        $this->makeVersion($m5, 1);

        // ── Notifications ────────────────────────────────────────────────────
        $this->makeNotif($etu1User, 'depot', 'Votre mémoire "Détection d\'intrusions..." a bien été reçu et est en cours de vérification.');
        $this->makeNotif($etu1User, 'pre_valide', 'Votre mémoire "Conception d\'une architecture microservices..." a été pré-validé automatiquement. En attente de confirmation administrative.');
        $this->makeNotif($etu1User, 'valide', 'Votre mémoire "Détection d\'intrusions..." a été publié dans la bibliothèque numérique.', now()->subDays(29));
        $this->makeNotif($etu1User, 'rejete_admin', 'Votre mémoire "Mise en place d\'un système ERP..." a été rejeté. Motif : métadonnées incomplètes et contenu textuel insuffisant.');

        $this->makeNotif($etu2User, 'depot', 'Votre mémoire "Optimisation des performances..." a bien été reçu.');
        $this->makeNotif($etu2User, 'valide', 'Votre mémoire a été publié avec succès.');

        $this->makeNotif($etu3User, 'depot', 'Votre mémoire "Analyse de l\'impact du marketing digital..." est en cours d\'examen manuel.');

        $this->makeNotif($ens1, 'depot', 'L\'étudiant Sophie Martin a déposé un nouveau mémoire que vous encadrez.');
        $this->makeNotif($ens2User, 'depot', 'L\'étudiant Moussa Traoré a déposé un nouveau mémoire que vous encadrez.');

        $this->consultationsDeDemonstration();
        app(Alimentation::class)->executer();
    }

    /**
     * Dix mois de lectures et téléchargements sur les mémoires publiés,
     * tirés avec une graine fixe pour obtenir les mêmes données à chaque
     * installation.
     */
    private function consultationsDeDemonstration(): void
    {
        mt_srand(2024);
        $publies = Memoire::publie()->pluck('id');
        $profils = ['visiteur', 'visiteur', 'visiteur', 'etudiant', 'etudiant', 'enseignant'];
        $lignes = [];

        foreach ($publies as $rang => $memoireId) {
            for ($jour = 300; $jour >= 0; $jour--) {
                $tirages = mt_rand(0, 100) < (40 - $rang * 12 + intdiv(300 - $jour, 20)) ? mt_rand(1, 3) : 0;
                for ($i = 0; $i < $tirages; $i++) {
                    $lignes[] = [
                        'memoire_id' => $memoireId,
                        'user_id'    => null,
                        'type'       => mt_rand(0, 4) === 0 ? 'telechargement' : 'lecture',
                        'profil'     => $profils[array_rand($profils)],
                        'created_at' => now()->subDays($jour)->setTime(mt_rand(8, 22), mt_rand(0, 59)),
                    ];
                }
            }
        }

        foreach (array_chunk($lignes, 500) as $paquet) {
            DB::table('consultations')->insert($paquet);
        }
    }

    private function makeConformite(Memoire $m, bool $pdf, bool $texte, bool $meta, bool $filiere, float $sim, int $score, string $decision): void
    {
        ConformiteRapport::firstOrCreate(
            ['memoire_id' => $m->id],
            [
                'score_total'          => $score,
                'pdf_valide'           => $pdf,
                'pdf_contient_texte'   => $texte,
                'metadonnees_completes'=> $meta,
                'filiere_coherente'    => $filiere,
                'score_similarite'     => $sim,
                'titre_similaire'      => $sim >= 0.7,
                'details'              => ['checked_at' => now()->toIso8601String()],
                'decision_auto'        => $decision,
                'motifs_rejet'         => $score < 50 ? ['Contenu textuel insuffisant', 'Métadonnées incomplètes'] : null,
                'traite_le'            => now(),
            ]
        );
    }

    private function makeValidation(Memoire $m, User $admin, string $decision, string $commentaire): void
    {
        Validation::firstOrCreate(
            ['memoire_id' => $m->id],
            [
                'user_id'      => $admin->id,
                'decision'     => $decision,
                'commentaire'  => $commentaire,
                'date_decision'=> now()->subDays(rand(5, 15)),
            ]
        );
    }

    private function makeVersion(Memoire $m, int $numero): void
    {
        Version::firstOrCreate(
            ['memoire_id' => $m->id, 'numero' => $numero],
            [
                'fichier_pdf' => 'demo_memoire.pdf',
                'date_maj'    => now()->subDays(rand(1, 10)),
                'commentaire' => $numero === 1 ? 'Dépôt initial' : 'Version corrigée suite aux remarques',
            ]
        );
    }

    private function makeNotif(User $user, string $type, string $message, ?\Carbon\Carbon $at = null): void
    {
        DB::table('notifications')->insert([
            'id'              => \Illuminate\Support\Str::uuid(),
            'type'            => 'App\\Notifications\\MemoireNotification',
            'notifiable_type' => User::class,
            'notifiable_id'   => $user->id,
            'data'            => json_encode(['type' => $type, 'message' => $message]),
            'read_at'         => null,
            'created_at'      => $at ?? now()->subMinutes(rand(5, 1440)),
            'updated_at'      => now(),
        ]);
    }

    /**
     * PDF minimal mais conforme (texte sélectionnable, table xref exacte),
     * pour que la lecture en ligne et la vérification de conformité
     * fonctionnent sur les données de démonstration.
     */
    private function pdfDeDemonstration(): string
    {
        $pages = [
            ['Memoire de demonstration', 'Bibliotheque numerique BibNum', '', 'Ce document sert aux donnees de demonstration.'],
            ['Introduction', '', 'La gestion des memoires academiques souffre de la dispersion', 'des fichiers et de l\'absence de circuit de validation.'],
            ['Conclusion', '', 'Un depot unique, verifie et indexe facilite la consultation', 'des travaux par les promotions suivantes.'],
        ];

        $objets = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            3 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
        ];
        $kids = [];
        $numero = 4;
        foreach ($pages as $lignes) {
            $flux = "BT /F1 18 Tf 72 760 Td 22 TL\n";
            foreach ($lignes as $ligne) {
                $flux .= '(' . addcslashes($ligne, '()\\') . ") '\n";
            }
            $flux .= 'ET';
            $objets[$numero] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] '
                . '/Resources << /Font << /F1 3 0 R >> >> /Contents ' . ($numero + 1) . ' 0 R >>';
            $objets[$numero + 1] = '<< /Length ' . strlen($flux) . " >>\nstream\n$flux\nendstream";
            $kids[] = "$numero 0 R";
            $numero += 2;
        }
        $objets[2] = '<< /Type /Pages /Kids [' . implode(' ', $kids) . '] /Count ' . count($kids) . ' >>';
        ksort($objets);

        $pdf = "%PDF-1.4\n";
        $positions = [];
        foreach ($objets as $id => $contenu) {
            $positions[$id] = strlen($pdf);
            $pdf .= "$id 0 obj\n$contenu\nendobj\n";
        }
        $xref = strlen($pdf);
        $pdf .= 'xref' . "\n0 " . (count($objets) + 1) . "\n0000000000 65535 f \n";
        foreach ($positions as $position) {
            $pdf .= sprintf("%010d 00000 n \n", $position);
        }

        return $pdf . 'trailer' . "\n<< /Size " . (count($objets) + 1) . " /Root 1 0 R >>\nstartxref\n$xref\n%%EOF\n";
    }
}
