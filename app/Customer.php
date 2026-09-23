<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = ['nama', 'alamat', 'email', 'telepon', 'salesperson_id'];

    protected $hidden = ['created_at', 'updated_at'];

    public function ledgers()
    {
        return $this->hasMany(Ledger::class);
    }

    public function salesperson()
    {
        return $this->belongsTo(User::class, 'salesperson_id');
    }
}
