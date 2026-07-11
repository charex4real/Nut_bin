<?php
// app/Models/Award.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Award extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'image_path',
        'required_pv_total', 'required_pv_left',
        'required_pv_right', 'level', 'sort_order', 'is_active',
        'requires_downline_award_id',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_awards')
                    ->withPivot('achieved_date', 'paid_at', 'paid_by')
                    ->withTimestamps();
    }

    // The award that must be held by at least one downliner on EACH leg
    // before this award can be earned. Null = no downline prerequisite.
    public function prerequisiteAward()
    {
        return $this->belongsTo(Award::class, 'requires_downline_award_id');
    }
}