<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'status',
        'photo',
        'phone',
        'address',
        'education',
        'skills',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // =========================================================
    // Permission Grant Relationships
    // =========================================================

    /**
     * Permissions individually granted to this user by Super Admin.
     */
    public function grantedPermissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'user_permission_grants')
                    ->withPivot('granted_by')
                    ->withTimestamps();
    }

    /**
     * Groups this user belongs to.
     */
    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(UserGroup::class, 'user_group_members')
                    ->withTimestamps();
    }

    /**
     * Check whether this user has a named permission.
     *
     * Resolves in order:
     *   1. Admin always has everything.
     *   2. Individual grant on user_permission_grants.
     *   3. Group grant via group_permission_grants for any group the user belongs to.
     *
     * @param string $permissionName  The permission `name` column value (e.g. 'orders')
     */
    public function hasPermission(string $permissionName): bool
    {
        // Super Admin always passes
        if ($this->role === 'admin') {
            return true;
        }

        // Check if this role is in the permission's default_roles
        $perm = \App\Models\Permission::where('name', $permissionName)->first();
        if ($perm) {
            $defaultRoles = array_map('trim', explode(',', $perm->default_roles ?? ''));
            if (in_array($this->role, $defaultRoles)) {
                return true;
            }
        }

        // Check individual grants
        if ($this->grantedPermissions()->where('name', $permissionName)->exists()) {
            return true;
        }

        // Check group grants
        $groupIds = $this->groups()->pluck('user_groups.id');
        if ($groupIds->isNotEmpty()) {
            $hasViaGroup = \App\Models\Permission::where('name', $permissionName)
                ->whereHas('groups', fn($q) => $q->whereIn('user_groups.id', $groupIds))
                ->exists();
            if ($hasViaGroup) {
                return true;
            }
        }

        return false;
    }

    // =========================================================
    // Add role checking methods
    // =========================================================

    public function hasRole($role)
    {
        // If you have a 'role' column in users table
        return $this->role === $role;
    }

    // Or if you want to check multiple roles
    public function hasAnyRole($roles)
    {
        if (is_array($roles)) {
            return in_array($this->role, $roles);
        }
        return $this->role === $roles;
    }

    // Avatar
    public function getPhotoUrlAttribute()
    {
        if ($this->photo && file_exists(public_path('storage/' . $this->photo))) {
            return asset('storage/' . $this->photo);
        }
        return null;
    }

    public function getInitialAttribute()
    {
        return strtoupper(substr($this->name, 0, 1));
    }

    // Additional helper methods
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isAgent()
    {
        return $this->role === 'agent';
    }

    public function isUser()
    {
        return $this->role === 'user';
    }

    public function isActive()
    {
        return $this->status === 'active';
    }

    public function isInactive()
    {
        return $this->status === 'inactive';
    }

    // Get status badge class
    public function getStatusBadgeAttribute()
    {
        if ($this->status === 'active') {
            return '<span class="badge badge-success">Active</span>';
        }
        return '<span class="badge badge-danger">Inactive</span>';
    }

    // Get role badge class
    public function getRoleBadgeAttribute()
    {
        if ($this->role === 'admin') {
            return '<span class="badge badge-danger">Admin</span>';
        } elseif ($this->role === 'agent') {
            return '<span class="badge badge-warning">Agent</span>';
        }
        return '<span class="badge badge-info">User</span>';
    }

    // Get full address
    public function getFullAddressAttribute()
    {
        return $this->address ?? 'N/A';
    }

    // Get skills as array
    public function getSkillsArrayAttribute()
    {
        if ($this->skills) {
            return array_map('trim', explode(',', $this->skills));
        }
        return [];
    }

    // Get education as array (if stored as JSON or comma-separated)
    public function getEducationArrayAttribute()
    {
        if ($this->education) {
            return array_map('trim', explode("\n", $this->education));
        }
        return [];
    }
}
