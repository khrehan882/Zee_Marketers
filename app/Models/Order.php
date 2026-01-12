<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{

    use SoftDeletes;
    protected $fillable = [
    'order_image',
    'review_image',
    'refund_image',
    'order_number',
    'buyer_paypal',
    'pm_id',
    'order_date',
    'status',
    'market',
    'remarks',
    'commission_status',
    'commission_paid_at',
];

}
