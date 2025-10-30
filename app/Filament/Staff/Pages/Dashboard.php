<?php

namespace App\Filament\Staff\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'Staff dashboard';

    protected string $view = 'filament.staff.pages.dashboard';
}
