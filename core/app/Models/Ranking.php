<?php
// app/Models/Ranking.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ranking extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'badge_image', 'color_code',
        'required_pv_total', 'required_monthly_pv', 'sort_order', 'is_active',
        'requires_downline_ranking_id',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_rankings')
                    ->withPivot('achieved_date')
                    ->withTimestamps();
    }

    public function prerequisiteRanking()
    {
        return $this->belongsTo(Ranking::class, 'requires_downline_ranking_id');
    }
}