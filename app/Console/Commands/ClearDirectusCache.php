<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class ClearDirectusCache extends Command
{
    protected $signature = 'directus:clear-cache';
    protected $description = 'Clear cached Directus responses.';

    public function handle(): int
    {
        Cache::flush();
        $this->info('Directus cache cleared.');

        return self::SUCCESS;
    }
}
