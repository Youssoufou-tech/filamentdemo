<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components;
use Filament\Forms\Form;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProductsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            Components\FileUpload::make('image')
                ->image()
                ->disk('public')
                ->directory('product-images')
                ->columnSpanFull(),

            Components\TextInput::make('name')
                ->required()
                ->maxLength(255),
            
            Components\TextInput::make('brand')
                ->maxLength(255),
                
            Components\Toggle::make('visibility')
                ->default(true)
                ->onColor('success')
                ->offColor('danger')
                ->label('Visibility'),

            Components\TextInput::make('price')
                ->numeric()
                ->prefix('$')
                ->required(),

            Components\TextInput::make('sku')
                ->unique(ignoreRecord: true)
                ->required(),

            Components\TextInput::make('quantity')
                ->numeric()
                ->default(0)
                ->required(),
        ]);
    }
}