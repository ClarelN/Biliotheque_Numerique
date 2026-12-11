<?php

namespace App\Console\Commands;

use App\Entrepot\Alimentation;
use Illuminate\Console\Command;

class AlimenterEntrepot extends Command
{
    protected $signature = 'entrepot:alimenter';

    protected $description = "Reconstruit l'entrepôt en étoile (dimensions et faits) depuis la base applicative";

    public function handle(Alimentation $alimentation): int
    {
        $rapport = $alimentation->executer();

        $this->info(sprintf(
            'Entrepôt rechargé en %d ms : %d dépôt(s), %d ligne(s) de consultations.',
            $rapport->dureeMs,
            $rapport->lignesDepots,
            $rapport->lignesConsultations,
        ));

        return self::SUCCESS;
    }
}
