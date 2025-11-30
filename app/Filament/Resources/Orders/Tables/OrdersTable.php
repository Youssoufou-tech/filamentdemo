<?php

namespace App\Filament\Resources\Orders\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Filament\Tables\Actions;
use Filament\Tables\Columns;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Columns\TextColumn::make('order_number')
                    ->sortable()
                    ->searchable(),

                Columns\TextColumn::make('customer.name')
                    ->label('Customer')
                    ->sortable()
                    ->searchable(),

                Columns\TextColumn::make('status')
                    ->badge()
                    ->colors([
                        'danger' => 'cancelled',
                        'warning' => 'pending',
                        'info' => 'processing',
                        'success' => 'paid',
                        'primary' => 'shipped',
                    ]),

                Columns\TextColumn::make('currency'),

                Columns\TextColumn::make('total_price')
                    ->money(fn ($record) => $record->currency),

                Columns\TextColumn::make('shipping_cost')
                    ->money(fn ($record) => $record->currency),

                Columns\TextColumn::make('order_date')
                    ->date(),

                Columns\TextColumn::make('notes')
                    ->searchable()
                    ->limit(50),
   
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
