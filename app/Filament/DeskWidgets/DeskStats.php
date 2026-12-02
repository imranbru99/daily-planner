<?php

namespace App\Filament\DeskWidgets;

use App\Models\DaySlot;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Day', (string) DaySlot::query()->count())
                ->description('Daygrid records')
                ->color('primary'),
        ];
    }
}
