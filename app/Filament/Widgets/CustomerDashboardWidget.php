<?php

namespace App\Filament\Widgets;

use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Widgets\Widget;
use Filament\Forms;
use Filament\Schemas\Schema;

class CustomerDashboardWidget extends Widget implements HasForms
{
    use InteractsWithForms;

    // Corrected path to match your new file location
    protected string $view = 'filament.pages.widgets.customer-dashboard-widget';

    protected int | string | array $columnSpan = 'full';

    // Add public properties to bind the form inputs to
    public ?bool $isBusinessCustomer = null;
    public ?string $startDate = null;
    public ?string $endDate = null;

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Forms\Components\ToggleButtons::make('isBusinessCustomer')
                    ->label('Business customers only')
                    ->options([
                        1 => 'Yes',
                        0 => 'No',
                    ])
                    ->inline()
                    ->live(),
                Forms\Components\DatePicker::make('startDate')
                    ->label('Start date')
                    ->native(false)
                    ->live(),
                Forms\Components\DatePicker::make('endDate')
                    ->label('End date')
                    ->native(false)
                    ->live(),
            ])
            ->columns(3);
    }
}


