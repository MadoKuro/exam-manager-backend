<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'title',
        'message',
        'target_roles',
        'target_user_id',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'target_roles' => 'array',
            'read_at' => 'datetime',
        ];
    }

    /**
     * Get the targeted user (if specific user).
     */
    public function targetUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'target_user_id');
    }

    /**
     * Check if notification is read.
     */
    public function getReadAttribute(): bool
    {
        return $this->read_at !== null;
    }

    /**
     * Scope for unread notifications.
     */
    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }

    /**
     * Scope for notifications targeting a specific role.
     */
    public function scopeForRole($query, string $role)
    {
        return $query->whereJsonContains('target_roles', $role);
    }

    /**
     * Scope for notifications targeting a specific user or broadcasts to their role.
     */
    public function scopeForUser($query, User $user)
    {
        return $query->where(function ($q) use ($user) {
            $q->whereJsonContains('target_roles', $user->role)
              ->where(function ($q2) use ($user) {
                  $q2->whereNull('target_user_id')
                     ->orWhere('target_user_id', $user->id);
              });
        });
    }

    /**
     * Mark as read.
     */
    public function markAsRead(): void
    {
        $this->update(['read_at' => now()]);
    }
}
