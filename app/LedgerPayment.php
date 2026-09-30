<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LedgerPayment extends Model
{
    protected $table = 'ledger_payments';

    protected $fillable = [
        'ledger_id',
        'payment_method',
        'payment_account',
        'amount',
    ];

    public function ledger()
    {
        return $this->belongsTo(Ledger::class);
    }

    public function account()
    {
        return $this->belongsTo(Payment::class, 'payment_account');
    }
}
