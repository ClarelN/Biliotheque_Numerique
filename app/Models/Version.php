<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Version extends Model
{
    protected $fillable = [
        'memoire_id',
        'numero',
        'fichier_pdf',
        'date_maj',
        'commentaire',
    ];

    protected function casts(): array
    {
        return [
            'date_maj' => 'date',
        ];
    }

    public function memoire()
    {
        return $this->belongsTo(Memoire::class);
    }
}
