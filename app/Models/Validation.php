<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Validation extends Model
{
    protected $fillable = [
        'memoire_id',
        'user_id',
        'decision',
        'commentaire',
        'date_decision',
    ];

    protected function casts(): array
    {
        return [
            'date_decision' => 'date',
        ];
    }

    public function memoire()
    {
        return $this->belongsTo(Memoire::class);
    }

    public function administrateur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
