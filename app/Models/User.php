<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'active_plan_id',
        'remaining_sessions',
        'gender',
        'date_of_birth',
        'address',
        'trainer_id', // ✅ Add this so it can be mass assigned safely
    ];

    protected $hidden = ['password', 'remember_token'];

    // ------------------------
    // Relationships
    // ------------------------

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function trainerProfile()
    {
        return $this->hasOne(TrainerProfile::class);
    }

    public function memberships()
    {
        return $this->hasMany(Membership::class);
    }

    public function activePlan()
    {
        return $this->belongsTo(Plan::class, 'active_plan_id');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    // ✅ Sessions assigned to this user (if trainer)
    public function sessions()
    {
        return $this->hasMany(Session::class, 'trainer_id');
    }

    // ✅ Member belongs to a trainer
    public function trainer()
    {
        return $this->belongsTo(User::class, 'trainer_id');
    }

    // ✅ Trainer has many members
    public function members()
    {
        return $this->hasMany(User::class, 'trainer_id');
    }
}
