<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use App\Support\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Show extends Model
{
    use HasSlug;

    protected $guarded = [];

    protected function casts(): array
    {
        return ['links' => 'array'];
    }

    public function episodes(): HasMany
    {
        return $this->hasMany(Episode::class)->orderByDesc('number')->chaperone();
    }

    /** Expects `episodes` to be loaded (newest first). */
    public function toData(bool $withEpisodes = true): array
    {
        $data = [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'url' => route('podcasts.show', $this, false),
            'topic' => $this->topic,
            'description' => $this->description,
            'bg' => $this->bg_color,
            'fg' => $this->fg_color,
            'links' => $this->links ?? [],
            // Episode numbers are sequential, so the highest one is the show's total.
            'episodes_count' => (int) $this->episodes->max('number'),
            'cover' => Media::url($this->cover_image),
        ];

        if ($withEpisodes) {
            $data['episodes'] = $this->episodes->map->toData()->all();
        }

        return $data;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
