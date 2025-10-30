<?php

namespace App\Livewire;

use App\Models\Tasks;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class StaffTaskCompletion extends Component
{
    public function render()
    {
        $user = Auth::user();

        $assignedTasksQuery = Tasks::query()
            ->when($user, fn ($query) => $query->whereHas('staff', fn ($relation) => $relation->where('users.user_id', $user->getKey())));

        $totalCount = $assignedTasksQuery->count();
        $completedCount = (clone $assignedTasksQuery)->where('status', 'completed')->count();

        $percentage = $totalCount > 0 ? round(($completedCount / $totalCount) * 100, 2) : 0;

        return view('livewire.filament.staff.pages.staff-task-completion', [
            'completedCount' => $completedCount,
            'totalCount' => $totalCount,
            'percentage' => $percentage,
        ]);
    }
}
