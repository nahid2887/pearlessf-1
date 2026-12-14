<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Permission extends Model
{
    protected $fillable = [
        'name',
        'label',
        'route_group',
        'default_roles',
        'description',
    ];

    /**
     * Users who have been individually granted this permission.
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_permission_grants')
                    ->withPivot('granted_by')
                    ->withTimestamps();
    }

    /**
     * Groups that have been granted this permission.
     */
    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(UserGroup::class, 'group_permission_grants', 'permission_id', 'user_group_id')
                    ->withPivot('granted_by')
                    ->withTimestamps();
    }
}
