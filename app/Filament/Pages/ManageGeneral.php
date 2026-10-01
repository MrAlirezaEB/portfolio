<?php

namespace App\Filament\Pages;

use App\Filament\Fields;
use App\Settings\GeneralSettings;
use BackedEnum;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ManageGeneral extends SettingsPage
{
    protected static string $settings = GeneralSettings::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|\UnitEnum|null $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'General';

    protected static ?string $title = 'General settings';

    protected static ?string $slug = 'settings/general';

    protected static ?int $navigationSort = 1;

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Site')->columns(2)->columnSpanFull()->schema([
                TextInput::make('site_name')->required(),
                TextInput::make('author_tagline')->required(),
                Fields::image('logo', 'settings'),
                Fields::image('avatar', 'settings')->helperText('Small face for the article byline and author card.'),
                TextInput::make('email')->email()->required()->helperText('Shown on the site.'),
                TextInput::make('notify_email')->email()->helperText('Contact form notifications go here. Falls back to the email above.'),
                TextInput::make('booking_status')->required(),
                Toggle::make('booking_open')->helperText('Green dot next to the booking status.'),
                TextInput::make('footer_text')->required(),
            ]),
            Section::make('Navigation')->columns(2)->columnSpanFull()->schema([
                self::links('nav')->label('Menu'),
                self::links('socials'),
                TextInput::make('cta_label')->label('Button label')->required(),
                TextInput::make('cta_url')->label('Button URL')->required(),
            ]),
            Section::make('SEO defaults')->columns(2)->columnSpanFull()->schema([
                TextInput::make('seo_title')->label('SEO title')->required(),
                TextInput::make('twitter_handle')->prefix('@'),
                Textarea::make('seo_description')->label('SEO description')->required()->rows(2)->helperText('Around 160 characters.'),
                Fields::image('seo_image', 'settings')->label('Share image'),
            ]),
        ]);
    }

    private static function links(string $name): Repeater
    {
        return Repeater::make($name)
            ->schema([
                TextInput::make('label')->required(),
                TextInput::make('url')->label('URL')->required(),
            ])
            ->columns(2)
            ->itemLabel(fn (array $state) => $state['label'] ?? null)
            ->collapsible()
            ->collapsed()
            ->defaultItems(0);
    }
}
