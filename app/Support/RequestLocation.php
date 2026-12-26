<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RequestLocation
{
    public function isPublicIp(?string $ip): bool
    {
        return $ip !== null
            && filter_var(
                $ip,
                FILTER_VALIDATE_IP,
                FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE,
            ) !== false;
    }

    public function lookup(?string $ip): array
    {
        if (! $this->isPublicIp($ip)) {
            return ['geo_status' => 'private_or_reserved'];
        }

        if (! config('geoip.enabled')) {
            return ['geo_status' => 'disabled'];
        }

        $cacheKey = 'request-location:'.hash('sha256', $ip);

        return Cache::remember($cacheKey, now()->addDays(7), function () use ($ip) {
            try {
                $response = Http::acceptJson()
                    ->connectTimeout(2)
                    ->timeout(4)
                    ->get(rtrim((string) config('geoip.endpoint'), '/').'/'.rawurlencode($ip));

                if (! $response->successful() || ! $response->json('success')) {
                    Log::channel('security')->warning('geoip.lookup.failed', [
                        'event' => 'geoip.lookup.failed',
                        'ip_address' => $ip,
                        'http_status' => $response->status(),
                    ]);

                    return ['geo_status' => 'lookup_failed'];
                }

                $latitude = $response->json('latitude');
                $longitude = $response->json('longitude');
                if (! is_numeric($latitude) || ! is_numeric($longitude)
                    || (float) $latitude < -90 || (float) $latitude > 90
                    || (float) $longitude < -180 || (float) $longitude > 180) {
                    return ['geo_status' => 'coordinates_unavailable'];
                }

                return [
                    'city' => $this->cleanLabel($response->json('city')),
                    'region' => $this->cleanLabel($response->json('region')),
                    'country' => $this->cleanLabel($response->json('country')),
                    'country_code' => strtoupper((string) $response->json('country_code')) ?: null,
                    'latitude' => (float) $latitude,
                    'longitude' => (float) $longitude,
                    'geo_status' => 'located',
                ];
            } catch (\Illuminate\Http\Client\ConnectionException $exception) {
                Log::channel('security')->warning('geoip.lookup.unavailable', [
                    'event' => 'geoip.lookup.unavailable',
                    'ip_address' => $ip,
                    'exception' => $exception::class,
                ]);

                return ['geo_status' => 'lookup_unavailable'];
            }
        });
    }

    private function cleanLabel(mixed $value): ?string
    {
        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        return mb_substr(trim($value), 0, 120);
    }
}
