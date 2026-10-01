<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $defaults = [
            'site_name' => 'Alireeza',
            'author_tagline' => 'Writes code, then writes about it',
            'logo' => null,
            'avatar' => null,
            'email' => 'hello@alireeza.com',
            'notify_email' => null,
            'booking_status' => 'Booking from November',
            'booking_open' => true,
            'nav' => [
                ['label' => 'Writing', 'url' => '/blog'],
                ['label' => 'Podcasts', 'url' => '/podcasts'],
                ['label' => 'Projects', 'url' => '/projects'],
                ['label' => 'About', 'url' => '/about'],
            ],
            'cta_label' => 'Work with me',
            'cta_url' => '/contact',
            'socials' => [
                ['label' => 'GitHub', 'url' => 'https://github.com/alireeza'],
                ['label' => 'LinkedIn', 'url' => 'https://www.linkedin.com/in/alireeza'],
                ['label' => 'X', 'url' => 'https://x.com/alireeza'],
                ['label' => 'RSS', 'url' => '/feed.xml'],
            ],
            'footer_text' => 'Made with too much chai.',
            'seo_title' => 'Alireeza — software engineer, writer, podcast host',
            'seo_description' => 'A software engineer who writes things down, talks into microphones, and occasionally ships code that works on the first try.',
            'seo_image' => null,
            'twitter_handle' => null,
        ];

        foreach ($defaults as $key => $value) {
            $this->migrator->add("general.$key", $value);
        }
    }
};
