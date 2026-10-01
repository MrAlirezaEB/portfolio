<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Settings\PagesSettings;
use App\Support\JsonLd;
use App\Support\Media;
use App\Support\Seo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class BlogController extends Controller
{
    public function index(PagesSettings $pages): Response
    {
        // ponytail: no pagination; the frontend filters the full list.
        $posts = Post::published()->with('category')->latest('published_at')->get();

        return Inertia::render('Blog/Index', [
            'page' => [
                'title' => $pages->blog_title,
                'intro' => $pages->blog_intro,
                'image' => Media::url($pages->blog_image),
                'newsletter_title' => $pages->newsletter_title,
                'newsletter_success' => $pages->newsletter_success,
            ],
            'posts' => $posts->map->toSummary(),
            'categories' => Category::orderBy('sort_order')
                ->withCount(['posts' => fn ($query) => $query->published()])->get()
                ->map(fn (Category $category) => ['name' => $category->name, 'slug' => $category->slug, 'count' => $category->posts_count]),
            'featured' => $posts->firstWhere('featured', true)?->toSummary(),
            'total' => $posts->count(),
            'seo' => Seo::make([
                'title' => $pages->blog_seo_title ?: 'Writing',
                'description' => $pages->blog_seo_description ?: $pages->blog_intro,
                'image' => $pages->blog_image,
                'json_ld' => [[
                    '@type' => 'Blog',
                    'name' => $pages->blog_seo_title ?: 'Writing',
                    'description' => $pages->blog_seo_description ?: $pages->blog_intro,
                    'url' => route('blog.index'),
                    'author' => JsonLd::personRef(),
                    'blogPost' => $posts->map(fn (Post $post) => [
                        '@type' => 'BlogPosting',
                        'headline' => $post->title,
                        'url' => route('blog.show', $post),
                        'datePublished' => $post->published_at->toIso8601String(),
                    ])->all(),
                ]],
            ]),
        ]);
    }

    public function show(string $slug): Response
    {
        $post = Post::published()->with('category')->where('slug', $slug)->firstOrFail();

        $older = Post::published()->with('category')->where('published_at', '<', $post->published_at)
            ->latest('published_at')->take(2)->get();
        $newer = Post::published()->with('category')->where('published_at', '>', $post->published_at)
            ->oldest('published_at')->first();

        return Inertia::render('Blog/Show', [
            'post' => $post->toDetail(),
            'previous' => $older->first()?->toSummary(),
            // Newest post has no newer neighbour: show the second-older one so two cards remain.
            'next' => ($newer ?? $older->get(1))?->toSummary(),
            'seo' => Seo::make([
                'title' => $post->meta_title ?: $post->title,
                'description' => $post->meta_description ?: $post->excerpt,
                'image' => $post->og_image ?: $post->cover_image,
                'type' => 'article',
                'published_time' => $post->published_at->toIso8601String(),
                'modified_time' => $post->updated_at?->toIso8601String(),
                'tags' => $post->tags ?? [],
                'json_ld' => [
                    JsonLd::post($post),
                    JsonLd::breadcrumbs(['Writing' => '/blog', $post->title => route('blog.show', $post, false)]),
                ],
            ]),
        ]);
    }

    /** One reaction per session per post; repeats are ignored. */
    public function react(Request $request, string $slug): RedirectResponse
    {
        $post = Post::published()->where('slug', $slug)->firstOrFail();
        $data = $request->validate(['reaction' => ['required', Rule::in(Post::REACTIONS)]]);
        $key = "reacted.{$post->id}";

        if (! $request->session()->has($key)) {
            // ponytail: JSON read-modify-write under a row lock; a counter table if reactions get hot.
            DB::transaction(function () use ($post, $data) {
                $locked = Post::lockForUpdate()->find($post->id);
                $reactions = $locked->reactions ?? [];
                $reactions[$data['reaction']] = ($reactions[$data['reaction']] ?? 0) + 1;
                $locked->reactions = $reactions;
                Post::withoutTimestamps(fn () => $locked->save());
            });
            $request->session()->put($key, $data['reaction']);
        }

        return back();
    }
}
