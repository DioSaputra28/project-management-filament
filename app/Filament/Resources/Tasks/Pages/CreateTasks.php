<?php

namespace App\Filament\Resources\Tasks\Pages;

use App\Filament\Resources\Tasks\TasksResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTasks extends CreateRecord
{
    protected static string $resource = TasksResource::class;

    protected function afterCreate(): void
    {
        $task = $this->record;
        $staff_ids = $this->form->getState()['staff'];

        $task->staff()->attach($staff_ids);
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
