<?php

namespace App\Http\Controllers;

use App\Models\Episode;
use App\Models\Post;
use App\Models\Project;
use App\Models\Show;
use App\Settings\ContactSettings;
use App\Settings\GeneralSettings;
use App\Settings\HomeSettings;
use App\Support\JsonLd;
use App\Support\Media;
use App\Support\Seo;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(HomeSettings $home, ContactSettings $contact, GeneralSettings $general): Response
    {
        $featured = Post::published()->with('category')->where('featured', true)->latest('published_at')->first();

        return Inertia::render('Home', [
            'home' => Media::resolve($home->toArray()),
            'featured' => $featured?->toSummary(),
            'posts' => Post::published()->with('category')
                ->when($featured, fn ($query) => $query->whereKeyNot($featured->id))
                ->latest('published_at')->take(4)->get()->map->toSummary(),
            'total_posts' => Post::published()->count(),
            'shows' => Show::with('episodes')->orderBy('sort_order')->get()
                ->map(fn (Show $show) => $show->toData(false) + ['latest' => $show->episodes->first()?->toData()]),
            'latest' => Episode::with('show')->latest('published_on')->orderByDesc('number')->first()?->toData(),
            'projects' => Project::published()->orderBy('sort_order')->take(3)->get()->map->toSummary(),
            'services' => array_column($contact->services, 'title'),
            'seo' => Seo::make(['json_ld' => [[
                '@type' => 'WebSite',
                '@id' => url('/').'/#website',
                'name' => $general->site_name,
                'url' => url('/'),
                'description' => $general->seo_description,
                'author' => JsonLd::personRef(),
            ]]]),
        ]);
    }
}
