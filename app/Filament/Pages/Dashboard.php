<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static ?string $navigationLabel = 'Dashboard';
    protected static ?string $title = 'Dashboard';

    /**
     * Configure responsive column layout for widgets.
     */
    public function getColumns(): int | string | array
    {
        return [
            'sm' => 1,
            'lg' => 2,
        ];
    }
}
