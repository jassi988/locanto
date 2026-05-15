<?php

namespace App\Console\Commands;

use App\Services\Locations\SyncStateDistrictsService;
use Illuminate\Console\Command;

class SyncStateDistricts extends Command
{
    protected $signature = 'locations:sync-state-districts {--country=}';

    protected $description = 'Sync states and districts from the CountryStateCity API';

    public function handle(SyncStateDistrictsService $service): int
    {
        $countryCode = strtoupper((string) ($this->option('country') ?: config('services.country_state_city.country_code', 'IN')));

        $this->info("Syncing states and districts for {$countryCode}...");

        $result = $service->sync($countryCode);

        
        $this->table(['Metric', 'Count'], [
            ['States created', $result['states_created']],
            ['States updated', $result['states_updated']],
            ['Districts created', $result['districts_created']],
            ['Districts updated', $result['districts_updated']],
        ]);

        $this->info('Location sync completed.');

        return self::SUCCESS;
    }
}
