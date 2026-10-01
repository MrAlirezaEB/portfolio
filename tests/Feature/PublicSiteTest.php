<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    // Seed per test: the in-memory DB is migrated once per process, so `$seed = true` would
    // only apply if this class happened to run first.
    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public'); // the seeder copies images to the public disk
        $this->seed();
        $this->withoutVite();
    }

    public static function pages(): array
    {
        return [
            'home' => ['/', 'Home', 'Alireeza — software engineer, writer, podcast host', 'WebSite'],
            'blog' => ['/blog', 'Blog/Index', 'Writing — Alireeza', 'Blog'],
            'post' => ['/blog/the-bug-that-taught-me-to-take-walks', 'Blog/Show', 'The bug that taught me to take walks — Alireeza', 'BlogPosting'],
            'podcasts' => ['/podcasts', 'Podcasts/Index', 'Podcasts — Alireeza', 'PodcastSeries'],
            'show' => ['/podcasts/stack-chai', 'Podcasts/Index', 'Stack & Chai — Alireeza', 'PodcastSeries'],
            'projects' => ['/projects', 'Projects/Index', 'Projects — Alireeza', 'CreativeWork'],
            'project' => ['/projects/tidepool', 'Projects/Show', 'Tidepool — Alireeza', 'CreativeWork'],
            'about' => ['/about', 'About', 'About — Alireeza', 'ProfilePage'],
            'contact' => ['/contact', 'Contact', 'Contact — Alireeza', 'FAQPage'],
        ];
    }

    #[DataProvider('pages')]
    public function test_public_page_renders_with_meta(string $url, string $component, string $title, string $ldType): void
    {
        $response = $this->get($url)
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component($component)->where('seo.title', $title));

        $seo = $response->viewData('page')['props']['seo'];
        $response->assertSee('<title>'.e($title).'</title>', false)
            ->assertSee('<meta name="description" content="'.e($seo['description']).'">', false)
            ->assertSee('<link rel="canonical" href="'.url($url).'">', false)
            ->assertSee('<meta property="og:title" content="'.e($title).'">', false)
            ->assertSee('<meta name="robots" content="index,follow">', false)
            ->assertSee('<script type="application/ld+json">', false);

        $types = collect($this->jsonLd($response->getContent()))->pluck('@type')->flatten();
        $this->assertContains('Person', $types);
        $this->assertContains($ldType, $types);
    }

    public function test_home_has_seeded_content(): void
    {
        $this->get('/')->assertInertia(fn (Assert $page) => $page
            ->where('featured.title', 'The bug that taught me to take walks')
            ->has('posts', 4)
            ->where('site.name', 'Alireeza'));
    }

    public function test_post_is_an_article(): void
    {
        $response = $this->get('/blog/the-bug-that-taught-me-to-take-walks')
            ->assertSee('<meta property="og:type" content="article">', false)
            ->assertSee('<meta property="article:published_time"', false);

        $posting = collect($this->jsonLd($response->getContent()))->firstWhere('@type', 'BlogPosting');
        $this->assertSame('The bug that taught me to take walks', $posting['headline']);
        $this->assertSame(url('/blog/the-bug-that-taught-me-to-take-walks'), $posting['mainEntityOfPage']);
    }

    public function test_episode_durations_are_iso_8601(): void
    {
        $response = $this->get('/podcasts/stack-chai');
        $series = collect($this->jsonLd($response->getContent()))->firstWhere('@type', 'PodcastSeries');

        $this->assertNotEmpty($series['episode']);
        $this->assertMatchesRegularExpression('/^PT(\d+H)?(\d+M)?(\d+S)?$/', $series['episode'][0]['duration']);
    }

    public function test_unknown_and_unpublished_content_is_404(): void
    {
        Post::where('slug', 'boring-technology-is-a-love-language')->update(['status' => 'draft']);
        Project::where('slug', 'tidepool')->update(['published' => false]);

        foreach (['/blog/nope', '/blog/boring-technology-is-a-love-language', '/projects/tidepool', '/podcasts/nope', '/nope'] as $url) {
            $this->get($url)
                ->assertNotFound()
                ->assertInertia(fn (Assert $page) => $page->component('Error')->where('status', 404))
                ->assertSee('<meta name="robots" content="noindex">', false)
                ->assertDontSee('rel="canonical"', false);
        }
    }

    public function test_sitemap_lists_content(): void
    {
        $response = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml');

        $xml = simplexml_load_string($response->getContent());
        $this->assertNotFalse($xml);
        $locs = array_map(fn ($url) => (string) $url->loc, iterator_to_array($xml->url, false));

        foreach (['/', '/blog', '/podcasts', '/projects', '/about', '/contact', '/blog/the-bug-that-taught-me-to-take-walks', '/podcasts/stack-chai', '/projects/tidepool'] as $path) {
            $this->assertContains(url($path), $locs);
        }
        $this->assertCount(6 + 10 + 6 + 6, $locs);
    }

    public function test_rss_feed(): void
    {
        $response = $this->get('/feed.xml')->assertOk()->assertHeader('Content-Type', 'application/rss+xml; charset=UTF-8');

        $xml = simplexml_load_string($response->getContent());
        $this->assertNotFalse($xml);
        $this->assertCount(10, $xml->channel->item);

        $first = $xml->channel->item[0];
        $this->assertSame(url('/blog/the-bug-that-taught-me-to-take-walks'), (string) $first->link);
        $this->assertSame((string) $first->link, (string) $first->guid);
        $this->assertStringContainsString('<h2>', (string) $first->children('content', true)->encoded);
    }

    public function test_robots_txt(): void
    {
        $this->get('/robots.txt')->assertOk()
            ->assertSee('Disallow: /')
            ->assertSee('Sitemap: '.url('/sitemap.xml'));

        $this->app['env'] = 'production';
        $this->get('/robots.txt')->assertSee("Disallow: /admin\n", false)->assertDontSee("Disallow: /\n", false);
    }

    public function test_admin_redirects_guests_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    private function jsonLd(string $html): array
    {
        preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $match);

        return json_decode($match[1], true, flags: JSON_THROW_ON_ERROR)['@graph'];
    }
}
