<?php

namespace App\Console\Commands;

use App\Services\GoatCardImporter;
use Illuminate\Console\Command;
use Throwable;

class SyncGoatCards extends Command
{
    protected $signature = 'goat:sync';
    protected $description = 'Sincroniza exclusivamente o card pool do formato GOAT.';

    public function handle(GoatCardImporter $importer): int
    {
        try {
            $count = $importer->sync();
            $this->info("{$count} cartas GOAT sincronizadas com sucesso.");
            return self::SUCCESS;
        } catch (Throwable $exception) {
            report($exception);
            $this->error('Sincronização cancelada: '.$exception->getMessage());
            return self::FAILURE;
        }
    }
}
