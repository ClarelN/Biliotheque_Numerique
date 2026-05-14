<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MotCle extends Model
{
    protected $table = 'mots_cles';

    protected $fillable = ['libelle'];

    public function memoires()
    {
        return $this->belongsToMany(Memoire::class, 'memoire_mot_cle');
    }
}
