<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class GeneralSettings extends Settings
{
    public string $site_name;

    public string $author_tagline;

    public ?string $logo;

    public ?string $avatar;

    public string $email;

    public ?string $notify_email;

    public string $booking_status;

    public bool $booking_open;

    public array $nav;

    public string $cta_label;

    public string $cta_url;

    public array $socials;

    public string $footer_text;

    public string $seo_title;

    public string $seo_description;

    public ?string $seo_image;

    public ?string $twitter_handle;

    public static function group(): string
    {
        return 'general';
    }
}
