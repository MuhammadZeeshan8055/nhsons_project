<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PendingOrderItem extends Model
{
    protected $table = 'pending_order_items';

    protected $fillable = [
        'pending_order_id',
        'category_id',
        'product_id',
        'qty',
        'cost_price',
        'price',
        'total',
    ];

    public function pendingOrder()
    {
        return $this->belongsTo(PendingOrder::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
