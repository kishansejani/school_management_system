<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'school_id',
        'role_id',
        'name',
        'email',
        'phone',
        'password',
        'avatar_path',
        'is_active',
        'fcm_token',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function hasRole(UserRole|string $role): bool
    {
        $target = $role instanceof UserRole ? $role->value : $role;

        return $this->role?->name === $target;
    }

    public function hasPermission(string $permission): bool
    {
        if ($this->hasRole(UserRole::SuperAdmin)) {
            return true;
        }

        return $this->role?->permissions()->where('name', $permission)->exists() ?? false;
    }

    public function canAccessPanel(Panel $panel): bool
    {
        if (! $this->is_active) {
            return false;
        }

        if ($this->school_id !== null && $this->school && ! $this->school->is_active) {
            return false;
        }

        return match ($panel->getId()) {
            'super-admin' => $this->hasRole(UserRole::SuperAdmin),
            'admin' => $this->hasRole(UserRole::SchoolAdmin) || $this->hasRole(UserRole::Principal) || $this->hasRole(UserRole::SuperAdmin),
            'teacher' => $this->hasRole(UserRole::Teacher),
            'parent' => $this->hasRole(UserRole::Parent),
            'student' => $this->hasRole(UserRole::Student),
            default => false,
        };
    }
}
