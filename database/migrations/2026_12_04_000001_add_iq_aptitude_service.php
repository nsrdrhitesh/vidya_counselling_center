<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::transaction(function () {
            $slug = 'iq-and-aptitude-testig';
            $title = 'IQ and Aptitude Testing';
            $existing = DB::table('services')->whereIn('slug', [$slug, 'iq-and-aptitude-testing'])
                ->orWhere('name', $title)->first();
            if ($existing) {
                $this->alias($slug, $existing->id);
            } elseif (!DB::table('service_slugs')->where('slug', $slug)->exists()) {
                $id = DB::table('services')->insertGetId([
                    'name' => $title,
                    'slug' => $slug,
                    'summary' => 'Explore questions about cognitive abilities, aptitudes and learning strengths.',
                    'body_html' => '<h2>Choosing an assessment</h2><p>Tell us what you would like to understand through testing. The centre can explain assessment options, who they are suitable for and what you can expect from the process.</p>',
                    'status' => 'published',
                    'featured' => true,
                    'display_order' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                DB::table('public_pages')->insert([
                    'reference' => 'service:'.$id,
                    'kind' => 'service',
                    'entity_id' => $id,
                    'title' => $title,
                    'path' => '/services/'.$slug,
                    'status' => 'published',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $marriage = DB::table('services')->where('slug', 'marriage-family-counselling')->value('id');
            if ($marriage) {
                $this->alias('marriage-family-counseling', $marriage);
            }
        });
    }

    private function alias(string $slug, int $serviceId): void
    {
        if (!DB::table('services')->where('slug', $slug)->exists()) {
            DB::table('service_slugs')->insertOrIgnore([
                'slug' => $slug,
                'service_id' => $serviceId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        throw new RuntimeException('Preserve edited production content; use a reviewed forward change.');
    }
};
