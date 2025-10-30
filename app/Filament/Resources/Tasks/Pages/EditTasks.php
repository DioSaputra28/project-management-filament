<?php

namespace App\Filament\Resources\Tasks\Pages;

use App\Filament\Resources\Tasks\TasksResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditTasks extends EditRecord
{
    protected static string $resource = TasksResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }

    protected function beforeFill()
    {
        $data['staff'] = $this->record
            ->staff()
            ->pluck('users.user_id')
            ->all();

        return $data;
    }

    protected array $staffIds = [];

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $this->staffIds = $data['staff'] ?? [];

        unset($data['staff']);

        return $data;
    }

    protected function afterSave(): void
    {
        $this->record->staff()->sync($this->staffIds);
    }
}
