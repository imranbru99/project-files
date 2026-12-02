<?php

namespace App\Filament\DeskWidgets;

use App\Models\ProjectFile;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Files', (string) ProjectFile::query()->count())
                ->description('Projectfile records')
                ->color('primary'),
        ];
    }
}
