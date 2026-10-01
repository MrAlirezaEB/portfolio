<?php

namespace App\Support;

use App\Models\Episode;
use App\Models\Post;
use App\Models\Project;
use App\Models\Show;
use App\Settings\GeneralSettings;

/** schema.org nodes for the page's JSON-LD `@graph`. All URLs absolute. */
class JsonLd
{
    public static function person(): array
    {
        $general = app(GeneralSettings::class);

        return array_filter([
            '@type' => 'Person',
            '@id' => url('/').'/#person',
            'name' => $general->site_name,
            'url' => url('/'),
            'email' => $general->email,
            'description' => $general->author_tagline,
            'image' => Media::url($general->avatar),
            'sameAs' => collect($general->socials)->pluck('url')
                ->filter(fn ($url) => str_starts_with((string) $url, 'http'))->values()->all() ?: null,
        ]);
    }

    public static function personRef(): array
    {
        return ['@id' => url('/').'/#person'];
    }

    /** @param  array<string, string>  $items  name => path */
    public static function breadcrumbs(array $items): array
    {
        $position = 0;
        $list = [];
        foreach (['Home' => '/'] + $items as $name => $path) {
            $list[] = ['@type' => 'ListItem', 'position' => ++$position, 'name' => $name, 'item' => url($path)];
        }

        return ['@type' => 'BreadcrumbList', 'itemListElement' => $list];
    }

    public static function post(Post $post): array
    {
        $url = url(route('blog.show', $post, false));

        return array_filter([
            '@type' => 'BlogPosting',
            'headline' => $post->title,
            'description' => $post->meta_description ?: $post->excerpt,
            'url' => $url,
            'mainEntityOfPage' => $url,
            'datePublished' => $post->published_at?->toIso8601String(),
            'dateModified' => $post->updated_at?->toIso8601String(),
            'author' => self::personRef(),
            'image' => Media::url($post->og_image ?: $post->cover_image),
            'keywords' => $post->tags ? implode(', ', $post->tags) : null,
            'articleSection' => $post->category?->name,
            'wordCount' => str_word_count(strip_tags((string) $post->body)),
        ]);
    }

    /** Expects `episodes` loaded. */
    public static function show(Show $show): array
    {
        return array_filter([
            '@type' => 'PodcastSeries',
            'name' => $show->name,
            'description' => $show->description,
            'url' => url(route('podcasts.show', $show, false)),
            'image' => Media::url($show->og_image ?: $show->cover_image),
            'author' => self::personRef(),
            'episode' => $show->episodes->map(fn (Episode $episode) => self::episode($episode))->all(),
        ]);
    }

    public static function episode(Episode $episode): array
    {
        $audio = Media::url($episode->audio_path) ?? $episode->audio_url;

        return array_filter([
            '@type' => 'PodcastEpisode',
            'name' => $episode->title,
            'episodeNumber' => $episode->number,
            'description' => $episode->description,
            'datePublished' => $episode->published_on?->toDateString(),
            'duration' => self::duration($episode->durationSeconds()),
            'associatedMedia' => $audio ? ['@type' => 'MediaObject', 'contentUrl' => $audio] : null,
        ]);
    }

    public static function project(Project $project): array
    {
        return array_filter([
            '@type' => 'CreativeWork',
            'name' => $project->name,
            'description' => $project->meta_description ?: $project->tagline,
            'dateCreated' => $project->year,
            'creator' => self::personRef(),
            'url' => url(route('projects.show', $project, false)),
            'image' => Media::url($project->og_image ?: $project->hero_image),
        ]);
    }

    /** Seconds to ISO 8601, e.g. 3130 → PT52M10S. */
    public static function duration(int $seconds): string
    {
        $h = intdiv($seconds, 3600);
        $m = intdiv($seconds % 3600, 60);
        $s = $seconds % 60;

        return 'PT'.($h ? "{$h}H" : '').($m ? "{$m}M" : '').($s || ! ($h || $m) ? "{$s}S" : '');
    }
}
