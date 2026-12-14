<?php

namespace App\Filament\Resources\ChordTips;

use App\Filament\Resources\ChordTips\Pages\CreateChordTip;
use App\Filament\Resources\ChordTips\Pages\EditChordTip;
use App\Filament\Resources\ChordTips\Pages\ListChordTips;
use App\Filament\Resources\ChordTips\Schemas\ChordTipForm;
use App\Filament\Resources\ChordTips\Tables\ChordTipsTable;
use App\Models\ChordTip;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ChordTipResource extends Resource
{
    protected static ?string $model = ChordTip::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSparkles;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return ChordTipForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ChordTipsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListChordTips::route('/'),
            'create' => CreateChordTip::route('/create'),
            'edit' => EditChordTip::route('/{record}/edit'),
        ];
    }
}
