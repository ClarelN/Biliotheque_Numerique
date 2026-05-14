<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class Jury extends Pivot
{
    protected $table = 'jury';

    public $timestamps = false;

    protected $fillable = [
        'enseignant_id',
        'memoire_id',
        'role_jury',
    ];

    const ROLE_PRESIDENT   = 'president';
    const ROLE_RAPPORTEUR  = 'rapporteur';
    const ROLE_MEMBRE      = 'membre';

    public function enseignant()
    {
        return $this->belongsTo(Enseignant::class);
    }

    public function memoire()
    {
        return $this->belongsTo(Memoire::class);
    }
}
