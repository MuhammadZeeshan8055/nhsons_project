<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PendingOrder extends Model
{
    protected $table = 'pending_orders';

    protected $fillable = [
        'bill_number',
        'customer_id',
        'user_id',
        'tanggal',
        'total_paid',
        'payment_method',
        'payment_account',
        'grand_total',
        'status',
        'approved_by',
        'approved_at',
        'rejection_reason',
    ];

    protected $dates = [
        'approved_at',
        'created_at',
        'updated_at',
    ];

    public function items()
    {
        return $this->hasMany(PendingOrderItem::class);
    }

    public function paymentSplits()
    {
        return $this->hasMany(PendingOrderPayment::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }
}
