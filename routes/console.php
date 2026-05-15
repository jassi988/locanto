<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('locations:sync {--country=}', function () {
    $country = strtoupper((string) ($this->option('country') ?: config('services.country_state_city.country_code', 'IN')));

    $this->call('locations:sync-state-districts', [
        '--country' => $country,
    ]);
})->purpose('Alias for syncing states and districts from CountryStateCity API');
