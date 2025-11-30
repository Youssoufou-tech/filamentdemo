<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Actions;
use Filament\Tables\Columns;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Columns\ImageColumn::make('image')
                    ->disk('public'),

                Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                Columns\TextColumn::make('brand')
                    ->searchable(),

                Columns\IconColumn::make('visibility')
                    ->boolean()
                    ->trueIcon('heroicon-o-eye')
                    ->falseIcon('heroicon-o-eye-slash')
                    ->trueColor('success')
                    ->falseColor('danger'),

                Columns\TextColumn::make('price')
                    ->money(fn ($record) => $record->currency ?? 'USD')
                    ->sortable(),
                                    
                Columns\TextColumn::make('sku')
                    ->searchable(),
                
                Columns\TextColumn::make('quantity')
                    ->sortable(),

                Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
