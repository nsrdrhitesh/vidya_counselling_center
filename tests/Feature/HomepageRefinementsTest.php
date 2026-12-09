<?php

namespace Tests\Feature;

use App\Models\{Media, Service, User};
use App\Services\WebsiteSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HomepageRefinementsTest extends TestCase
{
    use RefreshDatabase;

    public function test_hero_upload_replacement_missing_file_and_removal(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create(['role' => 'administrator', 'active' => true]);
        $this->directoryIsInHero();

        $this->actingAs($admin);
        $first = $this->upload('Approved first portrait');
        $this->saveHero($first->id)->assertSessionHasNoErrors();
        $this->get('/admin/website')->assertOk()->assertSee('Selected hero person image')->assertSee('alt="Approved first portrait"', false);
        $withPhoto = $this->get('/')->assertOk()->assertSee($first->url, false)->getContent();
        $this->assertSame(1, substr_count($withPhoto, 'id="home-services"'));
        $this->assertMatchesRegularExpression('~id="home-services".*HOW WE CAN HELP.*Explore service.*</section>\s*</main>\s*<footer~s', $withPhoto);
        $this->assertStringNotContainsString('How we can help', strstr($withPhoto, '</section>', true));
        auth()->forgetGuards();
        $this->get($first->url)->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->actingAs($admin);

        foreach ([UploadedFile::fake()->create('bad.txt'), UploadedFile::fake()->image('large.png')->size(5121)] as $badFile) {
            $this->postJson('/admin/media', ['image' => $badFile, 'alt' => 'Rejected', 'purpose' => 'hero'])
                ->assertUnprocessable()->assertJsonValidationErrors('image');
        }
        $this->assertSame((string) $first->id, app(WebsiteSettings::class)->get('hero_media_id'));
        Storage::disk('local')->assertExists('blog-media/'.$first->filename);

        $second = $this->upload('Approved replacement portrait');
        $this->put('/admin/website', ['hero_media_id' => $second->id])->assertSessionHasErrors('inquiry_retention_days');
        Storage::disk('local')->assertExists('blog-media/'.$first->filename);
        $this->saveHero($second->id)->assertSessionHasNoErrors();
        Storage::disk('local')->assertMissing(['blog-media/'.$first->filename, 'blog-media/'.$first->filename.'.w640']);
        $this->get('/')->assertOk()->assertSee('alt="Approved replacement portrait"', false);

        Storage::disk('local')->delete('blog-media/'.$second->filename);
        $this->directoryIsInHero();
        $this->saveHero($second->id)->assertSessionHasErrors('hero_media_id');
        $this->saveHero('')->assertSessionHasNoErrors();
        $this->directoryIsInHero();
        $this->assertDatabaseMissing('media', ['id' => $second->id]);
    }

    public function test_replacing_an_image_retains_shared_media_and_requires_admin_upload(): void
    {
        Storage::fake('local');
        $editor = User::factory()->create(['role' => 'editor', 'active' => true]);
        $this->actingAs($editor)->postJson('/admin/media', ['purpose' => 'hero'])->assertForbidden();
        $this->actingAs(User::factory()->create(['role' => 'administrator', 'active' => true]));
        $shared = $this->upload('Shared image');
        Service::firstOrFail()->update(['media_id' => $shared->id]);
        $this->saveHero($shared->id)->assertSessionHasNoErrors();
        $this->saveHero('')->assertSessionHasNoErrors();
        Storage::disk('local')->assertExists('blog-media/'.$shared->filename);
        $this->assertDatabaseHas('media', ['id' => $shared->id]);
    }

    public function test_footer_renders_only_configured_safe_icon_links_and_attribution(): void
    {
        $page = $this->get('/')->assertOk()
            ->assertSee('All Rights Reserved by Vidya Counseling Center')
            ->assertSee('Design, Development & Maintained by')
            ->assertSee('hiteshahire.in');
        $html = $page->getContent();
        foreach (['Instagram', 'Facebook', 'Contact Vidya on WhatsApp'] as $label) {
            $this->assertMatchesRegularExpression('~aria-label="'.preg_quote($label, '~').'">\s*<svg~', $html);
        }
        foreach (['Instagram', 'Facebook', 'WhatsApp', 'Menu'] as $label) {
            $this->assertStringNotContainsString('>'.$label.'<', $html);
        }
        $this->actingAs(User::factory()->create(['role' => 'administrator', 'active' => true]))
            ->put('/admin/website', ['instagram' => 'https://example.test', 'facebook' => 'http://www.facebook.com/vidya', 'whatsapp' => 'invalid'])
            ->assertSessionHasErrors(['instagram', 'facebook', 'whatsapp']);
        app(WebsiteSettings::class)->save(['instagram' => 'javascript:alert(1)', 'facebook' => '', 'whatsapp' => 'invalid']);
        $this->get('/')->assertOk()->assertDontSee('aria-label="Instagram"', false)
            ->assertDontSee('aria-label="Facebook"', false)->assertDontSee('https://wa.me/', false);
    }

    private function directoryIsInHero(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        $this->assertSame(1, substr_count($html, 'id="home-services"'));
        $this->assertLessThan(strpos($html, 'class="story-band"'), strpos($html, 'id="home-services"'));
        $this->assertSame(1, substr_count($html, 'How we can help'));
        $this->assertStringContainsString('How we can help', strstr($html, '</section>', true));
    }

    private function upload(string $alt): Media
    {
        $response = $this->postJson('/admin/media', [
            'image' => UploadedFile::fake()->image('portrait.png', 750, 1020),
            'alt' => $alt,
            'purpose' => 'hero',
        ])->assertCreated();
        return Media::findOrFail($response->json('id'));
    }

    private function saveHero(int|string $id)
    {
        return $this->put('/admin/website', [
            'hero_media_id' => $id, 'contact_verified' => 1, 'whatsapp_verified' => 1,
            'faq_schema_enabled' => 0, 'inquiry_retention_days' => 180,
        ]);
    }
}
