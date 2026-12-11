<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConformiteRapport extends Model
{
    protected $table = 'conformite_rapports';

    protected $fillable = [
        'memoire_id',
        'score_total',
        'pdf_valide',
        'pdf_contient_texte',
        'metadonnees_completes',
        'filiere_coherente',
        'score_similarite',
        'titre_similaire',
        'details',
        'decision_auto',
        'motifs_rejet',
        'traite_le',
    ];

    protected function casts(): array
    {
        return [
            'details' => 'array',
            'motifs_rejet' => 'array',
            'traite_le' => 'datetime',
        ];
    }

    public function memoire()
    {
        return $this->belongsTo(Memoire::class);
    }

    public function getScorePdfAttribute(): int
    {
        return $this->pdf_valide ? 20 : 0;
    }

    public function getScoreTexteAttribute(): int
    {
        return $this->pdf_contient_texte ? 20 : 0;
    }

    public function getScoreMetadonneesAttribute(): int
    {
        return $this->metadonnees_completes ? 20 : 0;
    }

    public function getScoreFiliationAttribute(): int
    {
        return $this->filiere_coherente ? 20 : 0;
    }

    public function getScoreSimilariteScoreAttribute(): int
    {
        return $this->score_similarite < 0.7 ? 20 : 0;
    }

    public function getScoreClasseAttribute(): string
    {
        if ($this->score_total >= 80) {
            return 'success';
        }
        if ($this->score_total >= 50) {
            return 'warning';
        }

        return 'danger';
    }
}
