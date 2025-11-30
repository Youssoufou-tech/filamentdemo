<?php

namespace App\Livewire;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use App\Models\Order; // Assuming you have an Order model
use App\Models\Customer; // Assuming you have a Customer model


class StatsOverview extends BaseWidget
{
    protected function getCards(): array
    {
        // Calculate total revenue
        $revenue = Order::where('status', 'completed')->sum('total');

        // Calculate new customers
        $newCustomers = Customer::whereBetween('created_at', [
            now()->startOfMonth(),
            now()->endOfMonth()
        ])->count();
        
        return [
            Stat::make('Revenue', '$' . number_format($revenue))
                ->description('32k increase') // You can add your own trend logic here
                ->descriptionIcon('heroicon-s-trending-up')
                ->color('success'),
            
            Stat::make('New Customers', $newCustomers)
                ->description('7% increase')
                ->descriptionIcon('heroicon-s-trending-up')
                ->color('success'),
            
            // Add other cards for the total number of orders, etc.
        ];
    }
}