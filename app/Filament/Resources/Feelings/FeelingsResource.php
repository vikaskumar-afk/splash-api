<?php

namespace App\Filament\Resources\Feelings;

use App\Filament\Resources\Feelings\Pages\CreateFeelings;
use App\Filament\Resources\Feelings\Pages\EditFeelings;
use App\Filament\Resources\Feelings\Pages\ListFeelings;
use App\Filament\Resources\Feelings\Schemas\FeelingsForm;
use App\Filament\Resources\Feelings\Tables\FeelingsTable;
use App\Models\Feelings;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FeelingsResource extends Resource
{
    protected static ?string $model = Feelings::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return FeelingsForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FeelingsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFeelings::route('/'),
            'create' => CreateFeelings::route('/create'),
            'edit' => EditFeelings::route('/{record}/edit'),
        ];
    }
}
