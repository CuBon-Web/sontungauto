<?php

namespace App\models\vehicle;

use Illuminate\Database\Eloquent\Model;

class VehicleModel extends Model
{
    protected $table = "vehicle_models";
    protected $fillable = ['id', 'make_id', 'name', 'slug', 'status', 'sort_order'];

    public function make()
    {
        return $this->belongsTo(VehicleMake::class, 'make_id', 'id');
    }
}
