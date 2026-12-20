<?php

use App\Services\RobotsTxt;
use App\Services\TravelokaScraper;
use CodeIgniter\Test\CIUnitTestCase;
use Config\Scrape as ScrapeConfig;

/**
 * @internal
 */
final class TravelokaScraperTest extends CIUnitTestCase
{
    private function makeScraper(): TravelokaScraper
    {
        return new TravelokaScraper(new ScrapeConfig(), 0.0);
    }

    public function testParseRoutePageExtractsSchedulesAndOperators(): void
    {
        $html = <<<'HTML'
<!DOCTYPE html>
<html lang="id-id"><head><meta charset="utf-8"></head><body>
<section aria-label="Schedule table">
  <div role="button">Min, 20 Des 2026</div>
  <div role="button">Sen, 21 Des 2026</div>
  <table>
    <thead>
      <tr>
        <th title="Operator">Operator</th>
        <th title="Berangkat">Berangkat</th>
        <th title="Tiba">Tiba</th>
        <th title="Titik naik">Titik naik</th>
        <th title="Titik turun">Titik turun</th>
        <th title="Harga">Harga</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>Sinar Jaya Shuttle</td><td>19:00</td><td>22:15</td>
        <td>Cibubur</td><td>Pasteur</td><td>Rp 105.000</td><td>Lihat tiket</td>
      </tr>
      <tr>
        <td>DAMRI</td><td>23:30</td><td>06:00+1 hari</td>
        <td>CGK</td><td>Kebon Kawung</td><td>Rp 175.000</td><td>Lihat tiket</td>
      </tr>
    </tbody>
  </table>
</section>
<section aria-label="Provider partners">
  <a aria-label="Sinar Jaya" href="https://www.traveloka.com/id-id/bus-and-shuttle/provider/pt-sinar-jaya-group">Sinar Jaya</a>
  <a aria-label="DAMRI" href="https://www.traveloka.com/id-id/bus-and-shuttle/provider/damri">DAMRI</a>
</section>
</body></html>
HTML;

        $parsed = $this->makeScraper()->parseRoutePage(
            $html,
            'https://www.traveloka.com/id-id/bus-and-shuttle/route/jakarta.bandung'
        );

        $this->assertSame('jakarta.bandung', $parsed['slug']);
        $this->assertSame('Jakarta', $parsed['origin']);
        $this->assertSame('Bandung', $parsed['destination']);
        $this->assertSame('2026-12-20', $parsed['date']);
        $this->assertSame(['Sinar Jaya', 'DAMRI'], $parsed['operators']);
        $this->assertCount(2, $parsed['rows']);

        $first = $parsed['rows'][0];
        $this->assertSame('Sinar Jaya Shuttle', $first['operator_name']);
        $this->assertSame('2026-12-20 19:00:00', $first['departure_at']);
        $this->assertSame('2026-12-20 22:15:00', $first['arrival_at']);
        $this->assertSame('Rp 105.000', $first['price']);
        $this->assertSame('traveloka', $first['platform_code']);
        $this->assertSame('3 jam 15 menit', $first['duration']);

        $second = $parsed['rows'][1];
        $this->assertSame('DAMRI', $second['operator_name']);
        $this->assertSame('2026-12-20 23:30:00', $second['departure_at']);
        $this->assertSame('2026-12-21 06:00:00', $second['arrival_at']);
        $this->assertSame('6 jam 30 menit', $second['duration']);
    }

    public function testParseDateAndTimeHelpers(): void
    {
        $scraper = $this->makeScraper();

        $this->assertSame('2026-12-20', $scraper->parseScheduleDate('Min, 20 Des 2026'));
        $this->assertSame('2026-08-17', $scraper->parseScheduleDate('Sen, 17 Agu 2026'));
        $this->assertNull($scraper->parseScheduleDate('bukan tanggal'));

        $this->assertSame(
            ['time' => '04:00:00', 'day_offset' => 1],
            $scraper->parseTime('04:00+1 hari')
        );
        $this->assertSame(
            ['time' => '19:00:00', 'day_offset' => 0],
            $scraper->parseTime('19:00')
        );
        $this->assertNull($scraper->parseTime('25:99'));
    }

    public function testExtractRouteEntriesDeduplicatesLinks(): void
    {
        $html = <<<'HTML'
<html><body>
  <a href="https://www.traveloka.com/id-id/bus-and-shuttle/route/jakarta.bandung">Jakarta - Bandung</a>
  <a href="/id-id/bus-and-shuttle/route/jakarta.bandung">Duplikat</a>
  <a href="https://www.traveloka.com/id-id/bus-and-shuttle/route/jakarta.yogyakarta">Jakarta - Yogyakarta</a>
  <a href="https://www.traveloka.com/id-id/bus-and-shuttle/route/ve-xe-test">Bukan rute</a>
  <a href="https://www.traveloka.com/id-id/bus-and-shuttle/provider/damri">Provider</a>
</body></html>
HTML;

        $entries = $this->makeScraper()->extractRouteEntries($html);

        $this->assertCount(2, $entries);
        $this->assertSame('jakarta.bandung', $entries[0]['slug']);
        $this->assertSame('Jakarta', $entries[0]['origin']);
        $this->assertSame('Bandung', $entries[0]['destination']);
        $this->assertSame('jakarta.yogyakarta', $entries[1]['slug']);
    }

    public function testRobotsTxtWildcardAllowDisallowAndCrawlDelay(): void
    {
        $robots = new RobotsTxt(
            "User-agent: *\nDisallow: /private\nAllow: /private/public\nDisallow: /*.pdf$\nCrawl-delay: 2\n",
            'OtherBot/1.0'
        );

        $this->assertTrue($robots->isAllowed('/id-id/bus-and-shuttle/route/jakarta.bandung'));
        $this->assertFalse($robots->isAllowed('/private/rahasia'));
        $this->assertTrue($robots->isAllowed('/private/public/info'));
        $this->assertFalse($robots->isAllowed('/laporan.pdf'));
        $this->assertTrue($robots->isAllowed('/laporan.pdf?download=1'));
        $this->assertSame(2.0, $robots->crawlDelay());
    }

    public function testRobotsTxtSpecificUserAgentOverridesWildcard(): void
    {
        $robots = new RobotsTxt(
            "User-agent: *\nDisallow: /\n\nUser-agent: RouteMateBot\nDisallow: /secret\n",
            (new ScrapeConfig())->webUserAgent
        );

        $this->assertTrue($robots->isAllowed('/id-id/bus-and-shuttle'));
        $this->assertFalse($robots->isAllowed('/secret/data'));
    }
}
