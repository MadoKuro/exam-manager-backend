<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExamRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'teacher_id',
        'module_name',
        'date',
        'time',
        'duration',
        'room',
        'status',
        'refusal_reason',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    /**
     * Get the teacher that made this request.
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    /**
     * Get the teacher's name (for frontend compatibility).
     */
    public function getTeacherNameAttribute(): string
    {
        return $this->teacher?->name ?? '';
    }

    /**
     * Scope for pending requests.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'Pending');
    }

    /**
     * Scope for approved requests.
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'Approved');
    }

    /**
     * Scope for refused requests.
     */
    public function scopeRefused($query)
    {
        return $query->where('status', 'Refused');
    }
}
