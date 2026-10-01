<?php

namespace App\Http\Controllers;

use App\Models\Episode;
use App\Models\Show;
use App\Settings\PagesSettings;
use App\Support\JsonLd;
use App\Support\Media;
use App\Support\Seo;
use Inertia\Inertia;
use Inertia\Response;

class PodcastController extends Controller
{
    /** `/podcasts` and `/podcasts/{show}` render the same page with a different selected show. */
    public function index(PagesSettings $pages, ?Show $show = null): Response
    {
        $models = Show::with('episodes')->orderBy('sort_order')->get();
        $shows = $models->map->toData();

        return Inertia::render('Podcasts/Index', [
            'page' => [
                'title' => $pages->podcasts_title,
                'intro' => $pages->podcasts_intro,
                'image' => Media::url($pages->podcasts_image),
                'badges' => $pages->podcasts_badges,
            ],
            'shows' => $shows,
            'selected' => $show?->slug ?? $shows->first()['slug'] ?? null,
            'latest' => Episode::with('show')->latest('published_on')->orderByDesc('number')->first()?->toData(),
            'totals' => ['shows' => $shows->count(), 'episodes' => $shows->sum('episodes_count')],
            'seo' => Seo::make($show ? [
                'title' => $show->meta_title ?: $show->name,
                'description' => $show->meta_description ?: $show->description,
                'image' => $show->og_image ?: $show->cover_image,
                'json_ld' => [
                    JsonLd::show($models->firstWhere('id', $show->id)),
                    JsonLd::breadcrumbs(['Podcasts' => '/podcasts', $show->name => route('podcasts.show', $show, false)]),
                ],
            ] : [
                'title' => $pages->podcasts_seo_title ?: 'Podcasts',
                'description' => $pages->podcasts_seo_description ?: $pages->podcasts_intro,
                'image' => $pages->podcasts_image,
                'json_ld' => $models->map(fn (Show $show) => JsonLd::show($show))->all(),
            ]),
        ]);
    }
}
