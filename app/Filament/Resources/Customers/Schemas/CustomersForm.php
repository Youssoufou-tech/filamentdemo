<?php

namespace App\Filament\Resources\Customers\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Forms\Components;
use Filament\Forms\Form;


class CustomersForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            Components\TextInput::make('name')
                ->required()
                ->maxLength(255),

            Components\TextInput::make('email')
                ->email()
                ->unique(ignoreRecord: true)
                ->required(),

            Components\TextInput::make('country')
                ->maxLength(255),
            
            Components\TextInput::make('phone')
                ->tel()
                ->maxLength(255),

            ]);
    }
}
