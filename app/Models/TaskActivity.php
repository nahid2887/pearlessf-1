<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskActivity extends Model
{
    use HasFactory;

    protected $fillable = [
        'task_id',
        'user_id',
        'action',
        'old_status',
        'new_status',
        'comment',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getActionBadgeAttribute()
    {
        $badges = [
            'created' => '<span class="badge badge-success">Created</span>',
            'status_updated' => '<span class="badge badge-warning">Status Updated</span>',
            'completed' => '<span class="badge badge-info">Completed</span>',
            'assigned' => '<span class="badge badge-primary">Assigned</span>',
        ];
        return $badges[$this->action] ?? '<span class="badge badge-secondary">Unknown</span>';
    }
}
