<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\User; // or Customer if you have a separate model
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;
use Illuminate\Support\Carbon; // 👈 FIXED: add this import



class TotalCustomersChart extends ChartWidget
{
    protected ?string $heading = 'Total Customers';

    protected ?string $pollingInterval = '30s';

    protected function getData(): array

    {
        $data = Trend::model(User::class) // or Customer::class
                ->between(
        start: now()->startOfYear(),  // 👈 always January 1st
        end: now()->endOfYear(),      // 👈 always December 31st
    )
            ->perMonth()
            ->count();

        return [
            'datasets' => [
                [
                    'label' => 'Customers',
                    'data' => $data->map(fn (TrendValue $value) => $value->aggregate),
                ],
            ],
            'labels' => $data->map(fn (TrendValue $value) =>
                Carbon::parse($value->date)->format('M') // 👈 "Jan", "Feb", "Mar"
            ),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}


