<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class HomeSettings extends Settings
{
    public array $hero_stats;

    public string $hero_intro;

    public string $hero_name;

    public ?string $hero_image;

    public array $marquee;

    public string $doors_title;

    public string $doors_intro;

    public array $doors;

    public string $writing_title;

    public string $podcasts_title;

    public string $podcasts_intro;

    public string $projects_title;

    public string $about_text;

    public ?string $about_image;

    public array $about_now;

    public string $work_title;

    public ?string $work_image;

    public static function group(): string
    {
        return 'home';
    }
}
