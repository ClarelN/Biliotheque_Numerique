<?php

namespace App\Console\Commands;

use App\Models\ConformiteRapport;
use App\Models\Memoire;
use App\Models\User;
use App\Models\Validation;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;

class EnvoyerRapportHebdomadaire extends Command
{
    protected $signature   = 'memoires:rapport-hebdomadaire';
    protected $description = 'Envoie un rapport hebdomadaire aux administrateurs';

    public function handle(): int
    {
        $debut = Carbon::now()->startOfWeek()->subWeek();
        $fin   = Carbon::now()->startOfWeek();

        $stats = [
            'depots'          => Memoire::whereBetween('date_depot', [$debut, $fin])->count(),
            'validations'     => Validation::where('decision', 'approuve')
                ->whereBetween('created_at', [$debut, $fin])->count(),
            'rejets'          => Validation::where('decision', 'rejete')
                ->whereBetween('created_at', [$debut, $fin])->count(),
            'rejets_auto'     => ConformiteRapport::where('decision_auto', 'rejete')
                ->whereBetween('traite_le', [$debut, $fin])->count(),
            'score_moyen'     => round(
                ConformiteRapport::whereBetween('traite_le', [$debut, $fin])->avg('score_total') ?? 0,
                1
            ),
        ];

        $admins = User::where('role', 'administrateur')->get();

        foreach ($admins as $admin) {
            Mail::to($admin->email)->send(new \App\Mail\RapportHebdomadaireMail($stats, $admin));
        }

        $this->info('Rapport hebdomadaire envoyé à ' . $admins->count() . ' administrateur(s).');

        return self::SUCCESS;
    }
}
