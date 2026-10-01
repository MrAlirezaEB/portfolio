<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Episode extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['published_on' => 'date'];
    }

    public function show(): BelongsTo
    {
        return $this->belongsTo(Show::class);
    }

    /** "52:10" or "1:05:12" to seconds. */
    public function durationSeconds(): int
    {
        return array_reduce(explode(':', $this->duration), fn ($total, $part) => $total * 60 + (int) $part, 0);
    }

    public function toData(): array
    {
        return [
            'id' => $this->id,
            'number' => $this->number,
            'title' => $this->title,
            'duration' => $this->duration,
            'duration_seconds' => $this->durationSeconds(),
            'date' => $this->published_on?->format('M d'),
            'date_iso' => $this->published_on?->toDateString(),
            'audio' => Media::url($this->audio_path) ?? $this->audio_url,
            'show' => [
                'name' => $this->show->name,
                'slug' => $this->show->slug,
                'bg' => $this->show->bg_color,
                'fg' => $this->show->fg_color,
            ],
        ];
    }
}
