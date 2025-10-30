<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Tasks\TasksResource;
use App\Filament\Staff\Resources\Tasks\TaskResource;
use App\Models\Tasks;
use App\Models\User;
use Dom\Text;
use Filament\Infolists\Components\TextEntry;
use Filament\Pages\Page;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\TextSize;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use UnitEnum;

class DetailTask extends Page implements HasTable, HasSchemas
{
    use InteractsWithTable;

    protected static ?string $slug = 'detail-task/{task}';

    protected static ?string $model = Tasks::class;

    protected string $view = 'filament.pages.detail-task';

    protected static bool $shouldRegisterNavigation = false;

    public int $taskId;

    public ?Tasks $record = null;

    public function mount(int $task): void
    {
        $this->taskId = $task;
        $this->record = Tasks::findOrFail($this->taskId);
    }


    public function infoList(Schema $schema): Schema
    {
        return $schema
            ->record($this->record)
            ->components([
                Tabs::make('Informasi')
                    ->tabs([
                        Tab::make('Detail Task')
                            ->schema([
                                TextEntry::make('title')->color('primary')->size(TextSize::Large)->weight(FontWeight::Bold),
                                TextEntry::make('description')->color('primary')->size(TextSize::Large)->weight(FontWeight::Bold)
                            ])
                    ])
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(fn() => $this->record?->staff()->getQuery()
                ?? User::query()->whereRaw('0 = 1'))
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Staff')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email'),
                TextColumn::make('task_creator')
                    ->label('Ditugaskan Oleh')
                    ->state(fn($record) => $this->record?->creator?->name ?? '—'),
            ])
            ->heading('List Staff yang Ditugaskan');
    }
}
