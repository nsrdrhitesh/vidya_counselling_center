<?php

namespace App\Services;

use InvalidArgumentException;

class WebsiteSnippet
{
    public function tags(string $source, string $placement, string $strategy): array
    {
        $source = trim($source);
        if ($source === '') {
            $this->invalid();
        }
        if (!str_starts_with($source, '<')) {
            if (preg_match('~</?script\b|<!--~i', $source) || $strategy !== 'normal') {
                $this->invalid();
            }
            return ['<script>'.$source.'</script>'];
        }

        $tags = [];
        while ($source !== '') {
            if (preg_match('~^<!--(?:(?!-->).)*-->~s', $source, $match)) {
                // Provider labels are optional and do not affect execution.
            } elseif (preg_match('~^<script\b([^>]*)>(.*?)</script\s*>~is', $source, $match)) {
                if (preg_match('~<script\b|<!--~i', $match[2])) {
                    $this->invalid();
                }
                $attributes = $this->attributes($match[1], ['src', 'async', 'defer', 'type', 'integrity', 'crossorigin', 'referrerpolicy']);
                if (isset($attributes['type']) && !in_array(strtolower($attributes['type']), ['text/javascript', 'application/javascript', 'module'], true)) {
                    $this->invalid();
                }
                if (isset($attributes['src'])) {
                    if (trim($match[2]) !== '') {
                        $this->invalid();
                    }
                    if ($strategy !== 'normal') {
                        unset($attributes['async'], $attributes['defer']);
                        $attributes[$strategy] = '';
                    }
                } elseif (isset($attributes['async']) || isset($attributes['defer'])) {
                    $this->invalid();
                }
                $tags[] = '<script'.$this->encodeAttributes($attributes).'>'.$match[2].'</script>';
            } elseif ($placement !== 'head' && preg_match('~^<noscript>\s*<(iframe|img)\b([^>]*)>\s*(?:</iframe>\s*)?</noscript>~i', $source, $match)) {
                $tag = strtolower($match[1]);
                $attributes = $this->attributes(rtrim(trim($match[2]), '/'), ['src', 'height', 'width', 'style', 'title', 'alt']);
                if (!isset($attributes['src']) || (isset($attributes['style']) &&
                    !preg_match('/^(?:display\s*:\s*none|visibility\s*:\s*hidden)(?:\s*;\s*(?:display\s*:\s*none|visibility\s*:\s*hidden))*\s*;?$/iD', $attributes['style']))) {
                    $this->invalid();
                }
                $tags[] = '<noscript><'.$tag.$this->encodeAttributes($attributes).'>'.($tag === 'iframe' ? '</iframe>' : '').'</noscript>';
            } else {
                $this->invalid();
            }
            $source = ltrim(substr($source, strlen($match[0])));
        }

        if (!$tags || ($strategy !== 'normal' && !array_filter($tags, fn ($tag) => str_starts_with($tag, '<script ') && str_contains($tag, ' src=')))) {
            $this->invalid();
        }
        return $tags;
    }

    private function attributes(string $input, array $allowed): array
    {
        $attributes = [];
        while (trim($input) !== '') {
            if (!preg_match("/^\s*([a-z]+)(?:\s*=\s*(?:\"([^\"]*)\"|'([^']*)'|([^\s\"'=<>]+)))?/i", $input, $match, PREG_UNMATCHED_AS_NULL)) {
                $this->invalid();
            }
            $key = strtolower($match[1]);
            $value = html_entity_decode(($match[2] ?? $match[3] ?? $match[4] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if (!in_array($key, $allowed, true) || isset($attributes[$key])) {
                $this->invalid();
            }
            if ($key === 'src' && (!filter_var($value, FILTER_VALIDATE_URL) ||
                parse_url($value, PHP_URL_SCHEME) !== 'https' || preg_match('/[\x00-\x20\\\\]/', $value) ||
                parse_url($value, PHP_URL_USER) !== null || parse_url($value, PHP_URL_PASS) !== null)) {
                throw new InvalidArgumentException('External source URLs must use HTTPS and omit credentials.');
            }
            if (in_array($key, ['width', 'height'], true) && !preg_match('/^\d{1,3}$/D', $value)) {
                $this->invalid();
            }
            $attributes[$key] = $value;
            $input = substr($input, strlen($match[0]));
        }
        return $attributes;
    }

    private function encodeAttributes(array $attributes): string
    {
        ksort($attributes);
        $result = '';
        foreach ($attributes as $key => $value) {
            $result .= ' '.$key.(in_array($key, ['async', 'defer'], true) ? '' : '="'.e($value).'"');
        }
        return $result;
    }

    private function invalid(): never
    {
        throw new InvalidArgumentException('Use JavaScript, script tags, or a body noscript iframe or image. Check the attributes and load strategy.');
    }
}
