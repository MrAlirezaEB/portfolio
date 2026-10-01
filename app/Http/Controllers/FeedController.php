<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Project;
use App\Models\Show;
use App\Settings\GeneralSettings;
use App\Settings\PagesSettings;
use Illuminate\Http\Response;

class FeedController extends Controller
{
    public function sitemap(): Response
    {
        return response()->view('feeds.sitemap', [
            'pages' => ['home', 'blog.index', 'podcasts.index', 'projects.index', 'about', 'contact'],
            'posts' => Post::published()->latest('published_at')->get(['slug', 'updated_at']),
            'shows' => Show::orderBy('sort_order')->get(['slug', 'updated_at']),
            'projects' => Project::published()->orderBy('sort_order')->get(['slug', 'updated_at']),
        ])->header('Content-Type', 'application/xml');
    }

    public function feed(GeneralSettings $general, PagesSettings $pages): Response
    {
        $posts = Post::published()->with('category')->latest('published_at')->take(20)->get();

        return response()->view('feeds.rss', [
            'title' => "{$general->site_name} — Writing",
            'description' => $pages->blog_seo_description ?: $general->seo_description,
            'posts' => $posts,
            'updated' => $posts->max('updated_at') ?? now(),
        ])->header('Content-Type', 'application/rss+xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $rules = app()->isProduction() ? 'Disallow: /admin' : 'Disallow: /';

        return response("User-agent: *\n{$rules}\n\nSitemap: ".url('/sitemap.xml')."\n")
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
