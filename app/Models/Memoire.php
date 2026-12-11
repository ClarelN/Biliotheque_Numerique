<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class Memoire extends Model
{
    use Searchable;

    protected $table = 'memoires';

    const STATUT_EN_ATTENTE = 'en_attente';
    const STATUT_PRE_VALIDE = 'pre_valide';
    const STATUT_VALIDE     = 'valide';
    const STATUT_REJETE     = 'rejete';
    const STATUT_PUBLIE     = 'publie';

    const VISIBILITE_PUBLIC    = 'public';
    const VISIBILITE_PRIVE     = 'prive';
    const VISIBILITE_RESTREINT = 'restreint';

    protected $fillable = [
        'titre',
        'resume',
        'annee',
        'langue',
        'statut',
        'visibilite',
        'fichier_pdf',
        'date_depot',
        'date_validation',
        'etudiant_id',
        'enseignant_id',
        'filiere_id',
    ];

    protected function casts(): array
    {
        return [
            'date_depot'      => 'date',
            'date_validation' => 'date',
        ];
    }

    /**
     * Cote de rangement affichée sur les fiches, ex. « MEM GL 2024/007 ».
     */
    protected function cote(): Attribute
    {
        return Attribute::get(fn (): string => sprintf(
            'MEM %s %s/%03d',
            $this->filiere?->sigle ?? 'GEN',
            $this->annee,
            $this->id,
        ));
    }

    public function consultations()
    {
        return $this->hasMany(Consultation::class);
    }

    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class);
    }

    public function encadreur()
    {
        return $this->belongsTo(Enseignant::class, 'enseignant_id');
    }

    public function filiere()
    {
        return $this->belongsTo(Filiere::class);
    }

    public function motsCles()
    {
        return $this->belongsToMany(MotCle::class, 'memoire_mot_cle');
    }

    public function versions()
    {
        return $this->hasMany(Version::class);
    }

    public function derniereVersion()
    {
        return $this->hasOne(Version::class)->latestOfMany('numero');
    }

    public function validation()
    {
        return $this->hasOne(Validation::class);
    }

    public function conformiteRapport()
    {
        return $this->hasOne(ConformiteRapport::class);
    }

    public function jury()
    {
        return $this->belongsToMany(Enseignant::class, 'jury', 'memoire_id', 'enseignant_id')
            ->using(Jury::class)
            ->withPivot('role_jury');
    }

    public function scopePublie($query)
    {
        return $query->where('statut', self::STATUT_PUBLIE);
    }

    public function scopeEnAttente($query)
    {
        return $query->where('statut', self::STATUT_EN_ATTENTE);
    }

    /**
     * Dépôts qui attendent la décision de l'administration : ceux que la
     * vérification automatique a pré-validés et ceux qu'elle lui a renvoyés.
     */
    public function scopeADecider($query)
    {
        return $query->whereIn('statut', [self::STATUT_EN_ATTENTE, self::STATUT_PRE_VALIDE]);
    }

    public function estADecider(): bool
    {
        return in_array($this->statut, [self::STATUT_EN_ATTENTE, self::STATUT_PRE_VALIDE], true);
    }

    public function scopePreValide($query)
    {
        return $query->where('statut', self::STATUT_PRE_VALIDE);
    }

    public function scopeDeFiliere($query, int $filiereId)
    {
        return $query->where('filiere_id', $filiereId);
    }

    public function scopeDeAnnee($query, int $annee)
    {
        return $query->where('annee', $annee);
    }

    public function scopeVisiblePar($query, ?User $user = null)
    {
        if ($user && $user->isAdministrateur()) {
            return $query;
        }

        if ($user && $user->isEtudiant()) {
            return $query->where(function ($q) use ($user) {
                $q->where('visibilite', self::VISIBILITE_PUBLIC)
                    ->orWhere('visibilite', self::VISIBILITE_RESTREINT)
                    ->orWhere(function ($q2) use ($user) {
                        $q2->where('visibilite', self::VISIBILITE_PRIVE)
                            ->whereHas('etudiant', fn ($e) => $e->where('user_id', $user->id));
                    });
            });
        }

        if ($user && $user->isEnseignant()) {
            return $query->where(function ($q) use ($user) {
                $q->where('visibilite', self::VISIBILITE_PUBLIC)
                    ->orWhere('visibilite', self::VISIBILITE_RESTREINT)
                    ->orWhere(function ($q2) use ($user) {
                        $q2->where('visibilite', self::VISIBILITE_PRIVE)
                            ->whereHas('encadreur', fn ($e) => $e->where('user_id', $user->id));
                    });
            });
        }

        return $query->where('visibilite', self::VISIBILITE_PUBLIC);
    }

    /**
     * Document indexé : titre, résumé, auteur, encadreur et mots-clés, sans
     * accents ni majuscules, pour que « reseau » trouve « Réseaux ».
     * Les recherches passent par Memoire::rechercher(), qui replie la
     * requête de la même façon.
     */
    public function toSearchableArray(): array
    {
        $this->loadMissing(['etudiant.user', 'encadreur.user', 'motsCles']);

        return array_map([self::class, 'replier'], [
            'id'        => (string) $this->id,
            'titre'     => $this->titre,
            'resume'    => $this->resume,
            'auteur'    => trim($this->etudiant?->user?->prenom . ' ' . $this->etudiant?->user?->nom),
            'encadreur' => trim($this->encadreur?->user?->prenom . ' ' . $this->encadreur?->user?->nom),
            'mots_cles' => $this->motsCles->pluck('libelle')->join(' '),
            'annee'     => (string) $this->annee,
        ]);
    }

    protected function makeAllSearchableUsing($query)
    {
        return $query->with(['etudiant.user', 'encadreur.user', 'motsCles']);
    }

    /** Identifiants des mémoires correspondant à la requête, par pertinence. */
    public static function rechercher(string $requete): array
    {
        return static::search(self::replier($requete))->keys()->all();
    }

    public static function replier(?string $texte): string
    {
        return mb_strtolower(\Illuminate\Support\Str::ascii((string) $texte));
    }

    public function shouldBeSearchable(): bool
    {
        return $this->statut === self::STATUT_PUBLIE;
    }
}
