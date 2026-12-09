<?php

namespace App\Http\Controllers;

use App\Models\{Activity, Media, SocialInitiative};
use App\Services\InitiativeSchema;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SocialInitiativeController extends Controller
{
    public function index()
    {
        return view('centre.initiatives', [
            'items' => SocialInitiative::orderBy('display_order')->orderBy('id')->paginate(15),
        ]);
    }

    public function create()
    {
        return $this->form(new SocialInitiative);
    }

    public function edit(SocialInitiative $initiative)
    {
        return $this->form($initiative);
    }

    private function form(SocialInitiative $initiative)
    {
        $media = Media::latest()->limit(100)->get();
        if ($initiative->media && !$media->contains($initiative->media)) {
            $media->prepend($initiative->media);
        }

        return view('centre.initiative-form', compact('initiative', 'media'));
    }

    public function store(Request $request)
    {
        return $this->save($request, new SocialInitiative);
    }

    public function update(Request $request, SocialInitiative $initiative)
    {
        return $this->save($request, $initiative);
    }

    private function save(Request $request, SocialInitiative $initiative)
    {
        $values = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:180', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/D'],
            'media_id' => ['nullable', 'integer', 'exists:media,id'],
            'short_description' => ['bail', 'required', 'string', 'max:60000', function ($attribute, $value, $fail) {
                if (preg_match_all('/\S+/u', $value) > 500) {
                    $fail('The short description may contain at most 500 words.');
                }
            }],
            'detailed_content' => ['nullable', 'string', 'max:50000'],
            'manual_schema' => ['nullable', 'string', 'max:12000', function ($attribute, $value, $fail) {
                try {
                    app(InitiativeSchema::class)->parse($value);
                } catch (\InvalidArgumentException $exception) {
                    $fail($exception->getMessage());
                }
            }],
            'is_published' => ['required', 'boolean'],
            'display_order' => ['nullable', 'integer', 'between:0,100000'],
        ]);

        $saved = DB::transaction(function () use ($initiative, $values) {
            DB::table('staff_locks')->where('id', 1)->lockForUpdate()->first();
            $item = $initiative->exists ? SocialInitiative::whereKey($initiative->id)->lockForUpdate()->firstOrFail() : $initiative;
            $image = $values['media_id'] ?? null;
            if ($values['is_published']) {
                $media = Media::find($image);
                if (!$media?->isAvailable() || blank($media->alt)) {
                    throw ValidationException::withMessages(['media_id' => 'Choose an available image with descriptive alternative text before publishing.']);
                }
            }

            $previous = $item->slug;
            $slug = $values['slug'] ?? $previous;
            if (!$slug) {
                $base = rtrim(Str::limit(Str::slug($values['title']), 165, ''), '-') ?: 'initiative';
                $slug = $base;
                for ($suffix = 2; $this->slugReserved($slug, $item); $suffix++) {
                    $slug = $base.'-'.$suffix;
                }
            } elseif ($this->slugReserved($slug, $item)) {
                throw ValidationException::withMessages(['slug' => 'This current or historical URL is already reserved.']);
            }

            $item->fill(array_replace($values, [
                'slug' => $slug,
                'media_id' => $image,
                'detailed_content' => $values['detailed_content'] ?? null,
                'display_order' => $values['display_order'] ?? 0,
            ]))->save();

            $history = DB::table('social_initiative_slugs');
            if ($previous && $previous !== $slug) {
                $history->insert(['slug' => $previous, 'social_initiative_id' => $item->id]);
            }
            DB::table('social_initiative_slugs')->where('slug', $slug)->where('social_initiative_id', $item->id)->delete();
            Activity::record('Social initiative saved', 'Social initiative #'.$item->id);

            return $item;
        });

        return redirect()->route('initiatives-admin.edit', $saved)->with('success', 'Social initiative saved.');
    }

    private function slugReserved(string $slug, SocialInitiative $item): bool
    {
        return SocialInitiative::withTrashed()->where('slug', $slug)
            ->when($item->exists, fn ($query) => $query->whereKeyNot($item->id))->exists()
            || DB::table('social_initiative_slugs')->where('slug', $slug)
                ->when($item->exists, fn ($query) => $query->where('social_initiative_id', '!=', $item->id))->exists();
    }

    public function destroy(SocialInitiative $initiative)
    {
        $initiative->delete();
        Activity::record('Social initiative archived', 'Social initiative #'.$initiative->id);

        return redirect()->route('initiatives-admin.index')->with('success', 'Social initiative removed.');
    }

    public function detail(string $slug)
    {
        $item = SocialInitiative::published()->with('media')->where('slug', $slug)->first();
        if (!$item) {
            $id = DB::table('social_initiative_slugs')->where('slug', $slug)->value('social_initiative_id');
            $item = $id ? SocialInitiative::published()->with('media')->find($id) : null;
        }
        abort_unless($item?->isShowcaseReady() && $item->hasDetails(), 404);

        if ($item->slug !== $slug) {
            return redirect($item->public_url, 301);
        }

        try {
            $schema = app(InitiativeSchema::class)->parse($item->manual_schema);
        } catch (\InvalidArgumentException) {
            $schema = null;
        }

        return response()->view('public.initiative', ['initiative' => $item, 'initiativeSchema' => $schema])->header('Cache-Control', 'private, no-store');
    }
}
