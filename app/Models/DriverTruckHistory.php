<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DriverTruckHistory extends Model
{
    use HasFactory;

    protected $table = 'drivers_trucks_history';

    protected $fillable = [
        'id_driver',
        'id_truck',
        'start_date',
        'end_date'
    ];

    protected $dates = [
        'start_date',
        'end_date'
    ];

    public $timestamps = false;

    public function truck()
    {
        return $this->belongsTo(Truck::class, 'id_truck', 'id');
    }
    public function driver()
    {
        return $this->belongsTo(Driver::class, 'id_driver', 'id');
    }
}
