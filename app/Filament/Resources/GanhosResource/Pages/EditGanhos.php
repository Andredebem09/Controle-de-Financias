<?php

namespace App\Filament\Resources\GanhosResource\Pages;

use App\Filament\Resources\GanhosResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditGanhos extends EditRecord
{
    protected static string $resource = GanhosResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
