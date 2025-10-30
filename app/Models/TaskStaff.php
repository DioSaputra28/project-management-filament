<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TaskStaff extends Model
{
    use SoftDeletes;
    protected $table = 'task_staff';

    protected $primaryKey = 'task_staff_id';

    protected $fillable = [
        'task_id',
        'user_id',
    ];
}
