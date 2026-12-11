<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('memoires:traiter-en-attente')->dailyAt('01:00');
Schedule::command('entrepot:alimenter')->dailyAt('02:00');
Schedule::command('memoires:rapport-hebdomadaire')->weeklyOn(1, '08:00');
Schedule::command('queue:work --stop-when-empty')->everyMinute()->withoutOverlapping();
