<?php
namespace Tests\Feature;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;
class IqUpgradeIdempotencyTest extends TestCase
{
    use RefreshDatabase;
    public function test_replaying_the_service_upgrade_preserves_edited_content_and_counts(): void
    {
        $service = DB::table('services')->where('slug','iq-and-aptitude-testig')->first();
        $this->assertNotNull($service);
        DB::table('services')->where('id',$service->id)->update(['summary'=>'Existing administrator content']);
        $count = DB::table('services')->count();
        $pages = DB::table('public_pages')->count();
        $migration = require database_path('migrations/2026_12_04_000001_add_iq_aptitude_service.php');
        $migration->up();
        $migration->up();
        $this->assertSame($count,DB::table('services')->count());
        $this->assertSame($pages,DB::table('public_pages')->count());
        $this->assertSame('Existing administrator content',DB::table('services')->where('id',$service->id)->value('summary'));
    }
}
