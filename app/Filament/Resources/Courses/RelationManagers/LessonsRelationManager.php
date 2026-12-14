<?php

namespace App\Filament\Resources\Courses\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

// Nodarbības tiek veidotas tieši kursa lapā.
class LessonsRelationManager extends RelationManager
{
    protected static string $relationship = 'lessons';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')->required()->maxLength(255),
                TextInput::make('position')->numeric()->minValue(1)->required()->default(1),
                TextInput::make('minutes')->numeric()->minValue(1)->maxValue(180)->required()->default(5),
                TextInput::make('chords')->maxLength(255)->placeholder('C, G, Am')->helperText('Chord names separated by commas.'),
                Textarea::make('content')->required()->rows(8)->columnSpanFull(),
                TextInput::make('video_url')->url()->maxLength(255)->label('YouTube link'),
                Select::make('song_id')->relationship('song', 'title')->searchable()->preload()->label('Practice song'),
                FileUpload::make('image')->image()->disk('public')->directory('lessons')->visibility('public')->maxSize(2048),
                FileUpload::make('audio')
                    ->disk('public')
                    ->directory('audio')
                    ->visibility('public')
                    ->acceptedFileTypes(['audio/mpeg', 'audio/mp4', 'audio/ogg', 'audio/wav'])
                    ->maxSize(10240),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->defaultSort('position')
            ->reorderable('position')
            ->columns([
                TextColumn::make('position')->label('#'),
                TextColumn::make('title'),
                TextColumn::make('minutes'),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
