@props(['html'])

<div {{ $attributes->class('article-body') }}>
    {!! app(\App\Services\ArticleContent::class)->render($html ?? '') !!}
</div>
