<?php

namespace App\models\vehicle;

use Illuminate\Database\Eloquent\Model;

class VehicleMake extends Model
{
    protected $table = "vehicle_makes";
    protected $fillable = ['id', 'name', 'slug', 'status', 'sort_order'];

    public function models()
    {
        return $this->hasMany(VehicleModel::class, 'make_id', 'id');
    }
}
