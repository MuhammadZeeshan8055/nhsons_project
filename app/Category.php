<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name'];

    // Custom display order for dropdowns / lists
    public function scopeOrdered($query)
    {
        return $query->orderByRaw("CASE name
            WHEN 'NH' THEN 1
            WHEN 'STS' THEN 2
            WHEN 'SPACERS MASTER' THEN 3
            WHEN 'CLASSIC' THEN 4
            WHEN 'KING MASTER' THEN 5
            WHEN 'Tools' THEN 6
            WHEN 'Gola ( S S )' THEN 7
            WHEN 'Gola ( aluminium )' THEN 8
            ELSE 99
        END");
    }
}
