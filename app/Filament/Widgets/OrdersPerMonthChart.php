<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Orders; // Assuming an Order model
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;
use Illuminate\Support\Carbon; // 👈 FIXED: add this import



class OrdersPerMonthChart extends ChartWidget
{
    protected ?string $heading = 'Orders per month';
    protected ?string $pollingInterval = '30s';

    protected function getType(): string
    {
        return 'line';
    }


    protected function getData(): array
    {
        $data = Trend::model(Orders::class)
            ->between(
        start: now()->startOfYear(),  // 👈 always January 1st
        end: now()->endOfYear(),      // 👈 always December 31st
    )           
            ->perMonth()
            ->count();

            
        return [
            'datasets' => [
                [
                    'label' => 'Orders',
                    'data' => $data->map(fn (TrendValue $value) => $value->aggregate),
                ],
            ],
            'labels' => $data->map(fn (TrendValue $value) => 
            Carbon::parse($value->date)->format('M') // 👈 shows Jan, Feb, Mar
       
        ), 
    ];
}
}