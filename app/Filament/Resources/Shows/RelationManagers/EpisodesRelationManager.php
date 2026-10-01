<?php

namespace App\Filament\Resources\Shows\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Validation\Rules\Unique;

class EpisodesRelationManager extends RelationManager
{
    protected static string $relationship = 'episodes';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('number')
                ->numeric()
                ->minValue(1)
                ->required()
                ->unique(modifyRuleUsing: fn (Unique $rule) => $rule->where('show_id', $this->getOwnerRecord()->getKey()))
                ->validationMessages(['unique' => 'This show already has an episode with this number.']),
            TextInput::make('title')->required()->maxLength(255),
            TextInput::make('duration')
                ->required()
                ->regex('/^\d{1,2}:\d{2}(:\d{2})?$/')
                ->placeholder('52:10')
                ->validationMessages(['regex' => 'Use mm:ss or h:mm:ss, e.g. 52:10 or 1:05:12.']),
            DatePicker::make('published_on')->required()->default(now()),
            FileUpload::make('audio_path')
                ->label('Audio file')
                ->disk('public')
                ->visibility('public')
                ->directory('episodes')
                ->acceptedFileTypes(['audio/*'])
                ->maxSize(100 * 1024),
            TextInput::make('audio_url')->label('Audio URL')->url()->helperText('Used when no file is uploaded.'),
            Textarea::make('description')->rows(3)->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                TextColumn::make('number')->sortable(),
                TextColumn::make('title')->searchable(),
                TextColumn::make('duration'),
                TextColumn::make('published_on')->date('M d, Y')->sortable(),
                IconColumn::make('audio')
                    ->state(fn ($record) => filled($record->audio_path) || filled($record->audio_url))
                    ->boolean(),
            ])
            ->defaultSort('number', 'desc')
            ->headerActions([CreateAction::make()])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([DeleteBulkAction::make()]);
    }
}
