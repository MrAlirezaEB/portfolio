<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $intro = "I work with a small number of teams and people each year. If you're building something thoughtful — or just want a second pair of eyes — I'd love to hear about it.";

        $defaults = [
            'hero_title' => "Let's make\nsomething *good.*",
            'hero_image' => null,
            'intro' => $intro,
            'services' => [
                ['title' => 'Consulting & architecture', 'description' => 'Reviews, second opinions, and "should we really rewrite this?" conversations.'],
                ['title' => 'Talks & workshops', 'description' => 'Engineering culture, boring tech, and building careers without burning out.'],
                ['title' => 'Podcast guest spots', 'description' => 'On your show, or on one of mine. Either way, bring a good story.'],
                ['title' => 'Mentoring', 'description' => 'A few 1:1 slots a month for engineers finding their footing.'],
            ],
            'info' => [
                ['label' => 'EMAIL', 'value' => 'hello@alireeza.com', 'url' => 'mailto:hello@alireeza.com'],
                ['label' => 'REPLY TIME', 'value' => 'Within 2 days', 'url' => null],
                ['label' => 'TIME ZONE', 'value' => 'CET, flexible', 'url' => null],
                ['label' => 'ELSEWHERE', 'value' => 'LinkedIn · GitHub', 'url' => 'https://www.linkedin.com/in/alireeza'],
            ],
            'form_title' => 'Say hello',
            'form_subtitle' => 'Four fields. No sales call, promise.',
            'topics' => ['Consulting', 'A talk', 'Podcast', 'Mentoring', 'Just saying hi'],
            'when_options' => ['ASAP', 'This quarter', 'Just exploring'],
            'faq_title' => 'Questions people *actually* ask',
            'faqs' => [
                ['q' => 'Do you take on full-time roles?', 'a' => "Not right now — I'm happiest working with a few teams on focused engagements. But I love referring great people, so ask anyway."],
                ['q' => 'What does a consulting engagement look like?', 'a' => 'Usually a short kickoff call, a week or two of reading code and talking to your team, and a written summary with honest recommendations. No 80-slide decks.'],
                ['q' => 'Can I invite you to speak?', 'a' => 'Yes, please. I do a handful of talks a year, in English or Persian. Remote works, and in-person works if there is good food.'],
                ['q' => 'I just want to say hi. Is that okay?', 'a' => 'That is the best kind of message. Pick "Just saying hi" and go for it.'],
            ],
            'seo_title' => 'Contact',
            'seo_description' => $intro,
            'seo_image' => null,
        ];

        foreach ($defaults as $key => $value) {
            $this->migrator->add("contact.$key", $value);
        }
    }
};
