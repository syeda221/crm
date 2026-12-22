<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FollowUp extends Model
{
    protected $fillable = [
        'subject_type',
        'subject_id',
        'user_id',
        'type',
        'title',
        'description',
        'scheduled_at',
        'reminder_minutes_before',
        'status',
        'completed_at',
        'outcome',
        'is_recurring',
        'recurrence_pattern',
        'reminder_sent_at',
        'overdue_notified_at',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'completed_at' => 'datetime',
        'is_recurring' => 'boolean',
        'reminder_sent_at' => 'datetime',
        'overdue_notified_at' => 'datetime',
    ];

    public function subject()
    {
        return $this->morphTo();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isOverdue(): bool
    {
        return $this->status === 'pending' && $this->scheduled_at->isPast();
    }
}
