<?php

namespace Tests\Feature;

use App\Models\{Category, Post, Service, User, WebsiteScript};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebsiteScriptTest extends TestCase
{
    use RefreshDatabase;

    public function test_roles_validation_activation_and_placement(): void
    {
        $url = '/admin/website-scripts';
        $this->get($url)->assertRedirect('/login');
        $this->actingAs(User::factory()->create(['role' => 'editor', 'active' => true]));
        $this->get($url)->assertForbidden();
        $this->post($url)->assertForbidden();

        $this->actingAs(User::factory()->create(['role' => 'administrator', 'active' => true]));
        $this->get($url.'/create')->assertOk();
        $base = ['name' => 'Integration', 'content' => 'window.headIntegration = true;', 'placement' => 'head',
            'scope' => 'selected', 'targets' => ['home'], 'strategy' => 'normal', 'enabled' => 1, 'priority' => 20];
        $this->post($url, array_replace($base, ['targets' => ['admin']]))->assertSessionHasErrors('targets.0');
        $this->post($url, array_replace($base, ['content' => '<meta name="robots" content="noindex">']))->assertSessionHasErrors('content');
        $this->post($url, array_replace($base, ['content' => '<script src="http://example.com/test.js"></script>']))->assertSessionHasErrors('content');
        $this->post($url, $base)->assertSessionHasNoErrors()->assertRedirect();
        $script = WebsiteScript::firstOrFail();
        $this->get($url.'?q=Integration&status=enabled')->assertOk()->assertSee('Integration');
        $this->get($url.'/'.$script->id.'/edit')->assertOk()->assertSee($base['content']);
        foreach ([
            ['head', '<script src="https://example.com/sdk.js"></script>', 'defer'],
            ['head', $base['content'], 'normal'],
            ['body_end', '<script src="https://example.com/sdk.js" async></script>', 'normal'],
            ['body_start', '<!-- Tag Manager --><noscript><iframe src="https://example.com/ns?id=abc" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>', 'normal'],
            ['footer', 'window.footerIntegration = true;', 'normal'],
            ['body_end', 'window.endIntegration = true;', 'normal'],
        ] as [$placement, $content, $strategy]) {
            $this->post($url, array_replace($base, ['scope' => 'global', 'placement' => $placement,
                'content' => $content, 'strategy' => $strategy, 'priority' => 10]))->assertSessionHasNoErrors();
        }

        $page = $this->get('/')->assertOk()->getContent();
        $this->assertSame(1, substr_count($page, $base['content']));
        $this->assertSame(1, substr_count($page, 'https://example.com/sdk.js'));
        $head = explode('</head>', $page, 2)[0];
        $this->assertStringContainsString('<script defer src="https://example.com/sdk.js"></script>', $head);
        $this->assertMatchesRegularExpression('~<body[^>]*>\s*<noscript>~', $page);
        $this->assertMatchesRegularExpression('~</footer>\s*<script>window.footerIntegration = true;</script>~', $page);
        $this->assertMatchesRegularExpression('~<script>window.endIntegration = true;</script>\s*</body>~', $page);
        $this->get('/contact')->assertSee('window.endIntegration', false);
        $this->get($url)->assertDontSee($base['content'], false);
        $this->patch($url.'/'.$script->id.'/status', ['enabled' => 0])->assertRedirect();
        $this->assertFalse($script->fresh()->enabled);
        $this->put($url.'/'.$script->id, array_replace($base, ['content' => 'window.updatedIntegration = true;']))
            ->assertSessionHasNoErrors();
        $this->get('/')->assertSee('window.updatedIntegration', false);
        $this->get('/contact')->assertDontSee('window.updatedIntegration', false);
        $this->delete($url.'/'.$script->id)->assertRedirect($url);
        $this->assertModelMissing($script);
    }

    public function test_selected_service_follows_the_record_on_slug_change(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'administrator', 'active' => true]));
        $service = Service::create(['name' => 'Record target', 'slug' => 'record-target', 'summary' => 'Summary',
            'status' => 'published']);
        $snippet = 'window.recordTarget = true;';
        $this->post('/admin/website-scripts', ['name' => 'Target', 'content' => $snippet, 'placement' => 'head',
            'scope' => 'selected', 'targets' => ['service:'.$service->id, 'blog.index'], 'strategy' => 'normal',
            'enabled' => 1, 'priority' => 10])->assertSessionHasNoErrors();
        $this->get('/')->assertDontSee($snippet, false);
        $this->get('/services')->assertDontSee($snippet, false);
        $this->get('/blog')->assertSee($snippet, false);
        $this->get('/services/record-target')->assertOk()->assertSee($snippet, false);
        $service->update(['slug' => 'new-record-target']);
        $this->get('/services/new-record-target')->assertOk()->assertSee($snippet, false);
    }
    public function test_blog_targeting_preserves_the_article_policy(): void
    {
        $admin = User::factory()->create(['role' => 'administrator', 'active' => true]);
        $this->actingAs($admin);
        $category = Category::create(['name' => 'Script test', 'slug' => 'script-test']);
        foreach (['first-target', 'other-article'] as $slug) {
            $post = Post::create(['title' => $slug, 'slug' => $slug, 'author_id' => $admin->id,
                'category_id' => $category->id, 'status' => 'published', 'published_at' => now()->subDay(),
                'body_html' => '<p>Published fixture.</p>', 'language' => 'en']);
            if ($slug === 'first-target') {
                $first = $post;
            }
        }
        $snippet = 'window.blogTarget = true;';
        $this->post('/admin/website-scripts', ['name' => 'Blog target', 'content' => $snippet, 'placement' => 'head',
            'scope' => 'selected', 'targets' => ['blog.show:'.$first->id], 'strategy' => 'normal',
            'enabled' => 1, 'priority' => 10])->assertSessionHasNoErrors();

        $response = $this->get('/blog/first-target')->assertOk()->assertSee($snippet, false);
        $this->assertStringContainsString("script-src 'self'", $response->headers->get('Content-Security-Policy'));
        $this->get('/blog/other-article')->assertOk()->assertDontSee($snippet, false);
        $this->get('/admin/blogs/'.$first->id.'/preview')->assertOk()->assertDontSee($snippet, false);
    }

}
