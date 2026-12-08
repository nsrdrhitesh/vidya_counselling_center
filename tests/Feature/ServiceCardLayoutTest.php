<?php

namespace Tests\Feature;

use App\Models\Service;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceCardLayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_desktop_rows_balance_service_counts_and_detail_keeps_full_summary(): void
    {
        Service::query()->delete();
        $expected = [[1], [2], [3], [4], [3,2], [3,3], [4,3], [4,4], [3,3,3]];
        for ($count = 1; $count <= 9; $count++) {
            $item = Service::create([
                'name' => 'Test service '.$count, 'slug' => 'test-service-'.$count,
                'summary' => str_repeat('Complete service information. ', 40).'Unique ending '.$count,
                'status' => 'published', 'display_order' => $count,
            ]);
            $home = $this->get('/')->assertOk()->assertDontSee('Unique ending '.$count)->getContent();
            $document = new DOMDocument;
            $document->loadHTML($home, LIBXML_NOERROR | LIBXML_NOWARNING);
            $xpath = new DOMXPath($document);
            $rows = $xpath->query('//*[@id="home-services"]//*[@data-columns]');
            $this->assertSame($expected[$count - 1], array_map(
                fn ($row) => (int) $row->getAttribute('data-columns'), iterator_to_array($rows)
            ));
            for ($index = 1; $index <= $count; $index++) {
                $this->assertSame(1, $xpath->query('//*[@id="home-services"]//a[contains(@href,"/services/test-service-'.$index.'")]')->length);
            }
        }

        $response = $this->get($item->public_url)->assertOk()->assertSee('Unique ending 9')
            ->assertSee('/contact?service='.$item->id, false);
        $response->assertDontSee('aria-label="Explore service: Test service 9"', false)
            ->assertSee('aria-label="Explore service: Test service 8"', false);
    }
}
