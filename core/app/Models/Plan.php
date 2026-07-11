<?php

namespace App\Models;

use App\Traits\GlobalStatus;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use GlobalStatus;
    protected $fillable = [
        'name', 'price', 'ref_com', 'tree_com',
        'pairing_com',  'cash_back', 'pairing_per_day'
    ];
}
