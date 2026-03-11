<?php

namespace App\Filament\Resources\Feelings\Pages;

use App\Filament\Resources\Feelings\FeelingsResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFeelings extends EditRecord
{
    protected static string $resource = FeelingsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
