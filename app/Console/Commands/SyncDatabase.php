<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\DatabaseSyncService;

class SyncDatabase extends Command
{
    protected $signature = 'database:sync';
    protected $description = 'Synchronise la base de données locale avec la base distante';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $syncService = new DatabaseSyncService();
        $syncService->syncData();

        $this->info('Synchronisation terminée.');
    }
}
