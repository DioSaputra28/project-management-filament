<?php

namespace App\Filament\Staff\Pages;

use Filament\Pages\Page;

class Settings extends Page
{
    protected string $view = 'volt-livewire::filament.staff.pages.settings';

    protected static bool $shouldRegisterNavigation = false;
}
