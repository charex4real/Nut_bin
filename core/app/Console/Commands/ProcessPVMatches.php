<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\PVMatchingService;

class ProcessPVMatches extends Command
{
    protected $signature = 'pv:process-matches';
    protected $description = 'Process daily PV matches for users';

    public function handle(PVMatchingService $matchingService)
    {
        $this->info('Starting PV matching process...');
        
        $processed = $matchingService->processDailyMatches();
        
        $this->info("Successfully processed {$processed} matches.");
        
        return Command::SUCCESS;
    }
}