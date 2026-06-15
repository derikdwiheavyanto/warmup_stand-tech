<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PoliceNumberHistory extends Model
{
    use HasFactory;

    protected $table = "no_police_history";
    protected $guarded = [];

    protected $dates = [
        "changed_at"
    ];
    public $timestamps = false;
}
