<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $province = Province::where('code', 'DKI')->firstOrFail();

        $cities = [
            ['code' => '31.71', 'name' => 'Kota Administrasi Jakarta Pusat'],
            ['code' => '31.72', 'name' => 'Kota Administrasi Jakarta Utara'],
            ['code' => '31.73', 'name' => 'Kota Administrasi Jakarta Barat'],
            ['code' => '31.74', 'name' => 'Kota Administrasi Jakarta Selatan'],
            ['code' => '31.75', 'name' => 'Kota Administrasi Jakarta Timur'],
        ];

        foreach ($cities as $city) {
            City::create([
                'province_id' => $province->id,
                'code' => $city['code'],
                'name' => $city['name'],
            ]);
        }
    }
}