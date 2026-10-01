<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use App\Support\Media;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasSlug;

    public const REACTIONS = ['yes', 'kinda', 'cartoons'];

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'featured' => 'boolean',
            'published_at' => 'datetime',
            'tags' => 'array',
            'reactions' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Post $post) {
            $post->reading_time = $post->reading_time ?: max(1, (int) ceil(str_word_count(strip_tags($post->body)) / 200));
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('status', 'published')->where('published_at', '<=', now());
    }

    public function toSummary(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'url' => route('blog.show', $this, false),
            'excerpt' => $this->excerpt,
            'category' => $this->category ? ['name' => $this->category->name, 'slug' => $this->category->slug] : null,
            'date' => $this->published_at?->format('M d, Y'),
            'date_short' => $this->published_at?->format('M d'),
            'date_iso' => $this->published_at?->toIso8601String(),
            'reading_time' => (int) $this->reading_time,
            'featured' => $this->featured,
            'cover' => Media::url($this->cover_image),
            'cover_alt' => $this->cover_alt,
        ];
    }

    public function toDetail(): array
    {
        return $this->toSummary() + [
            'body_html' => Str::markdown($this->body),
            'tags' => $this->tags ?? [],
            'audio_url' => $this->audio_url,
            'reactions' => array_merge(array_fill_keys(self::REACTIONS, 0), $this->reactions ?? []),
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
