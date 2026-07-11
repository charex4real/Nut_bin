<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransferRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check();
    }

    public function rules()
    {
        return [
            'source_field' => 'required|in:stockist_rebate,unilevel_bonus,direct,indirect,pairing_bonus,upgrade_bonus,royalty_wallet,pv_left_pairing,pv_right_pairing',
            'amount' => 'required|numeric|min:0.01',
        ];
    }

    public function messages()
    {
        return [
            'source_field.required' => 'Please select a source field to transfer from.',
            'amount.required' => 'Please enter an amount to transfer.',
            'amount.numeric' => 'Amount must be a valid number.',
            'amount.min' => 'Minimum transfer amount is :min.',
        ];
    }
}