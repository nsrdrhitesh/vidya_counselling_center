<?php

namespace Tests\Feature;

use App\Models\{Media, SocialInitiative, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SocialInitiativesTest extends TestCase
{
    use RefreshDatabase;

    public function test_cms_controls_public_cards_details_slug_history_and_media(): void
    {
        Storage::fake('local');
        $this->actingAs(User::factory()->create(['role' => 'administrator', 'active' => true]));
        $this->get('/admin/social-initiatives/create')->assertOk()->assertSee('Detailed content');
        $first = $this->upload('First initiative image');
        $second = $this->upload('Replacement initiative image');
        $base = [
            'title' => 'Community outreach', 'short_description' => 'An outreach description.',
            'media_id' => $first->id, 'is_published' => 1, 'display_order' => 3,
        ];
        $this->post('/admin/social-initiatives', $base)->assertRedirect()->assertSessionHasNoErrors();
        $card = SocialInitiative::where('slug', 'community-outreach')->firstOrFail();
        $this->post('/admin/social-initiatives', array_replace($base, [
            'detailed_content' => "Complete initiative account.\nThe full second line remains visible.",
            'media_id' => $second->id, 'display_order' => 1,
        ]))->assertRedirect()->assertSessionHasNoErrors();
        $detail = SocialInitiative::where('slug', 'community-outreach-2')->firstOrFail();
        $snippet = 'window.initiativeTarget = true;';
        $this->post('/admin/website-scripts', ['name' => 'Initiative target', 'content' => $snippet,
            'placement' => 'body_end', 'scope' => 'selected', 'targets' => ['initiative:'.$detail->id],
            'strategy' => 'normal', 'enabled' => 1, 'priority' => 10])->assertSessionHasNoErrors();
        $this->get($detail->public_url)->assertOk()->assertSee($snippet, false);
        $this->get('/')->assertDontSee($snippet, false);
        $schemaRoute = '/admin/social-initiatives/'.$detail->id;
        $published = array_replace($base, ['media_id' => $second->id, 'detailed_content' => $detail->detailed_content]);
        $this->put($schemaRoute, $published + ['manual_schema' => '{'])->assertSessionHasErrors('manual_schema');
        $this->put($schemaRoute, $published + ['manual_schema' => '{"@context":"https://schema.org","@type":"Organization"}'])
            ->assertSessionHasErrors('manual_schema');
        $schema = '{"@context":"https://schema.org","@type":"Article","headline":"Unique schema </script> text"}';
        $this->put($schemaRoute, $published + ['manual_schema' => $schema])->assertSessionHasNoErrors();
        $this->get('/admin/social-initiatives/'.$detail->id.'/edit')->assertOk()->assertSee($schema);
        $this->get($detail->public_url)->assertSee('Unique schema \u003C', false)->assertDontSee('Unique schema </script>', false);
        $this->get('/')->assertDontSee('Unique schema', false);
        $this->put($schemaRoute, $published + ['manual_schema' => ''])->assertSessionHasNoErrors();
        $this->assertNull($detail->fresh()->manual_schema);
        $this->get($detail->public_url)->assertDontSee('Unique schema', false);

        $this->get('/admin/social-initiatives/'.$detail->id.'/edit')->assertOk()->assertSee('full second line', false)->assertSee('Replacement initiative image');
        auth()->forgetGuards();

        $this->get('/')->assertOk()->assertSee($first->url, false)->assertSee($detail->public_url, false)
            ->assertDontSee('href="'.$card->public_url.'"', false);
        $this->get($first->url)->assertOk();
        $this->get($card->public_url)->assertNotFound();
        $this->get($detail->public_url)->assertOk()->assertSee('The full second line remains visible.')
            ->assertSee('rel="canonical" href="'.$detail->public_url.'"', false)->assertSee($second->url, false);
        $this->get('/sitemap.xml')->assertSee($detail->public_url, false)->assertDontSee('<loc>'.$card->public_url.'</loc>', false);

        $admin = User::where('role', 'administrator')->firstOrFail();
        $this->actingAs($admin)->put('/admin/social-initiatives/'.$detail->id, array_replace($base, [
            'title' => 'Updated title', 'slug' => 'updated-outreach', 'detailed_content' => 'Complete revised information.',
        ]))->assertSessionHasNoErrors();
        $previous = $detail->public_url;
        $detail->refresh();
        auth()->forgetGuards();
        $this->get($previous)->assertStatus(301)->assertRedirect($detail->public_url);
        $this->get($detail->public_url)->assertOk()->assertSee($first->url, false);
        $this->get($second->url)->assertNotFound();
        Storage::disk('local')->assertExists('blog-media/'.$second->filename);

        $this->actingAs($admin)->put('/admin/social-initiatives/'.$detail->id, array_replace($base, [
            'title' => 'Another title', 'media_id' => null, 'is_published' => 0,
        ]))->assertSessionHasNoErrors();
        $this->assertSame('updated-outreach', $detail->fresh()->slug);
        auth()->forgetGuards();
        $this->get($previous)->assertNotFound();
        $this->get($detail->public_url)->assertNotFound();
        $this->get('/')->assertDontSee('Another title');
        $this->get('/sitemap.xml')->assertDontSee($detail->public_url, false);

        $this->actingAs($admin)->delete('/admin/social-initiatives/'.$detail->id)->assertRedirect();
        $this->assertSoftDeleted($detail);
    }

    public function test_initiative_management_checks_role_word_limit_and_publishable_image(): void
    {
        Storage::fake('local');
        $route = '/admin/social-initiatives';
        $this->get($route)->assertRedirect('/login');
        $this->actingAs(User::factory()->create(['role' => 'editor', 'active' => true]));
        $this->get($route)->assertForbidden();
        $this->post($route)->assertForbidden();
        $this->actingAs(User::factory()->create(['role' => 'administrator', 'active' => true]));
        $data = ['title' => 'Field checks', 'short_description' => 'Draft text.', 'is_published' => 1];
        $this->post($route, $data)->assertSessionHasErrors('media_id');
        $this->post($route, array_replace($data, ['short_description'=>str_repeat('word ', 501)]))->assertSessionHasErrors('short_description');
        $this->postJson('/admin/media', ['image'=>UploadedFile::fake()->create('file.txt'), 'alt'=>'Invalid'])->assertUnprocessable();
        $this->post($route, array_replace($data, ['is_published'=>0]))->assertSessionHasNoErrors();
        $this->assertDatabaseCount('social_initiatives', 1);
    }

    private function upload(string $alt): Media
    {
        $id = $this->postJson('/admin/media', [
            'image' => UploadedFile::fake()->image('initiative.png', 800, 600),
            'alt' => $alt,
        ])->assertCreated()->json('id');

        return Media::findOrFail($id);
    }
}
