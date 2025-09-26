<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Définir les commandes planifiées.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Ajoute ici ta commande artisan planifiée
        $schedule->command('database:sync')->everyTenMinutes();
    }
}
