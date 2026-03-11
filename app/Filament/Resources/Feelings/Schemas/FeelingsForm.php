<?php

namespace App\Filament\Resources\Feelings\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class FeelingsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // automatically generates slug on blur of the name input
                TextInput::make('name')
                ->required()
                ->live(onBlur: true)
                ->afterStateUpdated(fn ($state, callable $set) => 
                    $set('slug', Str::slug($state))
                ),
                TextInput::make('slug')
                    ->required(),
                Toggle::make('is_active')
                    ->required()
                    ->default(true),
            ]);
    }
}
