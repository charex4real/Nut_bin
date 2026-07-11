<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Matrix extends Model
{
 
    protected $fillable = [
        'stage_id', 
        'user_id', 
        'parent_id', 
        'left', 
        'right', 
        'is_active'
    ];
    
    public function stage()
    {
        return $this->belongsTo(MatrixStage::class, 'stage_id');
    }
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function parent()
    {
        return $this->belongsTo(Matrix::class, 'parent_id');
    }
    
    // Get left child user
    public function leftChildUser()
    {
        return $this->belongsTo(User::class, 'left');
    }
    
    // Get right child user
    public function rightChildUser()
    {
        return $this->belongsTo(User::class, 'right');
    }
     
    // Get left child matrix entry
    public function leftChildMatrix()
    {
        return $this->belongsTo(Matrix::class, 'left', 'user_id');
    }
    
    // Get right child matrix entry
    public function rightChildMatrix()
    {
        return $this->belongsTo(Matrix::class, 'right', 'user_id');
    }
    
    // Get all children
    public function parentMatric()
    {
        return Matrix::where('user_id', $this->parent_id)->first();
    }

    public function children()
    {
        return Matrix::where('parent_id', $this->id)->get();
    }
    
    // Get available positions
    public function getAvailablePositions()
    {
        $available = [];
        if (!$this->left) $available[] = 'left';
        if (!$this->right) $available[] = 'right';
        return $available;
    }

    // Helper method to get all bonus fields with their amounts
    public function getPairingFields(){
        return [
            
            'pv_left_pairing' => [
                'amount' => $this->pv_left_pairing,
                'label' => 'Pairing left bonus',
                'bg' =>'bg-gradient-primary'
            ],
            'pv_right_pairing' => [
                'amount' => $this->pv_right_pairing,
                'label' => 'Pairing right bonus',
                'bg' =>'bg-gradient-success'
            ],
            
        ];
    }

    // Get total available bonus amount
    public function getTotalPairingBonus()
    {
        return collect($this->getPairingFields())->sum('amount');
    }
}