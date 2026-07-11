<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Immutable audit record for every royalty credit.
 * The unique constraint on (user_id, invoice_redemption_id, product_id)
 * is the hard database-level guard against double-crediting.
 *
 * status: 0 = pending, 1 = credited to royalty_wallet
 */
class RoyaltyTransaction extends Model
{
    protected $fillable = [
        'user_id',
        'downline_user_id',
        'order_id',
        'invoice_redemption_id',
        'product_id',
        'cost_price',
        'percentage',
        'amount',
        'status',
        'processed_at',
    ];

    protected $casts = [
        'cost_price'   => 'decimal:2',
        'percentage'   => 'decimal:2',
        'amount'       => 'decimal:2',
        'processed_at' => 'datetime',
    ];

    // ── Relationships ──────────────────────────────────────────────

    public function recipient()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function downline()
    {
        return $this->belongsTo(User::class, 'downline_user_id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function invoiceRedemption()
    {
        return $this->belongsTo(InvoiceRedemption::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // ── Scopes ─────────────────────────────────────────────────────

    // status is always written as 1 (credited) in a single atomic write.
    // The pending (0) state is reserved but never produced by current logic.
    public function scopeCredited($query)
    {
        return $query->where('status', 1);
    }
}
