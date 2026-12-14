<?php

namespace App\Filament\Resources\ChordTips\Pages;

use App\Filament\Resources\ChordTips\ChordTipResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditChordTip extends EditRecord
{
    protected static string $resource = ChordTipResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
