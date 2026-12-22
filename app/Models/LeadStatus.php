<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadStatus extends Model
{
    protected $fillable = ['name', 'slug', 'color', 'sort_order', 'is_won', 'is_lost', 'is_default'];

    protected $casts = [
        'is_won' => 'boolean',
        'is_lost' => 'boolean',
        'is_default' => 'boolean',
    ];

    public function leads()
    {
        return $this->hasMany(Lead::class);
    }
}
