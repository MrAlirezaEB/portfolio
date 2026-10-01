<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class AboutSettings extends Settings
{
    public string $hero_title;

    public string $hero_intro;

    public ?string $hero_image;

    public string $hero_badge;

    public array $chapters;

    public string $beliefs_title;

    public array $beliefs;

    public string $now_updated;

    public string $now_title;

    public string $now_intro;

    public array $now;

    public array $asks;

    public string $asks_hint;

    public string $cta_title;

    public ?string $seo_title;

    public ?string $seo_description;

    public ?string $seo_image;

    public static function group(): string
    {
        return 'about';
    }
}
