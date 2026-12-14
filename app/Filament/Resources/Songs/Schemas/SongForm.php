<?php

namespace App\Filament\Resources\Songs\Schemas;

use App\Models\Song;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SongForm
{
    private const KEYS = ['C', 'C#', 'D', 'Eb', 'E', 'F', 'F#', 'G', 'Ab', 'A', 'Bb', 'B', 'Cm', 'C#m', 'Dm', 'Ebm', 'Em', 'Fm', 'F#m', 'Gm', 'G#m', 'Am', 'Bbm', 'Bm'];

    private const TUNINGS = ['Standard', 'Half-step down', 'Drop D', 'Open G', 'Open D', 'DADGAD'];

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Song')
                    ->schema([
                        TextInput::make('title')->required()->maxLength(255),
                        Select::make('artist_id')
                            ->relationship('artist', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->createOptionForm([
                                TextInput::make('name')->required()->maxLength(100),
                            ]),
                        Select::make('genre_id')->relationship('genre', 'name')->preload()->required(),
                        Select::make('difficulty')->options(Song::DIFFICULTIES)->required()->default('beginner'),
                        TextInput::make('year')->numeric()->minValue(1000)->maxValue(2100),
                    ])
                    ->columns(2),
                Section::make('Chords')
                    ->schema([
                        Textarea::make('sheet')
                            ->required()
                            ->rows(18)
                            ->helperText('Chords on a line above the lyrics. Sections like [Verse] and [Chorus]. The same format as Paste chords.'),
                    ]),
                Section::make('Playing')
                    ->schema([
                        Select::make('key')->options(array_combine(self::KEYS, self::KEYS)),
                        TextInput::make('capo')->numeric()->minValue(0)->maxValue(12)->default(0)->required(),
                        Select::make('tuning')->options(array_combine(self::TUNINGS, self::TUNINGS))->default('Standard')->required(),
                        TextInput::make('tempo')->numeric()->minValue(40)->maxValue(240)->suffix('BPM'),
                        TextInput::make('strumming')->maxLength(40)->placeholder('D DU UDU')->helperText('D is a down strum, U is an up strum.'),
                    ])
                    ->columns(2),
                Section::make('Media')
                    ->schema([
                        FileUpload::make('cover')->image()->disk('public')->directory('songs')->visibility('public')->maxSize(2048),
                        FileUpload::make('audio')
                            ->disk('public')
                            ->directory('audio')
                            ->visibility('public')
                            ->acceptedFileTypes(['audio/mpeg', 'audio/mp4', 'audio/ogg', 'audio/wav'])
                            ->maxSize(10240),
                        TextInput::make('youtube_url')->url()->maxLength(255)->label('YouTube link'),
                    ])
                    ->columns(2),
                Section::make('Publishing')
                    ->schema([
                        Toggle::make('is_featured')->label('Song of the week'),
                        Toggle::make('is_published')->label('Published')->default(true),
                    ])
                    ->columns(2),
            ]);
    }
}
