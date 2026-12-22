<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lead extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'company',
        'city',
        'service_id',
        'estimated_budget',
        'lead_source_id',
        'lead_status_id',
        'assigned_to',
        'lost_reason',
        'is_inactive',
        'last_activity_at',
        'uncontacted_alert_sent_at',
        'created_by',
    ];

    protected $casts = [
        'estimated_budget' => 'decimal:2',
        'is_inactive' => 'boolean',
        'last_activity_at' => 'datetime',
        'uncontacted_alert_sent_at' => 'datetime',
    ];

    public function source()
    {
        return $this->belongsTo(LeadSource::class, 'lead_source_id');
    }

    public function status()
    {
        return $this->belongsTo(LeadStatus::class, 'lead_status_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function notes()
    {
        return $this->hasMany(LeadNote::class)->latest();
    }

    public function followUps()
    {
        return $this->morphMany(FollowUp::class, 'subject')->orderBy('scheduled_at');
    }

    public function activities()
    {
        return $this->morphMany(Activity::class, 'subject')->latest();
    }

    public function customer()
    {
        return $this->hasOne(Customer::class);
    }
}
