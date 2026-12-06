<?php

use App\Http\Controllers\MediaController;
use App\Models\{Category, Media, Post, Service, Tag, User};
use App\Services\{ArticleContent, WebsiteSettings};
use Illuminate\Http\{Request, UploadedFile};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

if (!$app->environment('local') || !in_array(config('database.connections.mysql.host'), ['127.0.0.1', 'localhost'], true)
    || DB::connection()->getDatabaseName() !== 'vidya_local') {
    throw new RuntimeException('This import is restricted to the local Vidya database.');
}

const SNAPSHOTS = __DIR__.'/../storage/app/vidya-live-audit';

function page(string $name): DOMXPath {
    $dom = new DOMDocument();
    $dom->loadHTML('<?xml encoding="utf-8" ?>'.file_get_contents(SNAPSHOTS.'/'.$name.'.html'), LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);
    return new DOMXPath($dom);
}
function node(DOMXPath $page, string $query): ?DOMNode {
    return $page->query($query)->item(0);
}
function words(?DOMNode $node): string {
    return trim(preg_replace('/\s+/u', ' ', str_replace("\u{00a0}", ' ', $node?->textContent ?? '')));
}
function children(DOMNode $parent, ?callable $stop = null): string {
    $html = '';
    foreach ($parent->childNodes as $child) {
        if ($stop && $stop($child)) break;
        $html .= $parent->ownerDocument->saveHTML($child);
    }
    return $html;
}
function mediaFor(?DOMElement $image, User $owner, array &$imported, string $caption = ''): ?int {
    if (!$image) return null;
    $url = parse_url($image->getAttribute('src'));
    $file = basename($url['path'] ?? '');
    if (($url['host'] ?? '') !== 'www.vidyacounselling.com' || !preg_match('/^[a-f0-9]{40}\.(png|jpg|webp)$/', $file)
        || !is_file(SNAPSHOTS.'/'.$file)) {
        echo 'Unavailable image: '.($url['path'] ?? '').PHP_EOL;
        return null;
    }
    if (isset($imported[$file])) return $imported[$file];
    $request = Request::create('/admin/media', 'POST', [
        'alt' => $image->getAttribute('alt') ?: 'Vidya Counselling Centre',
        'caption' => $caption ?: null,
    ], [], ['image' => new UploadedFile(SNAPSHOTS.'/'.$file, $file, null, null, true)]);
    $request->setUserResolver(fn () => $owner);
    return $imported[$file] = app(MediaController::class)->store($request)->getData()->id;
}
function meta(DOMXPath $page, string $key): string {
    return node($page, '//meta[@name="'.$key.'" or @property="'.$key.'"]')?->getAttribute('content') ?? '';
}

$pages = [
    'iq-and-aptitude-testig' => 'iq-and-aptitude-testig',
    'career-education-counselling' => 'career-education-counselling',
    'mental-health-counselling' => 'mental-health-counselling',
    'marriage-family-counselling' => 'marriage-family-counseling',
];
$settings = app(WebsiteSettings::class);
$articleContent = app(ArticleContent::class);
$homePage = page('home');
$storyPage = page('our-story');
$blogPage = page('blog--iq-testing-in-children');
$seed = json_decode(file_get_contents(base_path('database/content/verified-centre.json')), true, 512, JSON_THROW_ON_ERROR);
$apply = in_array('--apply', $argv, true);
$authorName = words(node($blogPage, '//div[@class="byline"]//strong'));
$media = [];

