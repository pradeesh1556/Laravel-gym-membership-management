<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Session extends Model
{
    use HasFactory;

    protected $table = 'gym_sessions';

    protected $fillable = [
        'plan_id',
        'trainer_id',
        'member_id',
        'date',
        'start_time',
        'end_time',
    ];

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function trainer()
    {
        return $this->belongsTo(User::class, 'trainer_id');
    }

    public function member()
    {
        return $this->belongsTo(User::class, 'member_id');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'session_id');
    }
}
