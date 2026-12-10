<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Filiere extends Model
{
    protected $fillable = ['nom', 'description'];

    public function etudiants()
    {
        return $this->hasMany(Etudiant::class);
    }

    public function memoires()
    {
        return $this->hasMany(Memoire::class);
    }

    /**
     * Sigle de classement, formé des initiales des mots significatifs :
     * « Génie Logiciel » donne GL, « Réseaux et Télécommunications » RT.
     */
    protected function sigle(): Attribute
    {
        return Attribute::get(function (): string {
            $mots = preg_split('/[\s\-\']+/u', Str::ascii((string) $this->nom), -1, PREG_SPLIT_NO_EMPTY);
            $significatifs = array_filter($mots, fn (string $mot) => mb_strlen($mot) > 3 || ctype_upper($mot));

            return strtoupper(implode('', array_map(
                fn (string $mot) => $mot[0],
                $significatifs ?: $mots,
            ))) ?: 'GEN';
        });
    }
}
