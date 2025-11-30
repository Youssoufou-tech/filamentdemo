<?php

namespace App\Filament\Widgets;

use App\Models\Orders;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Tables;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class LatestOrders extends TableWidget


{
    protected int | string | array $columnSpan = 'full'; // full width on dashboard

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Orders::query()
                    ->latest('order_date') // sort by latest order date
                    ->limit(5) // show latest 5
            )
            ->columns([
                
                Tables\Columns\TextColumn::make('order_date')
                    ->label('Order Date')
                    ->dateTime('M d, Y H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('order_number')
                    ->label('Order number')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('customer.name')
                    ->label('Customer')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'success' => 'completed',
                        'warning' => 'pending',
                        'danger'  => 'canceled',
                    ]),

                Tables\Columns\TextColumn::make('currency')
                    ->label('Currency'),

                Tables\Columns\TextColumn::make('total_price')
                    ->label('Total Price')
                    ->money(fn ($record) => $record->currency),

                Tables\Columns\TextColumn::make('shipping_cost')
                    ->label('Shipping cost')
                    ->money(fn ($record) => $record->currency),
 
            ])
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->recordActions([
                //
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ]);
    }
}
