<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Form; // or Schema if you’re wrapping it

class PostsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('image')
                    ->image()
                    ->directory('posts')
                    ->nullable(),

                TextInput::make('title')
                    ->required()
                    ->maxLength(255),


                TagsInput::make('tags')
                    ->separator(','),

                Textarea::make('content')
                    ->rows(6)
                    ->nullable(),
  
                Select::make('author_id')
                ->label('author')
                ->relationship('author', 'name') // requires Post model to have `author()` relation
                ->searchable(),

                Select::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                    ])
                    ->default('draft'),

                DateTimePicker::make('publishing_date')
                    ->nullable(),
            ]);
    }
}


