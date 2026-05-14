<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enseignant extends Model
{
    protected $fillable = [
        'user_id',
        'grade',
        'specialite',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function memoires()
    {
        return $this->hasMany(Memoire::class, 'enseignant_id');
    }

    public function memoiresJury()
    {
        return $this->belongsToMany(Memoire::class, 'jury', 'enseignant_id', 'memoire_id')
            ->using(Jury::class)
            ->withPivot('role_jury');
    }
}
