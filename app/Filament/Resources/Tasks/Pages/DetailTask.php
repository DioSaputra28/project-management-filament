<?php

namespace App\Filament\Resources\Tasks\Pages;

use App\Filament\Resources\Tasks\TasksResource;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;

class DetailTask extends Page
{
    use InteractsWithRecord;

    protected static string $resource = TasksResource::class;

    protected string $view = 'filament.resources.tasks.pages.detail-task';

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);
    }
}
