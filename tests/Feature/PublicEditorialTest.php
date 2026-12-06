<?php

namespace Tests\Feature;

use App\Models\{Category, Post, Service, User};
use App\Services\ArticleContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicEditorialTest extends TestCase
{
    use RefreshDatabase;

    public function test_article_wraps_legacy_spaces_and_preserves_semantic_html(): void
    {
        $post = $this->article(<<<'HTML'
<h2 id="section-1">Words&nbsp;with&nbsp;normal&nbsp;breaks</h2>
<p>This&#160;is&#8239;<strong>a&nbsp;paragraph</strong> with <em>emphasis</em> and <u>an underline</u>.</p>
<ol><li>First item<ul><li>Nested item</li></ul></li></ol>
<blockquote>A quotation</blockquote>
<table><caption>Comparison</caption><thead><tr><th scope="col">Result</th></tr></thead><tbody><tr><td>Long&nbsp;cell</td></tr></tbody></table>
<pre><code>code&#160;spacing</code></pre>
HTML);

        $this->get($post->public_url)->assertOk()
            ->assertSee('Words with normal breaks')
            ->assertSee('<strong>a paragraph</strong>', false)
            ->assertSee('<em>emphasis</em>', false)
            ->assertSee('<u>an underline</u>', false)
            ->assertSee('<li>Nested item</li>', false)
            ->assertSee('<blockquote>A quotation</blockquote>', false)
            ->assertSee('class="article-table-scroll"', false)
            ->assertSee('<caption>Comparison</caption>', false)
            ->assertSee('<td>Long cell</td>', false)
            ->assertSee('href="#section-1"', false);

        $this->assertStringContainsString('Words&nbsp;with', $post->fresh()->body_html);
        $this->assertStringContainsString("\u{00a0}", app(ArticleContent::class)->render($post->body_html));

        $clean = app(ArticleContent::class)->sanitize('<p>Two&nbsp;words<script>alert(1)</script></p><table><tr><td onclick="alert(1)">A</td></tr></table>');
        $this->assertStringContainsString('Two words', $clean);
        $this->assertStringContainsString('<td>A</td>', $clean);
        $this->assertStringNotContainsString('alert', $clean);
    }

    public function test_every_public_view_keeps_the_consultation_cta_within_the_limit(): void
    {
        $post = $this->article('<p>A published article.</p>');
        $paths = ['/', '/our-story', '/services', '/blog', '/blog?q=missing', '/reviews', '/contact',
            '/privacy', '/client-stories', '/blog/archive/category/testing', '/blog/'.$post->slug];
        foreach (Service::eligible()->pluck('slug') as $slug) {
            $paths[] = '/services/'.$slug;
        }

        foreach ($paths as $path) {
            $html = $this->get($path)->assertOk()->getContent();
            $document = new \DOMDocument();
            $document->loadHTML('<?xml encoding="utf-8" ?>'.$html, LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);
            $matches = (new \DOMXPath($document))->query('//a[normalize-space(.)="Request a Consultation"] | //button[normalize-space(.)="Request a Consultation"]');
            $this->assertLessThanOrEqual(2, $matches->length, $path);
        }
    }

    private function article(string $body): Post
    {
        return Post::create([
            'author_id' => User::factory()->create()->id,
            'category_id' => Category::create(['name' => 'Testing', 'slug' => 'testing'])->id,
            'title' => 'Published article',
            'slug' => 'published-article',
            'body_html' => $body,
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);
    }
}
