<?php

namespace Tests\Unit;

use App\Support\RequestLocation;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RequestLocationTest extends TestCase
{
    public function test_private_and_loopback_addresses_are_never_looked_up(): void
    {
        Http::preventStrayRequests();

        $location = app(RequestLocation::class);

        foreach (['127.0.0.1', '::1', '10.0.0.1', '192.168.1.10', '169.254.0.1'] as $ip) {
            $this->assertFalse($location->isPublicIp($ip));
            $this->assertSame(
                ['geo_status' => 'private_or_reserved'],
                $location->lookup($ip),
            );
        }
    }

    public function test_public_address_is_looked_up_and_cached_as_approximate_location(): void
    {
        Cache::flush();
        Http::fake([
            'ipwho.is/8.8.8.8' => Http::response([
                'success' => true,
                'city' => 'Mountain View',
                'region' => 'California',
                'country' => 'United States',
                'country_code' => 'US',
                'latitude' => 37.386,
                'longitude' => -122.0838,
            ]),
        ]);

        $location = app(RequestLocation::class);
        $first = $location->lookup('8.8.8.8');
        $second = $location->lookup('8.8.8.8');

        $this->assertTrue($location->isPublicIp('8.8.8.8'));
        $this->assertSame('located', $first['geo_status']);
        $this->assertSame('Mountain View', $first['city']);
        $this->assertSame(37.386, $first['latitude']);
        $this->assertSame($first, $second);
        Http::assertSentCount(1);
    }
}
