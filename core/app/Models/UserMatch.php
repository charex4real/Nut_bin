<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserMatch extends Model
{
    use HasFactory;
    

    protected $fillable = [
        'user_id',
        'match_date',
        'match_count'
    ];

    protected $casts = [
        'match_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
