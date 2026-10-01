<?php

namespace App\Filament;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;

/** Small field presets shared by resources and settings pages. */
class Fields
{
    public const TEXT_HINT = 'Text convention: *word* renders as the italic accent, a new line is a line break.';

    public static function image(string $name, string $directory): FileUpload
    {
        return FileUpload::make($name)
            ->image()
            ->imageEditor()
            ->disk('public')
            ->visibility('public')
            ->directory($directory);
    }

    /** seo_title / seo_description / seo_image keys on page settings. */
    public static function settingsSeo(): array
    {
        return [
            TextInput::make('seo_title')->label('SEO title'),
            static::image('seo_image', 'settings')->label('Share image'),
            Textarea::make('seo_description')->label('SEO description')->rows(2)->helperText('Around 160 characters.')->columnSpanFull(),
        ];
    }

    /** meta_title / meta_description / og_image columns on posts, shows and projects. */
    public static function seo(string $directory): Section
    {
        return Section::make('SEO')
            ->collapsible()
            ->collapsed()
            ->schema([
                TextInput::make('meta_title')->maxLength(255)->helperText('Around 60 characters. Defaults to the title.'),
                Textarea::make('meta_description')->rows(3)->helperText('Around 160 characters. Defaults to the excerpt or intro.'),
                static::image('og_image', $directory)->label('OG image')->helperText('1200×630 works best.'),
            ]);
    }
}
