<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Truck extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function drivers_trucks_history()
    {
        return $this->hasMany(DriverTruckHistory::class, 'id_truck', 'id');
    }

    public function no_police_history()
    {
        return $this->hasMany(PoliceNumberHistory::class, 'id_truck', 'id');
    }
}
