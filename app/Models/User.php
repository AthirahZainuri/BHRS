<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'google_access_token',
        'google_refresh_token',
        'google_calendar_id',
        'google_calendar_sync',
        'google_token_expires_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'google_access_token',
        'google_refresh_token',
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
            'google_calendar_sync' => 'boolean',
            'google_token_expires_at' => 'datetime',
        ];
    }

    /**
     * Check if user has Google Calendar connected
     */
    public function hasGoogleCalendarConnected()
    {
        return !empty($this->google_access_token) && $this->google_calendar_sync;
    }

    /**
     * Check if user is super admin (owner)
     */
    public function isSuperAdmin()
    {
        return $this->role === 'super admin' || $this->role === 'owner';
    }

    /**
     * Check if user is admin
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user can manage other users
     */
    public function canManageUsers()
    {
        return $this->isSuperAdmin() || $this->isAdmin();
    }

    /**
     * Check if user can manage admin users
     */
    public function canManageAdminUsers()
    {
        return $this->isSuperAdmin();
    }

    /**
     * Check if user can manage specific user
     */
    public function canManageUser(User $targetUser)
    {
        // Super admin can manage everyone
        if ($this->isSuperAdmin()) {
            return true;
        }

        // Admin can manage non-admin users
        if ($this->isAdmin() && !$targetUser->isAdmin() && !$targetUser->isSuperAdmin()) {
            return true;
        }

        return false;
    }

    /**
     * Get available roles for user management
     */
    public function getAvailableRoles()
    {
        if ($this->isSuperAdmin()) {
            return ['admin', 'sales manager', 'operations manager'];
        }

        if ($this->isAdmin()) {
            return ['sales manager', 'operations manager'];
        }

        return [];
    }
}
