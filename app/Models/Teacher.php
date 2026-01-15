<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'department',
        'phone',
        'office',
    ];

    /**
     * Get the user that owns the teacher profile.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the modules taught by this teacher.
     */
    public function modules(): HasMany
    {
        return $this->hasMany(Module::class);
    }

    /**
     * Get the exams this teacher is assigned to supervise.
     */
    public function supervisedExams(): BelongsToMany
    {
        return $this->belongsToMany(Exam::class, 'exam_surveillants')
            ->withTimestamps();
    }

    /**
     * Get the exam requests made by this teacher.
     */
    public function examRequests(): HasMany
    {
        return $this->hasMany(ExamRequest::class);
    }

    /**
     * Accessor to get the teacher's name from the user.
     */
    public function getNameAttribute(): string
    {
        return $this->user->name ?? '';
    }

    /**
     * Accessor to get the teacher's email from the user.
     */
    public function getEmailAttribute(): string
    {
        return $this->user->email ?? '';
    }
}
