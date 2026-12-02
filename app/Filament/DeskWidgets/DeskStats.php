<?php

namespace App\Filament\DeskWidgets;

use App\Models\HuddleNote;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Huddles', (string) HuddleNote::query()->count())
                ->description('Huddle records')
                ->color('primary'),
        ];
    }
}
