<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    use HasFactory;

    protected $table = 'drivers';

    protected $guarded = [];

    public function drivers_trucks_history()
    {
        return $this->hasMany(DriverTruckHistory::class, 'id_driver', 'id');
    }


}
