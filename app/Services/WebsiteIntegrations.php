<?php

namespace App\Services;

use App\Models\{Post, Service, SocialInitiative, WebsiteScript};

class WebsiteIntegrations
{
    public const PLACEMENTS = ['head' => 'Head', 'body_start' => 'Body start', 'footer' => 'Footer', 'body_end' => 'Body end'];

    public const ROUTES = [
        'home' => 'Homepage',
        'services' => 'Services listing',
        'service' => 'All service details',
        'blog.index' => 'Blog listing',
        'blog.archive' => 'Blog archives',
        'blog.show' => 'All blog details',
        'initiative' => 'All initiative details',
        'our-story' => 'Our story',
        'client-stories' => 'Client stories',
        'reviews' => 'Reviews',
        'contact' => 'Contact',
        'privacy' => 'Privacy',
    ];

    public const RECORDS = [
        'service' => [Service::class, 'name', 'Individual services'],
        'blog.show' => [Post::class, 'title', 'Individual blog posts'],
        'initiative' => [SocialInitiative::class, 'title', 'Individual initiatives'],
    ];

    public function forPage(?string $route, ?int $recordId): array
    {
        if (!isset(self::ROUTES[$route])) {
            return [];
        }

        $scripts = WebsiteScript::where('enabled', true)->orderBy('priority')->orderBy('id')->get();
        $groups = [];
        $seen = [];
        foreach (self::PLACEMENTS as $placement => $label) {
            foreach ($scripts as $script) {
                if ($script->placement !== $placement || !$this->matches($script, $route, $recordId)) {
                    continue;
                }
                try {
                    $tags = app(WebsiteSnippet::class)->tags($script->content, $placement, $script->strategy);
                } catch (\InvalidArgumentException) {
                    continue;
                }
                foreach ($tags as $tag) {
                    $key = $tag;
                    if (preg_match('/^<script\s[^>]*\bsrc="([^"]+)"/', $tag, $source)) {
                        $key = 'external:'.$source[1];
                    }
                    if (!isset($seen[$key])) {
                        $groups[$placement][] = $tag;
                        $seen[$key] = true;
                    }
                }
            }
        }

        return $groups;
    }

    private function matches(WebsiteScript $script, string $route, ?int $recordId): bool
    {
        return $script->scope === 'global' || ($script->scope === 'selected' &&
            (in_array($route, $script->targets ?? [], true) ||
                ($recordId !== null && in_array($route.':'.$recordId, $script->targets ?? [], true))));
    }
}
