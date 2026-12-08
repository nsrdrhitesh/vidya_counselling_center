<?php

namespace App\Models;

use Illuminate\Database\Eloquent\{Builder, Model, SoftDeletes};
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SocialInitiative extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function media(): BelongsTo
    {
        return $this->belongsTo(Media::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->whereNotNull('media_id');
    }

    public function hasDetails(): bool
    {
        return filled($this->detailed_content);
    }

    public function isShowcaseReady(): bool
    {
        return $this->is_published && !$this->trashed() && $this->media?->isAvailable();
    }

    public function getPublicUrlAttribute(): string
    {
        return route('initiative', $this->slug);
    }
}
