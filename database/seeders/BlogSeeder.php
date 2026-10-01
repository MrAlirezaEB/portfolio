<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = collect(['Engineering', 'Career', 'Life', 'Books', 'Startups'])
            ->mapWithKeys(fn ($name, $i) => [$name => Category::updateOrCreate(['name' => $name], ['sort_order' => $i])]);

        foreach ($this->posts() as [$tag, $title, $excerpt, $date, $minutes, $body]) {
            $featured = $title === 'The bug that taught me to take walks';

            Post::updateOrCreate(['title' => $title], [
                'category_id' => $categories[$tag]->id,
                'excerpt' => $excerpt,
                'body' => $body,
                'featured' => $featured,
                'status' => 'published',
                'published_at' => Carbon::parse($date.' 09:00'),
                'reading_time' => $minutes,
                'tags' => [strtolower($tag)],
                'reactions' => $featured ? ['yes' => 128, 'kinda' => 17, 'cartoons' => 64] : null,
            ]);
        }
    }

    /** [category, title, excerpt, date, minutes, markdown body] — copy from the design's site-data.js. */
    private function posts(): array
    {
        return [
            ['Life', 'The bug that taught me to take walks', "Three days, one missing semicolon's spiritual cousin, and the surprisingly good debugging tool that is a park bench.", 'Sep 18, 2026', 6, $this->featuredBody()],
            ['Career', "Why I stopped chasing 'senior' and started chasing curiosity", 'Titles are nice. Being the person who asks the weird question in standup is nicer.', 'Sep 02, 2026', 8, <<<'MD'
For a few years, my whole career plan fit on a sticky note: get the "senior" title. I got it. Nothing changed, except my email signature.

What did change things was a habit I picked up by accident: asking the slightly weird question in standup. "Why does this job run at 3am?" "Who actually reads this report?" Half the time the answer was boring. The other half, we deleted something.

## Curiosity scales better than titles

A title tells people what you are allowed to decide. Curiosity tells them what you are willing to understand. The second one compounds.

These days I measure a good week by how many things I understand better than I did on Monday. The title can catch up when it wants.
MD],
            ['Engineering', 'Boring technology is a love language', 'Choosing Postgres again is not a lack of imagination. It is a gift to future you.', 'Aug 21, 2026', 5, <<<'MD'
Every new project comes with a small temptation: this time, let's try the shiny thing. A new database, a new queue, a new way to deploy.

I have learned to say no to most of it. Not because new tools are bad, but because every unfamiliar part is a question someone will have to answer at 2am.

## The gift you give future you

Postgres, a boring web framework, and a cron job will take you surprisingly far. When something breaks, there are ten years of answers waiting for you.

Choosing boring technology is not a lack of imagination. It is saving your imagination for the problem you are actually trying to solve.
MD],
            ['Life', 'Notes from starting over in a new country', 'Two suitcases, one very confused cat, and a lot of learning to say "sorry, again?"', 'Aug 04, 2026', 11, <<<'MD'
I moved countries with two suitcases, more books than clothes, and a cat who still has not forgiven me for the flight.

The first months were mostly paperwork and the phrase "sorry, again?" I said it to cashiers, to neighbours, and once, memorably, to my own manager.

## Homesickness comes in waves

Some weeks you feel completely at home. Then a smell from a bakery knocks you flat. Both are normal, and both pass.

What helped most was small routines: the same café on Saturdays, a weekly call home, and cooking my mother's recipes from memory, badly at first.
MD],
            ['Books', 'Five books that made me a kinder code reviewer', 'None of them are about code. All of them are about people.', 'Jul 19, 2026', 4, <<<'MD'
The books that changed how I review code are not about code at all. They are about listening, about patience, and about assuming good intent.

Each one taught me something small: ask before you tell, praise in specifics, and remember that the person on the other side of the diff had a long day too.

A review is a conversation, not a verdict. These books helped me remember that on the days I forgot.
MD],
            ['Startups', 'The MVP that was secretly a spreadsheet', 'Our first hundred users never knew. They were very happy. We were very tired.', 'Jul 02, 2026', 7, <<<'MD'
Our first product had a lovely landing page, a signup form, and behind it, a shared spreadsheet and three very tired founders.

Every request came in, one of us did the work by hand, and the user got a nice email. Our first hundred users never knew. They were very happy.

## What the spreadsheet taught us

We learned which features people actually used before we wrote a single line of backend code. Most of our big ideas turned out not to matter.

When we finally built the real thing, it was small, and it was right. The spreadsheet still exists. We keep it for sentimental reasons.
MD],
            ['Engineering', 'I deleted 4,000 lines of code and nobody noticed', 'The best pull request of my career was almost entirely red.', 'Jun 14, 2026', 6, <<<'MD'
The best pull request of my career was almost entirely red. Four thousand lines, gone, and not a single bug report afterwards.

It started with a feature flag nobody remembered adding, guarding a feature nobody remembered using. One question led to another, and the whole module turned out to be unreachable.

## Deleting is a feature

Code you remove can never break, never need a security patch, and never confuse a new teammate. It is the cheapest maintenance there is.

These days I keep a little list of things I suspect we can delete. It is my favourite backlog.
MD],
            ['Career', 'How to ask for help without apologizing three times', 'A small script for a big fear.', 'May 28, 2026', 5, <<<'MD'
For years, my requests for help started with "sorry to bother you" and ended with "sorry, I know you're busy". The middle was mostly apology too.

Here is the small script I use now: what I am trying to do, what I have tried, and where I am stuck. No apologies needed. It respects everyone's time, including mine.

Asking for help is not a weakness. It is how teams stay fast. The people I admire most ask the most questions.
MD],
            ['Life', 'What my grandmother taught me about code review', 'She never saw a line of code. She did review a lot of my homework.', 'May 09, 2026', 6, <<<'MD'
My grandmother never saw a line of code. She did, however, review a lot of my homework, with a red pen and a cup of tea.

She always started with something she liked. Then one thing to fix, never five. Then she asked me to explain my answer, and usually I found the mistake myself.

## The same rules still work

Start kind. Pick the one comment that matters most. Ask questions instead of giving orders.

I think about her red pen every time I open a pull request. It makes me a slower reviewer, and a much better one.
MD],
            ['Books', 'Reading slowly on purpose', 'Twelve books a year, fully digested, beats fifty skimmed.', 'Apr 22, 2026', 4, <<<'MD'
I used to chase reading goals: fifty books a year, a neat little progress bar, and almost nothing I could remember by December.

Now I read about twelve, slowly, with a pencil. I write a page of notes for each one and argue with the author in the margins.

Twelve books, fully digested, have changed how I think far more than fifty skimmed ever did.
MD],
        ];
    }

    /** Full article from the design (Article.dc.html). */
    private function featuredBody(): string
    {
        return <<<'MD'
It was a Tuesday, which is important only because nothing interesting is supposed to happen on a Tuesday. A payment job that had run quietly for two years started failing — not always, just often enough to be rude.

I did what every engineer does. I added logs. Then more logs. Then I added logs to the logs. By Thursday I had a terminal full of timestamps and a head full of static, and I was no closer to knowing why.

## The part where I gave up (briefly)

Around 4pm I closed the laptop, mostly out of spite. I walked to the park near our office, sat on a bench, and watched a man try to convince his dog that the ball was, in fact, worth returning.

> "The bug wasn't in the code I was staring at. It was in the assumption I'd stopped noticing."

Somewhere between the dog's third refusal and the man's fourth sigh, it clicked: the job wasn't failing randomly. It failed whenever two retries landed in the same second — because we'd been using the timestamp as an idempotency key.

```js
// what we had (oops)
const key = `pay_${Date.now()}`;

// what we needed
const key = `pay_${order.id}_${attempt}`;
```

<aside class="callout" data-placeholder="Cartoon — lightbulb moment">
<p>Moral of the story, if you need one: your brain keeps debugging after you stop typing. Give it some fresh air to work with.</p>
</aside>

## What I do now

- If I've been stuck for more than an hour, I leave the desk. No phone.
- I write down the assumptions I'm making — especially the boring ones.
- I explain the bug out loud to someone. A rubber duck works. A dog works better.

The fix was one line. The lesson took three days. I think that's a fair trade.
MD;
    }
}
