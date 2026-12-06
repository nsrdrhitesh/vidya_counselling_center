<?php
namespace App\Services;

use Symfony\Component\HtmlSanitizer\{HtmlSanitizer,HtmlSanitizerConfig};

class ArticleContent
{
    public function sanitize(string $html): string
    {
        $config=(new HtmlSanitizerConfig())->withMaxInputLength(500000)->allowSafeElements()
            ->allowElement('h2',['id'])->allowElement('h3',['id'])->allowElement('h4',['id'])
            ->allowElement('figure',[])->allowElement('figcaption',[])->allowElement('hr',[])
            ->allowElement('img',['src','alt','width','height','loading'])
            ->allowElement('a',['href','title','target','rel'])->allowLinkSchemes(['https','http','mailto'])
            ->allowMediaSchemes(['https','http'])->allowRelativeMedias()->allowRelativeLinks()
            ->forceAttribute('a','rel','nofollow noopener noreferrer')->forceAttribute('img','loading','lazy')
            ->dropElement('script')->dropElement('style')->dropElement('iframe')->dropElement('object')->dropElement('form')->blockElement('h1');
        $clean=(new HtmlSanitizer($config))->sanitize($html);
        $dom=$this->document($clean);
        $this->normalizeSpaces($dom);
        foreach(iterator_to_array($dom->getElementsByTagName('img')) as $image) {
            $path=parse_url($image->getAttribute('src'),PHP_URL_PATH);
            $host=parse_url($image->getAttribute('src'),PHP_URL_HOST);
            $filename = basename($path ?? '');
            if (($host && $host!==parse_url(config('app.url'),PHP_URL_HOST)) || $path !== '/media/'.$filename
                || !preg_match(\App\Models\Media::FILENAME_PATTERN, $filename)
                || !($media=\App\Models\Media::where('filename',$filename)->first())) {
                $image->parentNode->removeChild($image); continue;
            }
            $image->setAttribute('src',$media->url); $image->setAttribute('width',(string)$media->width); $image->setAttribute('height',(string)$media->height);
        }
        $n=0;
        foreach((new \DOMXPath($dom))->query('//h2|//h3|//h4') as $heading) $heading->setAttribute('id','section-'.(++$n));
        return $this->contents($dom);
    }

    public function render(string $sanitizedHtml): string
    {
        $dom = $this->document($sanitizedHtml);
        $this->normalizeSpaces($dom);

        foreach (iterator_to_array($dom->getElementsByTagName('table')) as $table) {
            $region = $dom->createElement('div');
            $region->setAttribute('class', 'article-table-scroll');
            $region->setAttribute('role', 'region');
            $region->setAttribute('aria-label', 'Scrollable article table');
            $region->setAttribute('tabindex', '0');
            $table->parentNode->replaceChild($region, $table);
            $region->appendChild($table);
        }

        return $this->contents($dom);
    }

    private function document(string $html): \DOMDocument
    {
        $dom = new \DOMDocument();
        $dom->loadHTML('<?xml encoding="utf-8" ?><div id="article-root">'.$html.'</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);
        return $dom;
    }

    private function normalizeSpaces(\DOMDocument $dom): void
    {
        $xpath = new \DOMXPath($dom);
        foreach ($xpath->query('//text()[not(ancestor::pre or ancestor::code)]') as $text) {
            $text->nodeValue = str_replace(["\u{00A0}", "\u{202F}"], ' ', $text->nodeValue);
        }
    }

    private function contents(\DOMDocument $dom): string
    {
        $output = '';
        foreach ($dom->getElementById('article-root')->childNodes as $child) {
            $output .= $dom->saveHTML($child);
        }
        return $output;
    }
    public function toc(string $html): array {
        preg_match_all('~<h([234]) id="([^"]+)">(.*?)</h[234]>~su',$html,$matches,PREG_SET_ORDER);
        return array_map(fn($m)=>['level'=>$m[1],'id'=>$m[2],'text'=>html_entity_decode(strip_tags($m[3]))],$matches);
    }
}
