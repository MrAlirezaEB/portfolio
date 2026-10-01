<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/** Fills an empty `slug` from `title` (posts) or `name` (everything else). */
trait HasSlug
{
    protected static function bootHasSlug(): void
    {
        static::saving(function ($model) {
            // ponytail: no collision suffix; the unique index rejects duplicates.
            $model->slug = $model->slug ?: Str::slug($model->title ?? $model->name);
        });
    }
}
