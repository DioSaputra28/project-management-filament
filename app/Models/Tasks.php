<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tasks extends Model
{
    use SoftDeletes;

    protected $table = 'tasks';

    protected $primaryKey = 'task_id';

    protected $fillable = [
        'title',
        'description',
        'status',
        'created_by_user_id',
        'edited_by_user_id',
    ];

    public function staff()
    {
        return $this->belongsToMany(User::class, 'task_staff', 'task_id', 'user_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by_user_id', 'user_id');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'edited_by_user_id', 'user_id');
    }
}
