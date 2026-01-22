<?php

namespace App\Filament\Widgets;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\Game;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Siswa', Student::count())
                ->description('Siswa terdaftar di sistem')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('success')
                ->chart([7, 12, 15, 18, 22, 25, Student::count()]),
                
            Stat::make('Total Guru', Teacher::count())
                ->description('Guru aktif mengajar')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('info')
                ->chart([3, 5, 6, 7, 8, 9, Teacher::count()]),
                
            Stat::make('Total Game', Game::where('is_active', true)->count())
                ->description('Game edukasi tersedia')
                ->descriptionIcon('heroicon-m-puzzle-piece')
                ->color('warning')
                ->chart([5, 8, 12, 15, 18, 20, Game::where('is_active', true)->count()]),
        ];
    }
}

