<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MapService
{
    /**
     * Returns a static map image URL for the given address using OpenStreetMap (free, no API key).
     * Geocoding result is cached for 30 days.
     */
    public static function staticMapUrl(string $address, int $width = 480, int $height = 140, int $zoom = 15): ?string
    {
        $coords = self::geocode($address);

        if (! $coords) {
            return null;
        }

        ['lat' => $lat, 'lon' => $lon] = $coords;

        // Our own endpoint fetches the Wikimedia tile and draws a marker via GD
        return route('map.image', [
            'lat'  => $lat,
            'lon'  => $lon,
            'zoom' => $zoom,
            'w'    => $width,
            'h'    => $height,
        ]);
    }

    /**
     * Geocodes an address via Nominatim (OpenStreetMap). Results cached 30 days.
     */
    public static function geocode(string $address): ?array
    {
        $cacheKey = 'geocode_' . md5(strtolower(trim($address)));

        return Cache::remember($cacheKey, now()->addDays(30), function () use ($address) {
            try {
                $response = Http::withHeaders([
                    'User-Agent' => 'GuapiApp/1.0 (contacto@guapi.app)',
                    'Accept-Language' => 'es',
                ])->timeout(5)->get('https://nominatim.openstreetmap.org/search', [
                    'q'      => $address,
                    'format' => 'json',
                    'limit'  => 1,
                ]);

                $data = $response->json();

                if (! empty($data[0])) {
                    return [
                        'lat' => $data[0]['lat'],
                        'lon' => $data[0]['lon'],
                    ];
                }
            } catch (\Throwable $e) {
                Log::warning("MapService geocoding failed for \"{$address}\": " . $e->getMessage());
            }

            return null;
        });
    }
}
