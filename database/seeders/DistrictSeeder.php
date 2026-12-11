<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $districtsByCity = [
            '31.71' => [
                ['code' => '31.71.01', 'name' => 'Gambir'],
                ['code' => '31.71.02', 'name' => 'Sawah Besar'],
            ],
            '31.72' => [
                ['code' => '31.72.01', 'name' => 'Penjaringan'],
                ['code' => '31.72.02', 'name' => 'Tanjung Priok'],
            ],
            '31.73' => [
                ['code' => '31.73.01', 'name' => 'Cengkareng'],
                ['code' => '31.73.02', 'name' => 'Grogol Petamburan'],
            ],
            '31.74' => [
                ['code' => '31.74.01', 'name' => 'Tebet'],
                ['code' => '31.74.02', 'name' => 'Setiabudi'],
            ],
            '31.75' => [
                ['code' => '31.75.01', 'name' => 'Matraman'],
                ['code' => '31.75.02', 'name' => 'Pulo Gadung'],
            ],
        ];

        foreach ($districtsByCity as $cityCode => $districts) {
            $city = City::where('code', $cityCode)->firstOrFail();

            foreach ($districts as $district) {
                District::create([
                    'city_id' => $city->id,
                    'code' => $district['code'],
                    'name' => $district['name'],
                ]);
            }
        }
    }
}