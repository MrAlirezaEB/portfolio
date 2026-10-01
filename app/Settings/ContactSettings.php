<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class ContactSettings extends Settings
{
    public string $hero_title;

    public ?string $hero_image;

    public string $intro;

    public array $services;

    public array $info;

    public string $form_title;

    public string $form_subtitle;

    public array $topics;

    public array $when_options;

    public string $faq_title;

    public array $faqs;

    public ?string $seo_title;

    public ?string $seo_description;

    public ?string $seo_image;

    public static function group(): string
    {
        return 'contact';
    }
}
