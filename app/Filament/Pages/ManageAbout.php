<?php

namespace App\Filament\Pages;

use App\Filament\Fields;
use App\Settings\AboutSettings;
use BackedEnum;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ManageAbout extends SettingsPage
{
    protected static string $settings = AboutSettings::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUser;

    protected static string|\UnitEnum|null $navigationGroup = 'Site pages';

    protected static ?string $navigationLabel = 'About';

    protected static ?string $title = 'About page';

    protected static ?string $slug = 'site/about';

    protected static ?int $navigationSort = 2;

    protected ?string $subheading = Fields::TEXT_HINT;

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Hero')->columns(2)->columnSpanFull()->schema([
                Textarea::make('hero_title')->required()->rows(2),
                TextInput::make('hero_badge')->required(),
                Textarea::make('hero_intro')->required()->rows(3),
                Fields::image('hero_image', 'settings'),
            ]),
            Section::make('Chapters')->columnSpanFull()->schema([
                Repeater::make('chapters')
                    ->hiddenLabel()
                    ->schema([
                        TextInput::make('year')->required(),
                        TextInput::make('title')->required(),
                        Textarea::make('body')->required()->rows(3)->columnSpanFull(),
                        Fields::image('image', 'settings'),
                        TextInput::make('image_alt')->label('Image alt')->helperText('Also the placeholder caption: a chapter with an alt but no image shows a placeholder.'),
                        Toggle::make('highlight')->helperText('Ink-coloured "Now" row.'),
                    ])
                    ->columns(2)
                    ->itemLabel(fn (array $state) => trim(($state['year'] ?? '').' '.($state['title'] ?? '')) ?: null)
                    ->collapsible()
                    ->collapsed()
                    ->defaultItems(0),
            ]),
            Section::make('Beliefs')->columnSpanFull()->schema([
                TextInput::make('beliefs_title')->required(),
                Repeater::make('beliefs')
                    ->schema([TextInput::make('title')->required(), Textarea::make('body')->required()->rows(2)])
                    ->itemLabel(fn (array $state) => $state['title'] ?? null)
                    ->collapsible()
                    ->defaultItems(0),
            ]),
            Section::make('Now')->columns(2)->columnSpanFull()->schema([
                TextInput::make('now_title')->required(),
                TextInput::make('now_updated')->label('Last updated')->required(),
                Textarea::make('now_intro')->required()->rows(2)->columnSpanFull(),
                Repeater::make('now')
                    ->schema([TextInput::make('k')->label('Label')->required(), TextInput::make('v')->label('Value')->required()])
                    ->columns(2)
                    ->defaultItems(0)
                    ->columnSpanFull(),
            ]),
            Section::make('Ask me about')->columnSpanFull()->schema([
                TextInput::make('asks_hint')->required(),
                Repeater::make('asks')
                    ->schema([TextInput::make('label')->required(), Textarea::make('note')->required()->rows(2)])
                    ->itemLabel(fn (array $state) => $state['label'] ?? null)
                    ->collapsible()
                    ->collapsed()
                    ->defaultItems(0),
                TextInput::make('cta_title')->label('Closing title')->required(),
            ]),
            Section::make('SEO')->columns(2)->columnSpanFull()->collapsible()->schema(Fields::settingsSeo()),
        ]);
    }
}
