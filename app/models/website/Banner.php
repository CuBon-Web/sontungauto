<?php

namespace App\models\website;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $table = "banners";
    protected $fillable = ['id', 'image', 'image_mobile', 'status', 'link','title','description'];
    
}
