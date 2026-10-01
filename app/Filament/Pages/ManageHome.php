<?php

namespace App\Filament\Pages;

use App\Filament\Fields;
use App\Settings\HomeSettings;
use BackedEnum;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ManageHome extends SettingsPage
{
    protected static string $settings = HomeSettings::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;

    protected static string|\UnitEnum|null $navigationGroup = 'Site pages';

    protected static ?string $navigationLabel = 'Home';

    protected static ?string $title = 'Home page';

    protected static ?string $slug = 'site/home';

    protected static ?int $navigationSort = 1;

    protected ?string $subheading = Fields::TEXT_HINT;

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Hero')->columns(2)->columnSpanFull()->schema([
                TextInput::make('hero_name')->required(),
                Fields::image('hero_image', 'settings')->helperText('Transparent half-body cut-out works best.'),
                Textarea::make('hero_intro')->required()->rows(2)->columnSpanFull(),
                Repeater::make('hero_stats')
                    ->schema([TextInput::make('label')->required(), TextInput::make('value')->required()])
                    ->columns(2)
                    ->defaultItems(0)
                    ->columnSpanFull(),
                TagsInput::make('marquee')->columnSpanFull(),
            ]),
            Section::make('Pick a door')->columns(2)->columnSpanFull()->schema([
                Textarea::make('doors_title')->required()->rows(2),
                Textarea::make('doors_intro')->required()->rows(2),
                Repeater::make('doors')
                    ->helperText('The four 3D objects on the desk are fixed; only their copy can change.')
                    ->schema([
                        TextInput::make('key')->readOnly(),
                        TextInput::make('obj')->label('Object')->required(),
                        TextInput::make('title')->required(),
                        TextInput::make('sub')->label('Subtitle')->required(),
                    ])
                    ->columns(4)
                    ->addable(false)
                    ->deletable(false)
                    ->reorderable(false)
                    ->columnSpanFull(),
            ]),
            Section::make('Sections')->columns(2)->columnSpanFull()->schema([
                Textarea::make('writing_title')->required()->rows(2),
                Textarea::make('projects_title')->required()->rows(2),
                Textarea::make('podcasts_title')->required()->rows(2),
                Textarea::make('podcasts_intro')->required()->rows(2),
            ]),
            Section::make('About')->columns(2)->columnSpanFull()->schema([
                Textarea::make('about_text')->required()->rows(4),
                Fields::image('about_image', 'settings'),
                Repeater::make('about_now')
                    ->label('Now')
                    ->schema([TextInput::make('k')->label('Label')->required(), TextInput::make('v')->label('Value')->required()])
                    ->columns(2)
                    ->defaultItems(0)
                    ->columnSpanFull(),
            ]),
            Section::make('Work with me')->columns(2)->columnSpanFull()->schema([
                Textarea::make('work_title')->required()->rows(2),
                Fields::image('work_image', 'settings'),
            ]),
        ]);
    }
}
