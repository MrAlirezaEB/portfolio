<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $blogIntro = 'Essays about building software, growing up (professionally, allegedly), moving countries, and the books that got me through it.';
        $podcastsIntro = 'Tech, careers, moving countries, books, startups, and long talks with people I admire. Pick a show — or just hit the big button and trust me.';
        $projectsIntro = "Each of these has a story — what we tried, what broke, and what I'd do differently. Pick one and pull up a chair.";

        $defaults = [
            'blog_title' => "Notes from the\n*middle* of things.",
            'blog_intro' => $blogIntro,
            'blog_image' => null,
            'newsletter_title' => 'New posts in your inbox. *No spam,* just occasional overthinking.',
            'newsletter_success' => "You're in. The first letter will arrive on a slow Sunday morning.",
            'blog_seo_title' => 'Writing',
            'blog_seo_description' => $blogIntro,
            'podcasts_title' => "Press play.\nLet's *talk.*",
            'podcasts_intro' => $podcastsIntro,
            'podcasts_image' => null,
            'podcasts_badges' => ['On air every other week', 'Guests welcome'],
            'podcasts_seo_title' => 'Podcasts',
            'podcasts_seo_description' => $podcastsIntro,
            'projects_title' => "Things I made\n*with* people.",
            'projects_intro' => $projectsIntro,
            'projects_seo_title' => 'Projects',
            'projects_seo_description' => $projectsIntro,
        ];

        foreach ($defaults as $key => $value) {
            $this->migrator->add("pages.$key", $value);
        }
    }
};
