<?php

namespace App\Filament\Resources\Links\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;


class LinksForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),

                ColorPicker::make('color')
                    ->nullable(),

                Textarea::make('description')
                    ->nullable()
                    ->rows(3),

                TextInput::make('url')
                    ->url()
                    ->required(),

                FileUpload::make('image')
                    ->image()
                    ->directory('links')
                    ->nullable(),
            ]);
    }
}


