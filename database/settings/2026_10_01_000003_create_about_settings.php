<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        // image_alt doubles as the placeholder caption: a chapter shows an image box when it has an image or an alt.
        $chapter = fn ($year, $title, $body, $alt = null, $highlight = false) => compact('year', 'title', 'body') + ['image' => null, 'image_alt' => $alt, 'highlight' => $highlight];

        $defaults = [
            'hero_title' => "Hi again.\nGrab a *chair.*",
            'hero_intro' => "I'm Alireeza — a software engineer, a chronic note-taker, and the host of more podcasts than is probably healthy. This page isn't a résumé. It's the story.",
            'hero_image' => null,
            'hero_badge' => 'Tea over coffee. Fight me.',
            'chapters' => [
                $chapter("'04", 'The kid who broke the family PC', "Twice. The second time I fixed it, and something clicked. My parents still don't know about the first time.", 'Cartoon — kid Alireeza & an old PC'),
                $chapter("'14", 'First job, first outage', 'Week two. I took down the staging server and learned the most important engineering skill: saying "that was me" out loud, quickly.'),
                $chapter("'19", 'Two suitcases', 'Moved countries with more books than clothes. Learned a new language, a new city, and that homesickness comes in waves — like good PR reviews.', 'Cartoon — at the airport with two suitcases'),
                $chapter("'21", 'Pressed record', 'Started a podcast to talk to people I admired. It went well enough that I started five more. Send help (or guests).'),
                $chapter('Now', 'Building, writing, talking', 'Working with a few teams I really like, writing every other week, and trying to keep my plants alive.', 'Cartoon — at the desk today', true),
            ],
            'beliefs_title' => 'Things I *believe*',
            'beliefs' => [
                ['title' => 'People over frameworks.', 'body' => 'The stack changes every year. The people you build with are the whole point.'],
                ['title' => 'Good questions beat quick answers.', 'body' => 'Asking "why?" one more time has saved more projects than any tool.'],
                ['title' => 'Write it down.', 'body' => "If it's not written, it didn't happen — and you'll have to figure it out again."],
                ['title' => 'Leave the campsite nicer.', 'body' => 'Code, teams, conversations. Small kindness compounds.'],
            ],
            'now_updated' => 'September 2026',
            'now_title' => "What I'm up to *this month*",
            'now_intro' => "A small, honest snapshot. If it's out of date, that means I'm having too much fun to update it.",
            'now' => [
                ['k' => 'Reading', 'v' => 'The Pragmatic Programmer (again) and a very slow Hafez'],
                ['k' => 'Building', 'v' => 'A tiny recipe app for my mom'],
                ['k' => 'Learning', 'v' => 'Rust, reluctantly. Pottery, enthusiastically.'],
                ['k' => 'Recording', 'v' => 'Season 3 of Two Suitcases'],
                ['k' => 'Drinking', 'v' => 'Too much chai. Always.'],
            ],
            'asks' => [
                ['label' => 'Persian poetry', 'note' => 'Hafez for heartbreak, Rumi for Mondays, Khayyam for when the build fails.'],
                ['label' => 'Making chai properly', 'note' => 'Loose leaf, a little cardamom, and patience. Tea bags are a cry for help.'],
                ['label' => 'Boring databases', 'note' => 'I will talk about Postgres at parties. I have been asked to stop.'],
                ['label' => 'Moving countries', 'note' => 'Happy to share what helped — and what I wish someone had told me.'],
                ['label' => 'Podcast gear', 'note' => 'Spoiler: a good room matters more than an expensive microphone.'],
                ['label' => 'Backgammon', 'note' => 'Undefeated against my dad. Heavily defeated by my mom.'],
                ['label' => 'Career detours', 'note' => 'The best things in my career were never on the plan.'],
                ['label' => 'Houseplants', 'note' => 'Currently keeping 11 alive. Mostly.'],
            ],
            'asks_hint' => 'Tap one. I have opinions.',
            'cta_title' => "That's me. *Your turn.*",
            'seo_title' => 'About',
            'seo_description' => "I'm Alireeza — a software engineer, a chronic note-taker, and the host of more podcasts than is probably healthy. This page isn't a résumé. It's the story.",
            'seo_image' => null,
        ];

        foreach ($defaults as $key => $value) {
            $this->migrator->add("about.$key", $value);
        }
    }
};
