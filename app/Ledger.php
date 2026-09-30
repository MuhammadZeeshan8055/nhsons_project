<?php



namespace App;



use Illuminate\Database\Eloquent\Model;



class Ledger extends Model

{

    protected $table = 'ledgers';



    protected $fillable = [

        'customer_id',

        'salesman_id',

        'bill_number',

        'bill_amount',

        'amount_paid',

        'payment_method',

        'payment_account',

        'description',

        'transaction_date',

    ];



    protected $hidden = ['created_at','updated_at'];



    public function customer()

    {

        return $this->belongsTo(Customer::class);

    }



    public function salesman()

    {

        return $this->belongsTo(User::class, 'salesman_id');

    }



    public function paymentAccount()

    {

        return $this->belongsTo(Payment::class, 'payment_account');

    }



    public function paymentSplits()

    {

        return $this->hasMany(LedgerPayment::class);

    }

}

