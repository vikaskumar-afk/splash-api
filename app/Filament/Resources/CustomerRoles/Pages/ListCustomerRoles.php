<?php

namespace App\Filament\Resources\CustomerRoles\Pages;

use App\Filament\Resources\CustomerRoles\CustomerRoleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCustomerRoles extends ListRecords
{
    protected static string $resource = CustomerRoleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
