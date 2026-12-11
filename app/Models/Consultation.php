<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Consultation extends Model
{
    public const LECTURE = 'lecture';
    public const TELECHARGEMENT = 'telechargement';

    public const UPDATED_AT = null;

    protected $fillable = ['memoire_id', 'user_id', 'type', 'profil'];

    /**
     * Trace une lecture ou un téléchargement. Le profil est figé au moment
     * de la consultation : un compte qui change de rôle ne réécrit pas
     * l'historique.
     */
    public static function noter(Memoire $memoire, string $type, ?User $user = null): self
    {
        return static::create([
            'memoire_id' => $memoire->id,
            'user_id'    => $user?->id,
            'type'       => $type,
            'profil'     => $user?->role ?? 'visiteur',
        ]);
    }

    public function memoire(): BelongsTo
    {
        return $this->belongsTo(Memoire::class);
    }
}
