<?php

namespace App\Support;

use App\Settings\GeneralSettings;

class Seo
{
    /**
     * Page `seo` prop: page values over GeneralSettings defaults.
     * Keys: title (without suffix; null = home), description, image (path or URL),
     * type, published_time, modified_time, tags, robots, canonical (null = none), json_ld.
     * The site-wide Person node is always the first `json_ld` entry.
     */
    public static function make(array $page = []): array
    {
        $general = app(GeneralSettings::class);
        $title = $page['title'] ?? null;
        $optional = ['published_time', 'modified_time', 'tags', 'robots', 'canonical'];

        return array_filter([
            'title' => $title ? "{$title} — {$general->site_name}" : $general->seo_title,
            'description' => $page['description'] ?? $general->seo_description,
            'canonical' => array_key_exists('canonical', $page) ? $page['canonical'] : url()->current(),
            'image' => Media::url($page['image'] ?? null) ?? Media::url($general->seo_image),
            'type' => $page['type'] ?? 'website',
            'published_time' => $page['published_time'] ?? null,
            'modified_time' => $page['modified_time'] ?? null,
            'tags' => $page['tags'] ?? null,
            'robots' => $page['robots'] ?? null,
            'json_ld' => [JsonLd::person(), ...($page['json_ld'] ?? [])],
        ], fn ($value, $key) => $value !== null || ! in_array($key, $optional), ARRAY_FILTER_USE_BOTH);
    }
}
