<?php

namespace Database\Seeders;

use App\Models\Show;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class PodcastSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->shows() as $i => [$name, $topic, $bg, $fg, $description, $episodes]) {
            $slug = Str::slug($name);

            $show = Show::updateOrCreate(['name' => $name], [
                'topic' => $topic,
                'description' => $description,
                'bg_color' => $bg,
                'fg_color' => $fg,
                'links' => [
                    ['label' => 'Apple Podcasts', 'url' => "https://podcasts.apple.com/podcast/{$slug}"],
                    ['label' => 'Spotify', 'url' => "https://open.spotify.com/show/{$slug}"],
                    ['label' => 'RSS', 'url' => "https://feeds.alireeza.com/{$slug}.xml"],
                ],
                'sort_order' => $i,
            ]);

            foreach ($episodes as [$number, $title, $duration, $date]) {
                $show->episodes()->updateOrCreate(['number' => $number], [
                    'title' => $title,
                    'duration' => $duration,
                    'published_on' => Carbon::parse("{$date} 2026"),
                ]);
            }
        }
    }

    /** Copy from the design's site-data.js. Episode numbers are sequential, so the top one is the show's count. */
    private function shows(): array
    {
        return [
            ['Stack & Chai', 'Tech & engineering', '#F7F4EC', '#14263F', 'Engineering stories over a hot cup — architecture, tools, and the humans behind the code.', [
                [48, 'Are microservices still a personality trait?', '52:10', 'Sep 24'],
                [47, 'Postgres can probably do that', '46:22', 'Sep 10'],
                [46, 'On-call without losing your mind', '39:40', 'Aug 27'],
                [45, 'The joy of deleting code', '41:05', 'Aug 13'],
            ]],
            ['Level Up, Slowly', 'Career & growth', '#C9A23F', '#14263F', 'Honest conversations about growing a career without burning out on the way.', [
                [31, 'Getting promoted without becoming a meeting', '41:32', 'Sep 20'],
                [30, 'Saying no to your manager (nicely)', '38:14', 'Sep 06'],
                [29, 'Imposter syndrome, but make it useful', '44:50', 'Aug 23'],
                [28, 'Your first 90 days', '35:27', 'Aug 09'],
            ]],
            ['Two Suitcases', 'Life & migration', '#1F3A5F', '#F7F4EC', 'On leaving home, building a new one, and everything that fits in between.', [
                [22, 'The first winter', '37:05', 'Sep 15'],
                [21, 'Making friends after 30', '42:18', 'Aug 30'],
                [20, 'Paperwork, patience, and panic', '33:46', 'Aug 16'],
                [19, "Cooking mom's recipes from memory", '29:58', 'Aug 02'],
            ]],
            ['Margin Notes', 'Books', '#EEE9DC', '#14263F', 'One book per episode, read slowly, argued about kindly.', [
                [19, 'Thinking in Systems, with a highlighter and regret', '44:48', 'Sep 12'],
                [18, 'A Philosophy of Software Design', '51:02', 'Aug 22'],
                [17, "Books I quit (and why that's fine)", '32:30', 'Aug 01'],
                [16, 'Reading Rumi as an engineer', '40:11', 'Jul 11'],
            ]],
            ['Ship It Scared', 'Startups & product', '#C9A23F', '#14263F', 'Building products when you are not sure — which is always.', [
                [27, 'MVPs, but actually minimum', '49:20', 'Sep 18'],
                [26, 'Pricing is a feeling', '43:03', 'Sep 04'],
                [25, "Talking to users when you're shy", '37:55', 'Aug 21'],
                [24, "The pivot we didn't make", '45:40', 'Aug 07'],
            ]],
            ['The Guest Room', 'Conversations', '#F7F4EC', '#14263F', 'Long, unhurried talks with people I admire. Bring snacks.', [
                [60, 'A designer who codes, a coder who draws', '65:12', 'Sep 26'],
                [59, 'Building a company from a village', '58:31', 'Sep 12'],
                [58, 'The accidental engineering manager', '61:07', 'Aug 29'],
                [57, 'Open source and burnout', '54:49', 'Aug 15'],
            ]],
        ];
    }
}
