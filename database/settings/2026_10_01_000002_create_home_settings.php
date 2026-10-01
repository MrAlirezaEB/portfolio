<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $defaults = [
            'hero_stats' => [
                ['label' => 'Currently', 'value' => 'Writing about boring tech'],
                ['label' => 'On air', 'value' => 'Six shows, one microphone'],
                ['label' => 'Status', 'value' => 'Open to good conversations'],
            ],
            'hero_intro' => 'Software engineer, chronic note-taker, podcast host. This is where I think out loud.',
            'hero_name' => 'Alir*ee*za',
            'hero_image' => null,
            'marquee' => ['Engineering', 'Career', 'Life abroad', 'Books', 'Startups', 'Long conversations', 'Boring tech', 'Good questions'],
            'doors_title' => 'Everything on my *desk* is a way in.',
            'doors_intro' => "Hover an object. Click it. It won't bite — the coffee might be hot though.",
            'doors' => [
                ['key' => 'writing', 'obj' => 'the book stack', 'title' => 'The blog', 'sub' => 'Essays, notes, half-baked ideas'],
                ['key' => 'podcasts', 'obj' => 'the microphone', 'title' => 'Podcasts', 'sub' => 'Six shows, press play anywhere'],
                ['key' => 'projects', 'obj' => 'the laptop', 'title' => 'Projects', 'sub' => 'Things I built with good people'],
                ['key' => 'about', 'obj' => 'the coffee cup', 'title' => 'Coffee chat', 'sub' => 'Who I am when I’m not typing'],
            ],
            'writing_title' => 'Notes from the *middle* of things.',
            'podcasts_title' => 'Six shows. One *curious* host.',
            'podcasts_intro' => 'Tech, careers, moving countries, books, startups, and long talks with interesting people. Press play — it follows you around the site.',
            'projects_title' => 'Things I made *with* people.',
            'about_text' => "I'm Alireeza. I write software for a living and write *about* software for fun. I like people more than frameworks, and good questions more than quick answers.",
            'about_image' => null,
            'about_now' => [
                ['k' => 'Reading', 'v' => 'The Pragmatic Programmer (again)'],
                ['k' => 'Building', 'v' => 'A tiny app for my mom'],
                ['k' => 'Learning', 'v' => 'Rust, reluctantly'],
                ['k' => 'Drinking', 'v' => 'Too much chai'],
            ],
            'work_title' => "Got an idea?\nLet's make it *real.*",
            'work_image' => null,
        ];

        foreach ($defaults as $key => $value) {
            $this->migrator->add("home.$key", $value);
        }
    }
};
