<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;

/**
 * Minimal RajaOngkir (starter) client replacing kavist/rajaongkir, which is
 * PHP 7 only and blocks the Laravel 11 upgrade.
 */
class RajaOngkir
{
    protected static function get(string $path, array $query = []): array
    {
        $response = Http::withHeaders(['key' => (string) env('RAJAONGKIR_API_KEY')])
            ->timeout(20)
            ->get(rtrim(env('RAJAONGKIR_BASE_URL', 'https://api.rajaongkir.com/starter'), '/').'/'.$path, $query);

        return $response->json('rajaongkir.results') ?? [];
    }

    public static function provinsi(): array
    {
        return self::get('province');
    }

    public static function kota(int $provinceId): array
    {
        return self::get('city', ['province' => $provinceId]);
    }

    public static function ongkosKirim(array $params): array
    {
        return self::get('cost', $params);
    }
}
