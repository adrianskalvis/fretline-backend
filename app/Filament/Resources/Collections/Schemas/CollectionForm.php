<?php

namespace App\Filament\Resources\Collections\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CollectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')->required()->maxLength(255),
                Textarea::make('description')->required()->rows(3),
                FileUpload::make('cover')->image()->disk('public')->directory('collections')->visibility('public')->maxSize(2048),
                Select::make('songs')->relationship('songs', 'title')->multiple()->preload()->searchable(),
            ]);
    }
}
