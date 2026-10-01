<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->projects() as $i => $project) {
            Project::updateOrCreate(['name' => $project['name']], $project + ['sort_order' => $i, 'published' => true]);
        }
    }

    private function text(string $label, string $body, ?string $lead = null): array
    {
        return ['type' => 'text', 'data' => compact('label', 'lead', 'body')];
    }

    private function list(string $label, array $items): array
    {
        return ['type' => 'list', 'data' => compact('label', 'items')];
    }

    /** Names, taglines, years, roles, kinds and colours from site-data.js; Tidepool's case study from Project.dc.html. */
    private function projects(): array
    {
        return [
            [
                'name' => 'Tidepool',
                'title_accent' => 'pool',
                'tagline' => 'A calmer inbox for dev teams. Fewer pings, more flow.',
                'intro' => 'A calmer inbox for dev teams. Fewer pings, more flow — and a Friday afternoon that actually feels like one.',
                'year' => '2025',
                'role' => 'Lead engineer',
                'kind' => 'Products',
                'color' => '#1F3A5F',
                'team' => '4 humans, 1 dog',
                'live_url' => 'https://tidepool.app',
                'sections' => [
                    $this->text('01 — THE ITCH',
                        "We didn't want another dashboard. We wanted one quiet place that knew what mattered — and could wait politely for everything else.",
                        'Our team was drowning in notifications. Every tool wanted our attention, and the important stuff got lost between a CI alert and a meme.'),
                    $this->text('02 — WHAT WE BUILT',
                        "A single inbox that pulls from GitHub, Slack, and your deploy pipeline, then sorts it into three piles: <em>now</em>, <em>today</em>, and <em>whenever</em>. No AI magic claims — just a small set of rules the team writes together.\n\nI led the backend and the sync engine, and argued (lovingly) for keeping the rules human-readable."),
                    ['type' => 'screenshots', 'data' => ['images' => [
                        ['image' => null, 'caption' => 'Screenshot — the three piles', 'bg' => '#EEE9DC'],
                        ['image' => null, 'caption' => 'Screenshot — writing a rule', 'bg' => '#C9A23F'],
                    ]]],
                    $this->text('03 — THE HARD PART',
                        'Sync. Always sync. Three APIs, three ideas of what "updated" means, and one very long week where every message showed up twice. We rebuilt the engine around an append-only log, and the duplicates politely disappeared.'),
                    ['type' => 'quote', 'data' => [
                        'quote' => 'Alireeza is the rare engineer who makes the room calmer when things break.',
                        'author' => 'Sara, Product lead at Tidepool',
                        'image' => null,
                    ]],
                    $this->list('04 — WHAT I LEARNED', [
                        'Boring architecture is a feature, not a phase.',
                        'Rules written by the whole team get followed by the whole team.',
                        'Ship the quiet version first. Loud features can wait.',
                    ]),
                ],
            ],
            [
                'name' => 'Hamsafar',
                'title_accent' => 'safar',
                'tagline' => 'Group trip planning that doesn’t end friendships.',
                'intro' => 'Group trip planning that doesn’t end friendships — one shared plan, one shared budget, and nobody stuck holding all the receipts.',
                'year' => '2024',
                'role' => 'Co-founder',
                'kind' => 'Products',
                'color' => '#C9A23F',
                'sections' => [
                    $this->text('01 — THE ITCH',
                        'Every group trip we planned lived in a chat thread with four hundred messages, three spreadsheets, and one person quietly paying for everything.',
                        'Planning a trip with friends should be the fun part. For us it was mostly scrolling.'),
                    $this->text('02 — WHAT WE BUILT',
                        "One shared plan per trip: dates, places, and a running budget that splits itself. Everyone can suggest, and the group votes with a simple <em>yes</em>, <em>maybe</em>, or <em>no</em>.\n\nI built the first version over a long weekend and spent the next year making it simpler."),
                    $this->list('03 — WHAT I LEARNED', [
                        'Money features need the most kindness in their copy.',
                        'A vote beats a debate, almost every time.',
                        'Your friends are your harshest and best beta testers.',
                    ]),
                ],
            ],
            [
                'name' => 'tiny-queue',
                'title_accent' => 'queue',
                'tagline' => 'A job queue small enough to read on a coffee break.',
                'intro' => 'A job queue small enough to read on a coffee break — a few hundred lines, one table, and no surprises.',
                'year' => '2023',
                'role' => 'Maintainer',
                'kind' => 'Open source',
                'color' => '#14263F',
                'sections' => [
                    $this->text('01 — THE ITCH',
                        'Most job queues are wonderful and enormous. I wanted one I could understand completely in the time it takes to drink a cup of chai.'),
                    $this->text('02 — WHAT WE BUILT',
                        "A queue that stores jobs in a single Postgres table and uses <em>SKIP LOCKED</em> to hand them out. Retries, delays, and a dead-letter table. That's it.\n\nPeople started using it in production, which was both lovely and slightly terrifying."),
                    $this->list('03 — WHAT I LEARNED', [
                        'Small code invites contributions. Big code invites issues.',
                        'Good docs are a feature you ship every day.',
                        'Saying no to features keeps the library readable.',
                    ]),
                ],
            ],
            [
                'name' => 'Chai Timer',
                'title_accent' => 'Timer',
                'tagline' => 'A focus timer that reminds you to go make tea.',
                'intro' => 'A focus timer that reminds you to go make tea — because the best breaks come with a warm cup.',
                'year' => '2023',
                'role' => 'Just me',
                'kind' => 'Side quests',
                'color' => '#C9A23F',
                'sections' => [
                    $this->text('01 — THE ITCH',
                        'I kept skipping breaks, then wondering why my afternoons felt like wading through soup. I needed something gentle that would tell me to stand up.'),
                    $this->text('02 — WHAT WE BUILT',
                        'A tiny timer with one opinion: after every focus block, it asks you to go make tea. No streaks, no guilt, no notifications beyond a soft kettle sound.'),
                    $this->list('03 — WHAT I LEARNED', [
                        'The smallest projects teach the most about finishing.',
                        'A friendly tone does more than any feature.',
                        'Side quests are allowed to stay small.',
                    ]),
                ],
            ],
            [
                'name' => 'Parvaz',
                'title_accent' => null,
                'tagline' => 'Flight alerts for families visiting home.',
                'intro' => 'Flight alerts for families visiting home — so nobody has to refresh an airline website at midnight again.',
                'year' => '2022',
                'role' => 'Backend engineer',
                'kind' => 'Products',
                'color' => '#1F3A5F',
                'sections' => [
                    $this->text('01 — THE ITCH',
                        'Families living abroad watch flight prices like weather. Parents want to visit, prices jump, and someone ends up checking five websites every night.'),
                    $this->text('02 — WHAT WE BUILT',
                        "A simple alert service: tell it the route and a rough month, and it sends one calm message when prices drop.\n\nI built the price-tracking backend and the scheduler that kept us polite to the airline APIs."),
                    $this->list('03 — WHAT I LEARNED', [
                        'Rate limits are a design constraint, not an afterthought.',
                        'One good alert beats ten noisy ones.',
                        'Build for the people who need it most, then everyone benefits.',
                    ]),
                ],
            ],
            [
                'name' => 'lint-kindly',
                'title_accent' => 'kindly',
                'tagline' => 'A linter that phrases errors like a kind senior dev.',
                'intro' => 'A linter that phrases errors like a kind senior dev — same rules, much nicer words.',
                'year' => '2022',
                'role' => 'Author',
                'kind' => 'Open source',
                'color' => '#14263F',
                'sections' => [
                    $this->text('01 — THE ITCH',
                        'Linter messages can read like a disappointed teacher. Juniors on my team were quietly scared of the CI output.'),
                    $this->text('02 — WHAT WE BUILT',
                        "A wrapper that rewrites common lint errors into friendly explanations, with a short <em>why</em> and an example fix.\n\nIt started as a joke in a team chat and became the most-starred thing I've written."),
                    $this->list('03 — WHAT I LEARNED', [
                        'Tone is part of the developer experience.',
                        'Explaining why beats telling what.',
                        'Jokes in team chats make surprisingly good roadmaps.',
                    ]),
                ],
            ],
        ];
    }
}
