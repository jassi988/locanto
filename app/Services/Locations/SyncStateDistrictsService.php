<?php

namespace App\Services\Locations;

use App\Models\District;
use App\Models\State;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class SyncStateDistrictsService
{
    public function __construct(private readonly CountryStateCityClient $client)
    {
    }

    public function sync(string $countryCode): array
    {
        $statesCreated = 0;
        $statesUpdated = 0;
        $districtsCreated = 0;
        $districtsUpdated = 0;

        $remoteStates = $this->client->states($countryCode);

        foreach ($remoteStates as $remoteState) {
            $externalId = (string) Arr::get($remoteState, 'id');
            $name = (string) Arr::get($remoteState, 'name');
            $iso2 = (string) Arr::get($remoteState, 'iso2');

            if ($name === '' || $iso2 === '') {
                continue;
            }

            $state = State::query()->where('external_id', $externalId)->first();

            if (! $state) {
                $state = State::query()->where('code', $iso2)->first();
            }

            $payload = [
                'name' => $name,
                'code' => Str::upper($iso2),
                'external_id' => $externalId !== '' ? $externalId : null,
                'is_active' => true,
            ];

            if ($state) {
                $state->update($payload);
                $statesUpdated++;
            } else {
                $state = State::query()->create($payload);
                $statesCreated++;
            }

            $remoteDistricts = $this->client->districts($countryCode, Str::upper($iso2));

            foreach ($remoteDistricts as $remoteDistrict) {
                $districtExternalId = (string) Arr::get($remoteDistrict, 'id');
                $districtName = trim((string) Arr::get($remoteDistrict, 'name'));

                if ($districtName === '') {
                    continue;
                }

                $district = District::query()
                    ->where('state_id', $state->id)
                    ->where(function ($query) use ($districtExternalId, $districtName) {
                        $query->where('external_id', $districtExternalId)
                            ->orWhere('name', $districtName);
                    })
                    ->first();

                $districtPayload = [
                    'state_id' => $state->id,
                    'name' => $districtName,
                    'external_id' => $districtExternalId !== '' ? $districtExternalId : null,
                    'is_active' => true,
                ];

                if ($district) {
                    $district->update($districtPayload);
                    $districtsUpdated++;
                } else {
                    District::query()->create($districtPayload);
                    $districtsCreated++;
                }
            }
        }

        return [
            'states_created' => $statesCreated,
            'states_updated' => $statesUpdated,
            'districts_created' => $districtsCreated,
            'districts_updated' => $districtsUpdated,
        ];
    }
}
