<?php

namespace App\Filament\Resources\Feelings\Pages;

use App\Filament\Resources\Feelings\FeelingsResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFeelings extends ListRecords
{
    protected static string $resource = FeelingsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
