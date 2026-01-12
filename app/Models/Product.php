<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{

    use SoftDeletes;
    protected $fillable = [
        'image',
        'keyword',
        'brand_name',
        'amz_sold_by',
        'product_link',
        'seller',
        'product_price',
        'commission',
        'market',
        'sales_limit_per_day',
        'sales_limit_overall',
        'refund_conditions',
        'commission_conditions',
        'instructions',
        'picture_video_instructions',
        'status',
    ];

    
}

