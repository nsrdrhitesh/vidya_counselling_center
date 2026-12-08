<?php

namespace App\Services;

use App\Models\Media;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class HeroMedia
{
    public function saveSettings(WebsiteSettings $settings, array $values): void
    {
        DB::transaction(function () use ($settings, $values) {
            if (!array_key_exists('hero_media_id', $values)) {
                $settings->save($values);
                return;
            }

            $setting = DB::table('site_settings')->where('key', 'hero_media_id');
            DB::table('site_settings')->insertOrIgnore(['key' => 'hero_media_id', 'value' => '']);
            $previous = $setting->lockForUpdate()->value('value');
            $next = $values['hero_media_id'];
            if ($next && !Media::find($next)?->isAvailable()) {
                throw ValidationException::withMessages(['hero_media_id' => 'This image is unavailable. Choose another image or select No image.']);
            }

            $settings->save($values);
            if ($previous && (string) $previous !== (string) $next) {
                $this->removeUnusedUpload($previous);
            }
        });
    }

    private function removeUnusedUpload(string $id): void
    {
        $media = Media::whereKey($id)->lockForUpdate()->first();
        if (!$media || !str_starts_with($media->filename, 'hero-')
            || !preg_match(Media::FILENAME_PATTERN, $media->filename)) {
            return;
        }

        $filename = '%'.$media->filename.'%';
        if (DB::table('site_settings')->whereIn('key', ['hero_media_id', 'founder_media_id', 'logo_media_id', 'default_social_image'])->where('value', $id)->exists()
            || DB::table('site_settings')->where('value', 'like', $filename)->exists()) {
            return;
        }

        foreach (['posts', 'services', 'client_stories', 'social_initiatives'] as $table) {
            if (DB::table($table)->where('media_id', $id)->exists()) {
                return;
            }
        }
        foreach (['posts', 'services'] as $table) {
            if (DB::table($table)->whereAny(['body_html', 'body_delta', 'og_image', 'manual_schema'], 'like', $filename)->exists()) {
                return;
            }
        }
        foreach (['post_revisions', 'post_working_copies'] as $table) {
            if (DB::table($table)->where('snapshot', 'like', $filename)->orWhereIn('snapshot->media_id', [$media->id, $id])->exists()) {
                return;
            }
        }
        if (DB::table('client_stories')->where('story_html', 'like', $filename)->exists()
            || DB::table('faqs')->where('answer_html', 'like', $filename)->exists()) {
            return;
        }

        $media->delete();
        $path = 'blog-media/'.$media->filename;
        DB::afterCommit(fn () => Storage::disk('local')->delete([$path, $path.'.w640', $path.'.w1200']));
    }
}
