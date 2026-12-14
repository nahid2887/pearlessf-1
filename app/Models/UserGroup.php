<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserGroup extends Model
{
    protected $fillable = [
        'name',
        'description',
        'created_by',
    ];

    /**
     * Members of this group.
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_group_members')
                    ->withTimestamps();
    }

    /**
     * Permissions granted to this group.
     */
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'group_permission_grants', 'user_group_id', 'permission_id')
                    ->withPivot('granted_by')
                    ->withTimestamps();
    }

    /**
     * Admin who created this group.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
