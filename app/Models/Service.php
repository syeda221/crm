<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['name', 'category', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function leads()
    {
        return $this->hasMany(Lead::class);
    }
}
