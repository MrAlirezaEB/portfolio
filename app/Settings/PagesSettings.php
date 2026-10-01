<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class PagesSettings extends Settings
{
    public string $blog_title;

    public string $blog_intro;

    public ?string $blog_image;

    public string $newsletter_title;

    public string $newsletter_success;

    public ?string $blog_seo_title;

    public ?string $blog_seo_description;

    public string $podcasts_title;

    public string $podcasts_intro;

    public ?string $podcasts_image;

    public array $podcasts_badges;

    public ?string $podcasts_seo_title;

    public ?string $podcasts_seo_description;

    public string $projects_title;

    public string $projects_intro;

    public ?string $projects_seo_title;

    public ?string $projects_seo_description;

    public static function group(): string
    {
        return 'pages';
    }
}
