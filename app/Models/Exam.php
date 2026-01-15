<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Exam extends Model
{
    use HasFactory;

    protected $fillable = [
        'module_id',
        'date',
        'start_time',
        'duration',
        'type',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    /**
     * Get the module for this exam.
     */
    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    /**
     * Get the rooms for this exam.
     */
    public function rooms(): BelongsToMany
    {
        return $this->belongsToMany(Room::class, 'exam_rooms')
            ->withTimestamps();
    }

    /**
     * Get the surveillants (teachers) for this exam.
     */
    public function surveillants(): BelongsToMany
    {
        return $this->belongsToMany(Teacher::class, 'exam_surveillants')
            ->withTimestamps();
    }

    /**
     * Get the groups for this exam.
     */
    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class, 'exam_groups')
            ->withTimestamps();
    }

    /**
     * Get roomIds as array for frontend compatibility.
     */
    public function getRoomIdsAttribute(): array
    {
        return $this->rooms->pluck('id')->toArray();
    }

    /**
     * Get surveillantIds as array for frontend compatibility.
     */
    public function getSurveillantIdsAttribute(): array
    {
        return $this->surveillants->pluck('id')->toArray();
    }

    /**
     * Get groupIds as array for frontend compatibility.
     */
    public function getGroupIdsAttribute(): array
    {
        return $this->groups->pluck('id')->toArray();
    }
}
