<?php
// app/Models/Btransfer.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Btransfer extends Model
{
    protected $table = 'btransfers'; // Use existing transfers table
    
    protected $fillable = [
        'sender_id',
        'receiver_id',
        'amount',
        'status',
        'notes',
        'trx'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id')->withDefault([
            'name' => 'Deleted User',
            'username' => 'deleted_user'
        ]);
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receiver_id')->withDefault([
            'name' => 'Deleted User',
            'username' => 'deleted_user'
        ]);
    }

    // Add transaction ID if not exists
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($transfer) {
            if (empty($transfer->trx)) {
                $transfer->trx = 'BTRX' . time() . strtoupper(bin2hex(random_bytes(4)));
            }
        });
    }
}