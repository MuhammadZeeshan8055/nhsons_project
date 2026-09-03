<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AccountLedger extends Model
{
    protected $table = 'account_ledgers';

    protected $fillable = [
        'payment_id',
        'type',
        'amount',
        'balance_after',
        'to_whom',
        'description',
        'reference',
        'source',
        'source_id',
        'transaction_date',
        'created_by',
    ];

    public function payment()
    {
        return $this->belongsTo(Payment::class, 'payment_id');
    }

    public function scopeForAccount($query, $paymentId)
    {
        if ($paymentId === null || $paymentId === '' || $paymentId === 'cash') {
            return $query->whereNull('payment_id');
        }

        return $query->where('payment_id', $paymentId);
    }
}
