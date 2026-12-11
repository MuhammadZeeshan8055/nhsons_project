<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SupplierLedger extends Model
{
    protected $table = 'supplier_ledgers';

    protected $fillable = [
        'supplier_id',
        'bill_number',
        'bill_amount',
        'amount_paid',
        'payment_account',
        'description',
        'transaction_date',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function paymentAccount()
    {
        return $this->belongsTo(Payment::class, 'payment_account');
    }
}
