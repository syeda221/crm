<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'lead_id',
        'company_name',
        'primary_contact_name',
        'phone',
        'email',
        'city',
        'address',
        'assigned_to',
        'notes',
    ];

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function contacts()
    {
        return $this->hasMany(CustomerContact::class);
    }

    public function followUps()
    {
        return $this->morphMany(FollowUp::class, 'subject')->orderBy('scheduled_at');
    }

    public function activities()
    {
        return $this->morphMany(Activity::class, 'subject')->latest();
    }
}
