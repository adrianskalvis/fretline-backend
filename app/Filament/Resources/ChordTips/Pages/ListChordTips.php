<?php

namespace App\Filament\Resources\ChordTips\Pages;

use App\Filament\Resources\ChordTips\ChordTipResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListChordTips extends ListRecords
{
    protected static string $resource = ChordTipResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
