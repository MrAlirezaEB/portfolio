<?php

namespace Database\Seeders;

use App\Models\User;
use App\Settings\AboutSettings;
use App\Settings\GeneralSettings;
use App\Settings\HomeSettings;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/** Demo content from the design. Safe to re-run: rows are matched by title/name. */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Dev-only admin login. Production admins: `php artisan make:filament-user`.
        if (! app()->isProduction()) {
            User::updateOrCreate(
                ['email' => 'admin@example.com'],
                ['name' => 'Admin', 'password' => 'password'],
            );
        }

        $this->call([BlogSeeder::class, PodcastSeeder::class, ProjectSeeder::class]);

        $this->seedImages();
    }

    /** Copies the design's slot images to the public disk and points the settings at them. */
    private function seedImages(): void
    {
        foreach (glob(database_path('seeders/images/*.webp')) as $file) {
            Storage::disk('public')->put('seed/'.basename($file), file_get_contents($file));
        }

        $home = app(HomeSettings::class);
        $home->hero_image = 'seed/hero-c-character.webp';
        $home->save();

        $about = app(AboutSettings::class);
        $about->hero_image = 'seed/hero-b-cartoon.webp';
        $about->save();

        $general = app(GeneralSettings::class);
        $general->avatar = 'seed/hero-c-cartoon.webp';
        $general->seo_image = 'seed/hero-b-cartoon.webp'; // default og:image until a proper 1200x630 card is uploaded
        $general->save();
    }
}
