<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Forms\Components;
use Filament\Schemas\Schema;


class OrdersForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\TextInput::make('order_number')
                    ->required()
                    ->unique(ignoreRecord: true),

                Components\Select::make('customer_id')
                    ->relationship('customer', 'name')
                    ->required(),

                Components\Select::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'processing' => 'Processing',
                        'paid' => 'Paid',
                        'shipped' => 'Shipped',
                        'cancelled' => 'Cancelled',
                    ])
                    ->default('pending')
                    ->required(),

                Components\TextInput::make('currency')
                    ->default('USD')
                    ->maxLength(3)
                    ->required(),

                Components\TextInput::make('total_price')
                    ->numeric()
                    ->required(),

                Components\TextInput::make('shipping_cost')
                    ->numeric()
                    ->default(0),

                Components\DatePicker::make('order_date')
                    ->required(),

                Components\Textarea::make('notes')
                    ->rows(5)
                    ->columnSpanFull(),
            ]);
    }
}