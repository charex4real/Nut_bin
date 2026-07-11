<?php

namespace App\Models;

use App\Constants\Status;
use App\Traits\UserNotify;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasApiTokens, UserNotify, Notifiable;

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token', 'ver_code', 'balance', 'kyc_data'
    ];

     protected $fillable = [
        'username', 'email', 'password', 'unilevel_bonus',
        'last_monthly_purchase_at', 'monthly_purchase_history',
        'balance', 'stockist_rebate','unilevel_bonus', 'direct',
        'indirect', 'pairing_bonus', 'upgrade_bonus', 'royalty_wallet',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        
        'balance' => 'decimal:2',
        'stockist_rebate' => 'decimal:2',
        'unilevel_bonus' => 'decimal:2',
        'direct' => 'decimal:2',
        'indirect' => 'decimal:2',
        'pairing_bonus' => 'decimal:2',
        'upgrade_bonus'    => 'decimal:2',
        'royalty_wallet'   => 'decimal:2',
        'monthly_purchase_history'  => 'array',

        'email_verified_at' => 'datetime',
        'kyc_data' => 'object', 
        'ver_code_send_at' => 'datetime',
        'last_monthly_purchase_at',
        'monthly_purchase_history'
    ];
    
    // CREATING AWARD AND RANKING
    protected $appends = ['total_pv', 'formatted_pv', 'rank_progress'];

    public function matrix()
    {
        return $this->hasOne(Matrix::class);
    }
    public function awards()
    {
        return $this->belongsToMany(Award::class, 'user_awards')
                    ->withPivot('achieved_date', 'paid_at', 'paid_by')
                    ->withTimestamps()
                    ->orderBy('level');
    }

    public function rankings()
    {
        return $this->belongsToMany(Ranking::class, 'user_rankings')
                    ->withPivot('achieved_date')
                    ->withTimestamps()
                    ->orderBy('required_pv_total');
    }

    public function hasRanking($rankingId): bool
    {
        return $this->rankings()->where('ranking_id', $rankingId)->exists();
    }

    // Accessors
    public function getTotalPvAttribute()
    {
        return $this->matrix ? ($this->matrix->pv_left + $this->matrix->pv_right) : 0;
    }

    public function getFormattedPvAttribute()
    {
        $pv = $this->total_pv;
        if ($pv >= 1000000) {
            return round($pv / 1000000, 1) . 'M';
        }
        if ($pv >= 1000) {
            return round($pv / 1000, 1) . 'K';
        }
        return $pv;
    }

    public function getRankProgressAttribute()
    {
        $currentRank = $this->getCurrentRanking();
        if (!$currentRank) return 0;

        $nextRank = Ranking::where('required_pv_total', '>', $currentRank->required_pv_total)
            ->where('is_active', true)
            ->orderBy('required_pv_total')
            ->first();

        if (!$nextRank) return 100;

        $range = $nextRank->required_pv_total - $currentRank->required_pv_total;
        $progress = $this->total_pv - $currentRank->required_pv_total;

        if ($range <= 0) return 100;
        
        return min(100, round(($progress / $range) * 100, 2));
    }

    // Methods
    public function getCurrentRanking()
    {
        // Primary: highest ranking stored in user_rankings (after explicit assignment).
        $stored = $this->rankings()->orderBy('required_pv_total', 'desc')->first();
        if ($stored) {
            return $stored;
        }

        // Fallback for users not yet processed: PV-only rankings (no downline req).
        return Ranking::where('required_pv_total', '<=', $this->total_pv)
            ->whereNull('requires_downline_ranking_id')
            ->where('is_active', true)
            ->orderBy('required_pv_total', 'desc')
            ->first();
    }

    public function getNextRanking()
    {
        $achievedIds = $this->rankings()->pluck('rankings.id')->toArray();
        return Ranking::where('is_active', true)
            ->whereNotIn('id', $achievedIds)
            ->orderBy('required_pv_total')
            ->first();
    }
 
    public function getAchievableAwards()
    {
        $matrix = $this->matrix;
        if (!$matrix) return collect();

        $achievedAwardIds = $this->awards()->pluck('awards.id')->toArray();
        //dd($achievedAwardIds);
        $awards = Award::where('required_pv_total', '<=', $matrix->pv_left + $matrix->pv_right)
            ->where('required_pv_left', '<=', $matrix->pv_left)
            ->where('required_pv_right', '<=', $matrix->pv_right)
            ->where('is_active', true)
            ->whereNotIn('id', $achievedAwardIds)
            ->orderBy('required_pv_total')
            ->get();
            //return 
    }

    public function hasAward($awardId)
    {
        return $this->awards()->where('award_id', $awardId)->exists();
    }
    

    // END AWARD AND RANKING

    
    public function sentTransfers()
    {
        return $this->hasMany(Btransfer::class, 'sender_id');
    }

    public function receivedTransfers()
    {
        return $this->hasMany(Btransfer::class, 'receiver_id');
    }


    public function loginLogs()
    {
        return $this->hasMany(UserLogin::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class)->orderBy('id', 'desc');
    }

    public function deposits()
    {
        return $this->hasMany(Deposit::class)->where('status', '!=', Status::PAYMENT_INITIATE);
    }

    public function withdrawals()
    {
        return $this->hasMany(Withdrawal::class)->where('status', '!=', Status::PAYMENT_INITIATE);
    }

    public function tickets()
    {
        return $this->hasMany(SupportTicket::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function refBy()
    {
        return $this->belongsTo(User::class, 'ref_by');
    }

    public function fullname(): Attribute
    {
        return new Attribute(
            get: fn () => $this->firstname . ' ' . $this->lastname,
        );
    }
    

    public function mobileNumber(): Attribute
    {
        return new Attribute(
            get: fn () => $this->dial_code . $this->mobile,
        );
    }

    //stockist    
    public function stockist()
    {
        return $this->hasOne(Stockist::class);
    }

    public function isStockist()
    {
        return !is_null($this->stockist);
    }

    public function getIsVerifiedStockistAttribute()
    {
        return $this->stockist && $this->stockist->is_verified;
    }


    // SCOPES
    public function scopeActive($query)
    {
        return $query->where('status', Status::USER_ACTIVE)->where('ev', Status::VERIFIED)->where('sv', Status::VERIFIED);
    }

    public function scopePaidUser($query)
    {
        return $query->where('plan_id', '!=', 0);
    }
    public function scopeFreeUser($query)
    {
        return $query->where('plan_id', 0);
    }

    public function scopeBanned($query)
    {
        return $query->where('status', Status::USER_BAN);
    }

    public function scopeEmailUnverified($query)
    {
        return $query->where('ev', Status::UNVERIFIED);
    }

    public function scopeMobileUnverified($query)
    {
        return $query->where('sv', Status::UNVERIFIED);
    }

    public function scopeKycUnverified($query)
    {
        return $query->where('kv', Status::KYC_UNVERIFIED);
    }

    public function scopeKycPending($query)
    {
        return $query->where('kv', Status::KYC_PENDING);
    }

    public function scopeEmailVerified($query)
    {
        return $query->where('ev', Status::VERIFIED);
    }

    public function scopeMobileVerified($query)
    {
        return $query->where('sv', Status::VERIFIED);
    }

    public function scopeWithBalance($query)
    {
        return $query->where('balance', '>', 0);
    }
    public function scopeWithProductBalance($query)
    {
        return $query->where('product_wallet', '>', 0);
    }

    public function deviceTokens()
    {
        return $this->hasMany(DeviceToken::class);
    }

    public function userExtra()
    {
        return $this->hasOne(UserExtra::class);
    }

    public function userMatrix()
    {
        return $this->hasOne(Matrix::class);
    }

    // Add this relationship
    public function matches()
    {
        return $this->hasMany(UserMatch::class);
    }

    public function todayMatches()
    {
        return $this->hasOne(UserMatch::class)
            ->whereDate('match_date', today());
    }
    //product new

    public function cart()
    {
        return $this->hasOne(Cart::class)->withDefault([
            'user_id' => $this->id,
            'total_amount' => 0
        ]);
    }

    public function orders(){
        return $this->hasMany(Order::class);
    }

    public function orderStatus(){
        return $this->hasMany(Order::class)->where('status', 1);
    }
    public function invoiceRedemptions(){
        return $this->hasMany(InvoiceRedemption::class);
    }

    public function getTotalInvoiceRedemptionAttribute()
    { 
        return $this->invoiceRedemptions->sum('total_amount') ?? 0;
    } 

    public function getTotalOrderAmountAttribute()
    { 
        return $this->orderStatus->sum('total_amount') ?? 0;
    }


    public function getCartItemsCountAttribute()
    {
        return $this->cart->items->sum('quantity') ?? 0;
    }



    public function getCartItemCountAttribute()
    {
        return $this->cart->items->count() ?? 0;
    }

    public function getWalletBalanceAttribute(){
        return $this->balance ?? 0;
    }
    public function getRepurchaseBalanceAttribute(){
        return $this->product_wallet ?? 0;
    }

    public function getRoyaltyBalanceAttribute(): float
    {
        return (float) ($this->royalty_wallet ?? 0);
    }

    // ── Royalty relationships ───────────────────────────────────────

    public function royaltyMember()
    {
        return $this->hasOne(RoyaltyMember::class);
    }

    public function royaltyTransactions()
    {
        return $this->hasMany(RoyaltyTransaction::class)->orderBy('id', 'desc');
    }

    public function isRoyaltyMember(): bool
    {
        return $this->royaltyMember()->where('is_active', true)->exists();
    }

    public function deductWallet($amount)
    {
        if ($this->balance >= $amount) {
            $this->balance -= $amount;
            $this->save();
            return true;
        }
        return false;
    }

    public function productDeductWallet($amount)
    {
        if ($this->product_wallet >= $amount) {
            $this->product_wallet -= $amount;
            $this->save();
            return true;
        }
        return false;
    }

    // Helper method to get all bonus fields with their amounts
    public function getBonusFields(){
        return [
            'stockist_rebate' => [
                'amount' => $this->stockist_rebate,
                'label' => 'Stockist-Rebate',
                'bg' =>'bg-gradient-warning'
            ],
            'direct' => [
                'amount' => $this->direct,
                'label' => 'Direct Bonus',
                'bg' =>'bg-gradient-success'
            ],
            'indirect' => [
                'amount' => $this->indirect,
                'label' => 'Indirect Bonus',
                'bg' =>'bg-gradient-info'
            ],
            'pairing_bonus' => [
                'amount' => $this->pairing_bonus,
                'label' => 'Pairing Bonus',
                'bg' =>'bg-gradient-success'
            ],
            'upgrade_bonus' => [
                'amount' => $this->upgrade_bonus,
                'label' => 'Upgrade Bonus',
                'bg' =>'bg-gradient-warning'
            ],
            'royalty_wallet' => [
                'amount' => $this->royalty_wallet,
                'label' => 'Royalty Bonus',
                'bg'    => 'bg-gradient-primary',
            ],
        ];
    }

    // Get total available bonus amount
    public function getTotalAvailableBonus()
    {
        return collect($this->getBonusFields())->sum('amount');
    }

    /**
     * Check if user has made purchase for current month
     */
    public function hasMadeMonthlyPurchase()
    {
        $currentMonth = now()->format('Y-m');
        
        // Check if we have a record in monthly purchase history
        $history = $this->monthly_purchase_history ?? [];
        if (in_array($currentMonth, $history)) {
            return true;
        }

        // Check orders from current month
        $hasOrderThisMonth = $this->orders()
            ->where('status', '!=', 2)
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->exists();

        return $hasOrderThisMonth;
    }

    /**
     * Get months user has skipped purchases
     */
    public function getSkippedMonths()
    {
        $joinedAt = $this->created_at;
        $currentDate = now();
        $skippedMonths = [];
           // dd($joinedAt);
        // Start from the month after user joined
        $startMonth = $joinedAt->copy()->addMonth()->startOfMonth();
        
        while ($startMonth->lte($currentDate)) {
            $monthKey = $startMonth->format('Y-m');
            
            // Check if user made purchase that month
            $hasPurchase = $this->orders()
                ->where('status', '!=', 2)
                ->whereYear('created_at', $startMonth->year)
                ->whereMonth('created_at', $startMonth->month)
                ->exists();

            // Also check monthly purchase history
            $history = $this->monthly_purchase_history ?? [];
            $hasPurchase = $hasPurchase || in_array($monthKey, $history);

            if (!$hasPurchase) {
                $skippedMonths[] = $monthKey;
            }

            $startMonth->addMonth();
        }

        return $skippedMonths;
    }

    /**
     * Check if user can transfer from unilevel bonus
     */
    public function canTransferFromUnilevelBonus()
    {
        // User must have made purchase for current month
        if (!$this->hasMadeMonthlyPurchase()) {
            return false;
        }


        // User must have no skipped months
        $skippedMonths = $this->getSkippedMonths();
        return empty($skippedMonths);
    }

    /**
     * Record monthly purchase
     */
    public function recordMonthlyPurchase()
    {
        $currentMonth = now()->format('Y-m');
        $history = $this->monthly_purchase_history ?? [];
        //dd($currentMonth);
       //var_dump($history);
        if (!in_array($currentMonth, $history)) {
            $history[] = $currentMonth;
            $this->update([
                'monthly_purchase_history' => $history,
                'last_monthly_purchase_at' => now()
            ]);
        }
    }  // "2025-11" 2025-11   "["2025-11"]"

    /**
     * Get current month purchase status
     */
    public function getCurrentMonthPurchaseStatus()
    {
        $currentMonth = now()->format('Y-m');
        //
        $hasPurchase = $this->hasMadeMonthlyPurchase();
        //dd($this);
        $skippedMonths = $this->getSkippedMonths();
        //dd($this->canTransferFromUnilevelBonus());
        return [
            'current_month' => $currentMonth,
            'has_purchase' => $hasPurchase,
            'skipped_months' => $skippedMonths,
            'skipped_count' => count($skippedMonths),
            'can_transfer' => $this->canTransferFromUnilevelBonus()
        ];
    }
    
    // Method to get total plan price for all users
    public static function getTotalPlanPrice()
    {
        return self::with('plan')
            ->get()
            ->sum(function ($user) {
                return $user->plan->price ?? 0;
            });
    }
}
