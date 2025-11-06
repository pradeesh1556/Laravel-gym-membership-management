<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TrainerProfile extends Model
{
    use HasFactory;
    protected $fillable = ['user_id','phone','specialization','gym_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function gym()
    {
        return $this->belongsTo(Gym::class);
    }


    public function trainerProfile()
{
    return $this->hasOne(TrainerProfile::class,'user_id');
}

public function sessions() 
{
    return $this->hasMany(Session::class, 'trainer_id');
}

}
