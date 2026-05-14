<?php

namespace App\Console\Commands;

use App\Jobs\VerifierConformiteMemoireJob;
use App\Models\Memoire;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class TraiterMemoiresEnAttente extends Command
{
    protected $signature   = 'memoires:traiter-en-attente';
    protected $description = 'Relance la vérification des mémoires bloqués depuis plus de 48h';

    public function handle(): int
    {
        $memoires = Memoire::enAttente()
            ->where('created_at', '<', now()->subHours(48))
            ->get();

        $memoires->each(fn ($memoire) => VerifierConformiteMemoireJob::dispatch($memoire));

        $count = $memoires->count();
        Log::info("TraiterMemoiresEnAttente : {$count} mémoire(s) retraité(s).");
        $this->info("{$count} mémoire(s) relancé(s) en vérification.");

        return self::SUCCESS;
    }
}
