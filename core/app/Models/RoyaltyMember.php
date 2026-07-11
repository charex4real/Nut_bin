<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Admin-managed list of users enrolled in the royalty program.
 * Each member earns `percentage`% of cost_price when any of their
 * downlines (via the Matrix tree) redeem a product.
 */
class RoyaltyMember extends Model
{
    protected $fillable = [
        'user_id',
        'percentage',
        'is_active',
        'added_by',
        'notes',
    ];

    protected $casts = [
        'percentage' => 'decimal:2',
        'is_active'  => 'boolean',
    ];

    // ── Relationships ──────────────────────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function addedBy()
    {
        return $this->belongsTo(Admin::class, 'added_by');
    }

    public function royaltyTransactions()
    {
        return $this->hasMany(RoyaltyTransaction::class, 'user_id', 'user_id');
    }

    // ── Scopes ─────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
