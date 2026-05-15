<?php

namespace App\Services\Locations;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;

class CountryStateCityClient
{
    private string $baseUrl;

    private string $apiKey;

    public function __construct()
    {
        $this->baseUrl = rtrim((string) config('services.country_state_city.base_url'), '/');
        $this->apiKey = (string) config('services.country_state_city.api_key');
    }

    public function states(string $countryCode): array
    {
        $response = Http::withHeaders([
            'X-CSCAPI-KEY' => $this->apiKey,
        ])->acceptJson()->get("{$this->baseUrl}/countries/{$countryCode}/states");

        $response->throw();

        return $response->json() ?? [];
    }

    public function districts(string $countryCode, string $stateIso2): array
    {
        $response = Http::withHeaders([
            'X-CSCAPI-KEY' => $this->apiKey,
        ])->acceptJson()->get("{$this->baseUrl}/countries/{$countryCode}/states/{$stateIso2}/cities");

        $response->throw();

        $rows = $response->json() ?? [];

        return array_map(function (array $row): array {
            return [
                'id' => (string) Arr::get($row, 'id'),
                'name' => (string) Arr::get($row, 'name'),
            ];
        }, $rows);
    }
}
