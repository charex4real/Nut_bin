<?php
// app/Http\Requests/BtransferRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BtransferRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $user = $this->user();
        
        return [
            'receiver_id' => [
                'required',
                'exists:users,id',
                Rule::notIn([$user->id])
            ],
            'amount' => [
                'required',
                'numeric',
                'min:0.01',
                'max:' . $user->visa,
                function ($attribute, $value, $fail) {
                    if (filter_var($value, FILTER_VALIDATE_FLOAT) === false) {
                        $fail('The amount must be a valid number.');
                    }
                }
            ],
            'notes' => 'nullable|string|max:500'
        ];
    }

    public function messages()
    {
        return [
            'receiver_id.not_in' => 'You cannot transfer to yourself.',
            'amount.max' => 'Amount cannot exceed your available balance of $' . number_format($this->user()->visa, 2),
            'amount.min' => 'Minimum transfer amount is $0.01'
        ];
    }

    public function attributes()
    {
        return [
            'receiver_id' => 'recipient',
            'amount' => 'transfer amount'
        ];
    }
}