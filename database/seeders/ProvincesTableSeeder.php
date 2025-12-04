<?php

namespace Database\Seeders;

use App\Models\Province;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class ProvincesTableSeeder extends Seeder
{
    public function run(): void
    {
        $provinces = $this->fetchProvinces();

        if ($provinces === null) {
            $this->command->error('Failed to fetch provinces from API.');
            return;
        }

        $this->storeProvinces($provinces);

        $this->command->info('Provinces table seeded successfully.');
    }

    private function fetchProvinces(): ?array
    {
        $baseUrl = rtrim(config('ongkir.base_url'), '/'); // https://api.binderbyte.com/v1
    $apiKey  = config('ongkir.api_key');

    $response = Http::get($baseUrl . '/wilayah/provinsi', [
        'api_key' => $apiKey
    ]);

    if ($response->failed()) {
        $this->command->error('API Response Status: ' . $response->status());
        $this->command->error('API Response Body: ' . $response->body());
        return null;
    }

    return $response->json('data'); // BinderByte menaruh provinsi di key 'data'
    }

    private function storeProvinces(array $provinces): void
    {
        $data = collect($provinces)->map(function ($province) {
            return [
                'id' => $province['id'],
                'name' => $province['name'],
            ];
        })->toArray();

        Province::insert($data);
    }
}