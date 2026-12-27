<?php

use App\Services\PlatformBookingLinks;
use CodeIgniter\Test\CIUnitTestCase;
use Config\Booking as BookingConfig;

/**
 * @internal
 */
final class PlatformBookingLinksTest extends CIUnitTestCase
{
    private function makeService(): PlatformBookingLinks
    {
        return new PlatformBookingLinks(new BookingConfig());
    }

    private function query(string $url): array
    {
        $query = parse_url($url, PHP_URL_QUERY);
        parse_str((string) $query, $params);

        return $params;
    }

    public function testJakartaGarutTravelokaLinkOpensRouteSearchPage(): void
    {
        $links = $this->makeService()->forSchedule([
            'origin_city'      => 'Jakarta',
            'destination_city' => 'Garut',
            'departure_time'   => '2026-12-21 20:15:00',
        ]);

        $url = $links['traveloka']['url'];

        $this->assertStringStartsWith(
            'https://www.traveloka.com/id-id/bus-and-shuttle/search?',
            $url
        );
        $this->assertStringNotContainsString('/route/jakarta.garut', $url);

        $query = $this->query($url);
        $this->assertSame('a102813.a104524', $query['st']);
        $this->assertSame('CITY_GEO.CITY_GEO', $query['stt']);
        $this->assertSame('Jakarta.Garut', $query['stn']);
        $this->assertSame('21-12-2026.null', $query['dt']);
        $this->assertSame('1', $query['ps']);
        $this->assertSame('BUS', $query['tab']);
        $this->assertSame('SEARCH_FORM', $query['action']);
    }

    public function testStoredTravelokaRoutePageIsUpgradedToRouteSearch(): void
    {
        $links = $this->makeService()->forSchedule(
            [
                'origin_city'      => 'Jakarta',
                'destination_city' => 'Garut',
                'departure_time'   => '2026-12-22 08:00:00',
            ],
            [
                'traveloka' => 'https://www.traveloka.com/id-id/bus-and-shuttle/route/jakarta.garut',
            ]
        );

        $query = $this->query($links['traveloka']['url']);
        $this->assertSame('a102813.a104524', $query['st']);
        $this->assertSame('22-12-2026.null', $query['dt']);
    }

    public function testGenericTravelokaHomepageIsReplacedWithRouteSearch(): void
    {
        $links = $this->makeService()->forSchedule(
            [
                'origin_city'      => 'Jakarta',
                'destination_city' => 'Garut',
                'departure_time'   => '2026-12-21 20:15:00',
            ],
            [
                'traveloka' => 'https://www.traveloka.com/id-id/bus-and-shuttle',
            ]
        );

        $this->assertStringStartsWith(
            'https://www.traveloka.com/id-id/bus-and-shuttle/search?',
            $links['traveloka']['url']
        );
    }

    public function testSurakartaUsesTravelokaSoloLocation(): void
    {
        $links = $this->makeService()->forSchedule([
            'origin_city'      => 'Semarang',
            'destination_city' => 'Surakarta',
            'departure_time'   => '2026-12-21 10:00:00',
        ]);

        $query = $this->query($links['traveloka']['url']);
        $this->assertSame('a106587.a106469', $query['st']);
        $this->assertSame('Semarang.Solo', $query['stn']);
    }

    public function testUnknownCityFallsBackToRoutePageOrStoredLink(): void
    {
        $service = $this->makeService();

        $links = $service->forSchedule([
            'origin_city'      => 'Cikarang',
            'destination_city' => 'Bandung',
            'departure_time'   => '2026-12-21 09:00:00',
        ], [
            'traveloka' => 'https://www.traveloka.com/id-id/bus-and-shuttle/route/cikarang.bandung',
        ]);
        $this->assertSame(
            'https://www.traveloka.com/id-id/bus-and-shuttle/route/cikarang.bandung',
            $links['traveloka']['url']
        );

        $links = $service->forSchedule([
            'origin_city'      => 'Kota Baru',
            'destination_city' => 'Kota Lama',
            'departure_time'   => '2026-12-21 09:00:00',
        ]);
        $this->assertSame(
            'https://www.traveloka.com/id-id/bus-and-shuttle/route/kota-baru.kota-lama',
            $links['traveloka']['url']
        );
    }

    public function testAllPlatformsAreReturnedAndStoredSpecificLinkIsHonored(): void
    {
        $links = $this->makeService()->forSchedule(
            [
                'origin_city'      => 'Jakarta',
                'destination_city' => 'Garut',
                'departure_time'   => '2026-12-21 20:15:00',
            ],
            [
                'redbus' => 'https://www.redbus.id/bus-tickets/jakarta-garut',
            ]
        );

        $this->assertSame(['redbus', 'traveloka', 'tiket'], array_keys($links));
        $this->assertSame('redBus', $links['redbus']['label']);
        $this->assertSame('https://www.redbus.id/bus-tickets/jakarta-garut', $links['redbus']['url']);
        $this->assertSame('btn-redbus', $links['redbus']['class']);
        $this->assertSame('Traveloka', $links['traveloka']['label']);
        $this->assertSame('btn-traveloka', $links['traveloka']['class']);
        $this->assertSame('tiket.com', $links['tiket']['label']);
        $this->assertSame('btn-tiket', $links['tiket']['class']);
    }
}