DB::beginTransaction();
try {
    if ($apply) {
        $author = User::where('name', $authorName)->first();
        if (!$author) {
            $author = new User(['name' => $authorName, 'email' => 'vidya-published-author@example.invalid', 'password' => Str::random(64)]);
            $author->forceFill(['role' => 'editor', 'active' => false])->save();
        }
        $mediaOwner = User::where('active', true)->where('role', 'administrator')->first() ?? $author;
    }

    $values = [];
    foreach (['hero_title' => '//div[@class="hero-copy"]/h1', 'hero_description' => '//p[@class="hero-description"]'] as $key => $query) {
        $published = words(node($homePage, $query));
        if ($published !== '' && $settings->get($key) === $seed[$key]) $values[$key] = $published;
    }
    $founder = node($storyPage, '//img[contains(@class,"founder-portrait")]');
    $logo = node($homePage, '//header//img');
    if ($apply && !$settings->get('logo_media_id') && ($id = mediaFor($logo, $mediaOwner, $media))) $values['logo_media_id'] = $id;
    // The audited story page uses the logo in its portrait slot, so compare the published files.
    if ($apply && $founder && $logo && !$settings->get('founder_media_id')) {
        $portraitFile = SNAPSHOTS.'/'.basename(parse_url($founder->getAttribute('src'), PHP_URL_PATH));
        $logoFile = SNAPSHOTS.'/'.basename(parse_url($logo->getAttribute('src'), PHP_URL_PATH));
        if (is_file($portraitFile) && is_file($logoFile) && hash_file('sha256', $portraitFile) !== hash_file('sha256', $logoFile)
            && ($id = mediaFor($founder, $mediaOwner, $media))) {
            $values['founder_media_id'] = $id;
        }
    }
    $hero = node($homePage, '//section[contains(@class,"hero container")]//img');
    if ($apply && $hero && !$settings->get('hero_media_id') && ($id = mediaFor($hero, $mediaOwner, $media))) $values['hero_media_id'] = $id;
    echo 'Website settings: '.implode(', ', array_keys($values)).PHP_EOL;
    if ($apply) $settings->save($values);

    foreach ($pages as $slug => $publishedSlug) {
        $local = Service::where('slug', $slug)->firstOrFail();
        $live = page('services--'.$publishedSlug);
        $prose = node($live, '//section[contains(@class,"detail-grid")]/div[contains(@class,"prose")]');
        $intro = node($live, '//section[contains(@class,"page-intro")]');
        if (!$prose || !$intro) throw new RuntimeException('Missing published service structure for '.$slug);
        $summary = words(node($live, '//section[contains(@class,"page-intro")]/p[not(@class)]'));
        $localIsSeed = $local->version === 1 && (str_contains($local->body_html, 'A thoughtful first conversation') || str_contains($local->body_html, 'Choosing an assessment'));
        if (!$localIsSeed) {
            echo 'Preserved edited service: '.$slug.PHP_EOL;
            continue;
        }
        echo 'Update seed service: '.$slug.PHP_EOL;
        if (!$apply) continue;
        $heroImage = node($live, '//section[contains(@class,"detail-grid")]/div[contains(@class,"prose")]/img[1]');
        $html = children($prose, fn ($item) => $item instanceof DOMElement && $item->tagName === 'h2'
            && in_array(words($item), ['Who this is for', 'What we can explore', 'What to expect', 'Ways to connect'], true) && !$item->hasAttribute('id'));
        $html = preg_replace('~^\s*<img\b[^>]*>~i', '', $html);
        $title = preg_replace('/\s+·\s+Vidya Counseling Centre$/u', '', words(node($live, '//title')));
        $ctaLabel = words(node($live, '//section[contains(@class,"page-intro")]//a[contains(@class,"btn")]'));
        $local->update([
            'summary' => $summary ?: $local->summary,
            'body_html' => $articleContent->sanitize($html),
            'media_id' => $local->media_id ?: mediaFor($heroImage, $mediaOwner, $media),
            'seo_title' => $local->seo_title ?: $title,
            'seo_description' => $local->seo_description ?: meta($live, 'description'),
            'og_title' => $local->og_title ?: meta($live, 'og:title'),
            'og_description' => $local->og_description ?: meta($live, 'og:description'),
            'cta_label' => $ctaLabel ? trim(str_replace('↗', '', $ctaLabel)) : $local->cta_label,
        ]);
    }

    $slug = 'iq-testing-in-children';
    if (!Post::withTrashed()->where('slug', $slug)->exists()) {
        echo 'Import published article: '.$slug.' ('.$authorName.')'.PHP_EOL;
        if ($apply) {
            $schema = null;
            foreach ($blogPage->query('//script[@type="application/ld+json"]') as $script) {
                $data = json_decode($script->textContent, true);
                foreach ($data['@graph'] ?? [$data] as $entry) {
                    if (!is_array($entry)) continue;
                    if (in_array($entry['@type'] ?? '', ['Article', 'BlogPosting'], true)) $schema = $entry;
                }
            }
            $body = node($blogPage, '//div[@class="article-body"]');
            foreach (iterator_to_array($body->getElementsByTagName('img')) as $image) {
                if ($id = mediaFor($image, $mediaOwner, $media)) $image->setAttribute('src', Media::findOrFail($id)->url);
                else $image->parentNode->removeChild($image);
            }
            $category = Category::firstOrCreate(['slug' => 'iq-testing'], ['name' => words(node($blogPage, '//header[@class="article-header"]/a'))]);
            $post = Post::create([
                'author_id' => $author->id,
                'category_id' => $category->id,
                'slug' => $slug,
                'title' => words(node($blogPage, '//header[@class="article-header"]/h1')),
                'excerpt' => words(node($blogPage, '//p[@class="article-excerpt"]')),
                'body_html' => $articleContent->sanitize(children($body)),
                'media_id' => mediaFor(node($blogPage, '//figure[contains(@class,"article-feature")]/img'), $mediaOwner, $media, words(node($blogPage, '//figure[contains(@class,"article-feature")]/figcaption'))),
                'published_at' => $schema['datePublished'] ?? '2026-11-23 00:00:00',
                'content_updated_at' => $schema['dateModified'] ?? '2026-11-23 00:00:00',
                'seo_description' => meta($blogPage, 'description'),
                'og_title' => meta($blogPage, 'og:title'),
                'og_description' => meta($blogPage, 'og:description'),
                'status' => 'published',
                'comments_enabled' => (bool) node($blogPage, '//form[contains(@action,"/blog/'.$slug.'/comments")]'),
            ]);
            foreach ($blogPage->query('//div[@class="article-tags"]/a') as $link) {
                $tag = Tag::firstOrCreate(['slug' => basename($link->getAttribute('href'))], ['name' => words($link)]);
                $post->tags()->syncWithoutDetaching([$tag->id]);
            }
        }
    } else {
        echo 'Preserved existing article: '.$slug.PHP_EOL;
    }
    foreach (['blog' => '/blog', 'our-story' => '/our-story', 'services--career-education-counselling' => '/services/career-education-counselling'] as $fixture => $path) {
        $assignment = \App\Models\PublicPage::where('path', $path)->firstOrFail();
        foreach (page($fixture)->query('//div[@class="faq-list"]/details') as $order => $details) {
            $question = trim(words($details->getElementsByTagName('summary')->item(0)), " +");
            $key = app(\App\Services\PageRegistry::class)->questionKey($question);
            $answer = $details->getElementsByTagName('div')->item(0);
            if (!$question || !$answer) continue;
            $faq = \App\Models\Faq::withTrashed()->where('question_key', $key)->first();
            if ($faq?->trashed() || ($faq && $faq->status !== 'published')) continue;
            echo 'Published FAQ at '.$path.PHP_EOL;
            if (!$apply) continue;
            $faq ??= \App\Models\Faq::create(['question_key' => $key, 'question' => $question, 'answer_html' => $articleContent->sanitize(children($answer)), 'status' => 'published']);
            if (!$faq->pages()->whereKey($assignment->id)->exists()) $faq->pages()->attach($assignment->id, ['display_order' => $order]);
        }
    }
    $apply ? DB::commit() : DB::rollBack();
    echo $apply ? "Local import applied.\n" : "Dry run only.\n";
} catch (Throwable $error) {
    $filenames = Media::whereIn('id', array_values($media))->pluck('filename');
    DB::rollBack();
    foreach ($filenames as $filename) {
        Illuminate\Support\Facades\Storage::disk('local')->delete([
            'blog-media/'.$filename, 'blog-media/'.$filename.'.w640', 'blog-media/'.$filename.'.w1200',
        ]);
    }
    throw $error;
}