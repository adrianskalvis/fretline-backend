<?php

namespace App\Filament\Widgets;

use App\Models\Course;
use App\Models\Song;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $top = Song::orderByDesc('views')->first();

        return [
            Stat::make('Songs', Song::count()),
            Stat::make('Courses', Course::count()),
            Stat::make('Song views', Song::sum('views')),
            Stat::make('Most viewed', $top?->title ?? 'None yet'),
        ];
    }
}
