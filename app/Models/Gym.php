<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Gym extends Model
{
    use HasFactory;
    protected $fillable = ['name','location','contact_number','opening_hours'];

    public function sessions()
    {
        return $this->hasMany(Session::class);
    }
}
