<?php

namespace App\Filament\DeskWidgets;

use App\Models\BudgetLine;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Budget', (string) BudgetLine::query()->count())
                ->description('Spendline records')
                ->color('primary'),
        ];
    }
}
