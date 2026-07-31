<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'payments';

    protected $fillable = [
        'method',
        'name',
        'account_no',
        'is_active',
        'sort_order',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }

    public function displayLabel()
    {
        if ($this->account_no) {
            return $this->account_no . ' · ' . $this->name;
        }

        return $this->name;
    }
}
