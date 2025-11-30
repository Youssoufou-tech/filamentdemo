<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Orders;
use App\Models\User;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;

class BusinessOverviewStats extends BaseWidget
{
    protected function getStats(): array
    {
        /**
         * 📊 Revenue Stats
         */
        $totalRevenue = Orders::sum('total_price');

        $revenueData = Trend::model(Orders::class)
            ->between(
                start: now()->startOfYear(),
                end: now()->endOfYear(),
            )
            ->perMonth()
            ->sum('total_price');

        $thisMonthRevenue = $revenueData->last()->aggregate ?? 0;
        $lastMonthRevenue = $revenueData->slice(-2, 1)->first()->aggregate ?? 0;
        $revenueGrowth = $this->calculateGrowth($thisMonthRevenue, $lastMonthRevenue);

        /**
         * 👥 Customers Stats
         */
        $totalCustomers = User::count();

        $customerData = Trend::model(User::class)
            ->between(
                start: now()->startOfYear(),
                end: now()->endOfYear(),
            )
            ->perMonth()
            ->count();

        $thisMonthCustomers = $customerData->last()->aggregate ?? 0;
        $lastMonthCustomers = $customerData->slice(-2, 1)->first()->aggregate ?? 0;
        $customerGrowth = $this->calculateGrowth($thisMonthCustomers, $lastMonthCustomers);

        /**
         * 📦 Orders Stats
         */
        $totalOrders = Orders::count();

        $orderData = Trend::model(Orders::class)
            ->between(
                start: now()->startOfYear(),
                end: now()->endOfYear(),
            )
            ->perMonth()
            ->count();

        $thisMonthOrders = $orderData->last()->aggregate ?? 0;
        $lastMonthOrders = $orderData->slice(-2, 1)->first()->aggregate ?? 0;
        $ordersGrowth = $this->calculateGrowth($thisMonthOrders, $lastMonthOrders);

        /**
         * ✅ Return all stats
         */
        return [
            // Revenue
            Stat::make('Revenue', '$' . number_format($totalRevenue / 1000, 2) . 'k')
                ->description(number_format($revenueGrowth, 0) . '% ' . ($revenueGrowth >= 0 ? 'increase' : 'decrease'))
                ->descriptionIcon($revenueGrowth >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($revenueGrowth >= 0 ? 'success' : 'danger')
                ->chart($revenueData->map(fn (TrendValue $value) => $value->aggregate)->toArray()),

            // Customers
            Stat::make('Total Customers', number_format($totalCustomers))
                ->description(number_format($customerGrowth, 0) . '% ' . ($customerGrowth >= 0 ? 'increase' : 'decrease'))
                ->descriptionIcon($customerGrowth >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($customerGrowth >= 0 ? 'success' : 'danger')
                ->chart($customerData->map(fn (TrendValue $value) => $value->aggregate)->toArray()),

            // Orders
            Stat::make('Total Orders', number_format($totalOrders))
                ->description(number_format($ordersGrowth, 0) . '% ' . ($ordersGrowth >= 0 ? 'increase' : 'decrease'))
                ->descriptionIcon($ordersGrowth >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($ordersGrowth >= 0 ? 'success' : 'danger')
                ->chart($orderData->map(fn (TrendValue $value) => $value->aggregate)->toArray()),
        ];
    }

    /**
     * 📌 Helper to calculate growth %
     */
    private function calculateGrowth(int|float $thisMonth, int|float $lastMonth): float
    {
        if ($lastMonth === 0 && $thisMonth > 0) {
            return 100;
        } elseif ($lastMonth === 0) {
            return 0;
        }

        return (($thisMonth - $lastMonth) / $lastMonth) * 100;
    }
}