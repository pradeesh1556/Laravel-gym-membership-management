<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'price',
        'duration_days',     
        'sessions_allowed',   
        'description',
    ];

    public function getNameAttribute()
    {
        return $this->title;
    }

    public function memberships()
    {
        return $this->hasMany(Membership::class);
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }
}