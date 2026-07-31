<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PendingOrderPayment extends Model
{
    protected $table = 'pending_order_payments';

    protected $fillable = [
        'pending_order_id',
        'payment_method',
        'payment_account',
        'amount',
    ];

    public function pendingOrder()
    {
        return $this->belongsTo(PendingOrder::class);
    }

    public function account()
    {
        return $this->belongsTo(Payment::class, 'payment_account');
    }
}
