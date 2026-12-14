<?php

namespace App\Filament\Resources\ChordTips\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ChordTipForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->required()->maxLength(20)->placeholder('Cadd9'),
                TextInput::make('shape')
                    ->required()
                    ->maxLength(40)
                    ->regex('/^[x0-9a-f]{6} [0-4]{6} \d{1,2}( [0-9.,]+)?$/')
                    ->helperText('Frets, fingers and base fret, for example: x32033 021034 1'),
                Select::make('level')->options(['basic' => 'Basic', 'advanced' => 'Advanced'])->required()->default('basic'),
                Textarea::make('tip')->required()->rows(3)->maxLength(500),
            ]);
    }
}
