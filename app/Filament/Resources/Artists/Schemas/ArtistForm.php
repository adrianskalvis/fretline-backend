<?php

namespace App\Filament\Resources\Artists\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ArtistForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->required()->maxLength(100),
                Textarea::make('bio')->rows(4)->maxLength(2000),
                FileUpload::make('photo')->image()->disk('public')->directory('artists')->visibility('public')->maxSize(2048),
            ]);
    }
}
