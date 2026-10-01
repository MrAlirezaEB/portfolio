<?php

namespace App\Filament\Pages;

use App\Filament\Fields;
use App\Settings\PagesSettings;
use BackedEnum;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ManagePages extends SettingsPage
{
    protected static string $settings = PagesSettings::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Site pages';

    protected static ?string $navigationLabel = 'Blog, podcasts & projects pages';

    protected static ?string $title = 'Blog, podcasts & projects pages';

    protected static ?string $slug = 'site/pages';

    protected static ?int $navigationSort = 4;

    protected ?string $subheading = Fields::TEXT_HINT;

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Blog')->columns(2)->columnSpanFull()->schema([
                Textarea::make('blog_title')->required()->rows(2),
                Fields::image('blog_image', 'settings'),
                Textarea::make('blog_intro')->required()->rows(3)->columnSpanFull(),
                Textarea::make('newsletter_title')->required()->rows(2),
                Textarea::make('newsletter_success')->required()->rows(2),
                TextInput::make('blog_seo_title')->label('SEO title'),
                Textarea::make('blog_seo_description')->label('SEO description')->rows(2),
            ]),
            Section::make('Podcasts')->columns(2)->columnSpanFull()->schema([
                Textarea::make('podcasts_title')->required()->rows(2),
                Fields::image('podcasts_image', 'settings'),
                Textarea::make('podcasts_intro')->required()->rows(3)->columnSpanFull(),
                TagsInput::make('podcasts_badges')->label('Badges')->columnSpanFull(),
                TextInput::make('podcasts_seo_title')->label('SEO title'),
                Textarea::make('podcasts_seo_description')->label('SEO description')->rows(2),
            ]),
            Section::make('Projects')->columns(2)->columnSpanFull()->schema([
                Textarea::make('projects_title')->required()->rows(2),
                Textarea::make('projects_intro')->required()->rows(3),
                TextInput::make('projects_seo_title')->label('SEO title'),
                Textarea::make('projects_seo_description')->label('SEO description')->rows(2),
            ]),
        ]);
    }
}
