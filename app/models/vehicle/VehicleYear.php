<?php

namespace App\models\vehicle;

use Illuminate\Database\Eloquent\Model;

class VehicleYear extends Model
{
    protected $table = "vehicle_years";
    protected $fillable = ['id', 'year', 'status'];
}
