<?php

namespace App\Filament\Pages;

use App\Filament\Fields;
use App\Settings\ContactSettings;
use BackedEnum;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ManageContact extends SettingsPage
{
    protected static string $settings = ContactSettings::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static string|\UnitEnum|null $navigationGroup = 'Site pages';

    protected static ?string $navigationLabel = 'Contact';

    protected static ?string $title = 'Contact page';

    protected static ?string $slug = 'site/contact';

    protected static ?int $navigationSort = 3;

    protected ?string $subheading = Fields::TEXT_HINT;

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Hero')->columns(2)->columnSpanFull()->schema([
                Textarea::make('hero_title')->required()->rows(2),
                Fields::image('hero_image', 'settings'),
                Textarea::make('intro')->required()->rows(3)->columnSpanFull(),
            ]),
            Section::make('Services')->columnSpanFull()->schema([
                Repeater::make('services')
                    ->hiddenLabel()
                    ->helperText('Titles also appear as chips in the Home "Work with me" section.')
                    ->schema([TextInput::make('title')->required(), Textarea::make('description')->required()->rows(2)])
                    ->itemLabel(fn (array $state) => $state['title'] ?? null)
                    ->collapsible()
                    ->defaultItems(0),
            ]),
            Section::make('Info')->columnSpanFull()->schema([
                Repeater::make('info')
                    ->hiddenLabel()
                    ->schema([
                        TextInput::make('label')->required(),
                        TextInput::make('value')->required(),
                        TextInput::make('url')->label('URL')->helperText('Optional, e.g. mailto:...'),
                    ])
                    ->columns(3)
                    ->defaultItems(0),
            ]),
            Section::make('Form')->columns(2)->columnSpanFull()->schema([
                TextInput::make('form_title')->required(),
                TextInput::make('form_subtitle')->required(),
                TagsInput::make('topics')->required()->helperText('Choices for "What is it about?". Submissions must match one.'),
                TagsInput::make('when_options')->label('When options')->required()->helperText('Choices for "When?".'),
            ]),
            Section::make('FAQ')->columnSpanFull()->schema([
                Textarea::make('faq_title')->required()->rows(1),
                Repeater::make('faqs')
                    ->label('Questions')
                    ->schema([TextInput::make('q')->label('Question')->required(), Textarea::make('a')->label('Answer')->required()->rows(3)])
                    ->itemLabel(fn (array $state) => $state['q'] ?? null)
                    ->collapsible()
                    ->collapsed()
                    ->defaultItems(0),
            ]),
            Section::make('SEO')->columns(2)->columnSpanFull()->collapsible()->schema(Fields::settingsSeo()),
        ]);
    }
}
