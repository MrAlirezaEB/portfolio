<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use App\Support\Media;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasSlug;

    public const KINDS = ['Products', 'Open source', 'Side quests'];

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'sections' => 'array',
            'published' => 'boolean',
        ];
    }

    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('published', true);
    }

    public function toSummary(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'url' => route('projects.show', $this, false),
            'title_accent' => $this->title_accent,
            'tagline' => $this->tagline,
            'year' => $this->year,
            'role' => $this->role,
            'kind' => $this->kind,
            'color' => $this->color,
            'hero' => Media::url($this->hero_image),
        ];
    }

    public function toDetail(): array
    {
        return $this->toSummary() + [
            'intro' => $this->intro,
            'team' => $this->team,
            'live_url' => $this->live_url,
            'live_label' => $this->live_url ? parse_url($this->live_url, PHP_URL_HOST) : null,
            'sections' => Media::resolve($this->sections ?? []),
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
