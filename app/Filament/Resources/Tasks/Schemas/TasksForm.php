<?php

namespace App\Filament\Resources\Tasks\Schemas;

use App\Models\User;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TasksForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                TextInput::make('description')
                    ->required(),
                Select::make('staff')
                    ->label('Task for? ')
                    ->required()
                    ->options(
                        User::query()
                            ->where('role', 'staff')
                            ->pluck('name', 'user_id')
                    )
                    ->searchable()
                    ->multiple()
                    ->default([]),
                Select::make('status')
                ->required()
                ->options([
                    'open' => 'Open',
                    'in_progress' => 'In Progress',
                    'completed' => 'Completed',
                ]),
                Hidden::make('created_by_user_id')
                    ->default(auth()->id()),
            ]);
    }
}
