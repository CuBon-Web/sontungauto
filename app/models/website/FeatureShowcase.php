<?php

namespace App\models\website;

use Illuminate\Database\Eloquent\Model;

class FeatureShowcase extends Model
{
    protected $table = 'feature_showcases';

    protected $fillable = [
        'image',
        'link',
        'image_title',
        'shop_now_text',
        'section_title',
        'features',
        'layout',
        'sort_order',
        'status',
    ];

    protected $casts = [
        'features' => 'array',
        'status' => 'integer',
        'sort_order' => 'integer',
    ];
}
