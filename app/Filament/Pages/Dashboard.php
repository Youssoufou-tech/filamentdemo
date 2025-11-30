<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Pages\Dashboard as BaseDashboard;
use App\Filament\Widgets\RevenueStats;


class Dashboard extends BaseDashboard

{

    public function getWidgets(): array
    {
        return [
            RevenueStats::class, // 👈 show your revenue widget
        ];
    }
}