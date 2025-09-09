<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTransactionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_id'     => 'required|exists:users,id',
            'type'        => 'required|in:deposit,withdrawal,purchase,sale,commission,refund,transfer',
            'amount'      => 'required|numeric|min:0.01',
            'direction'   => 'required|in:in,out',
            'status'      => 'nullable|in:pending,completed,failed',
            'source_type' => 'nullable|string|max:255',
            'source_id'   => 'nullable|integer',
            'note'        => 'nullable|string',
            'meta'        => 'nullable|array',
        ];
    }



    public function messages(): array
    {
        return [
            'user_id.required' => 'The user ID is required.',
            'user_id.exists'   => 'The selected user does not exist.',
            'type.required'    => 'The transaction type is required.',
            'type.in'          => 'The transaction type must be one of: deposit, withdrawal, purchase, sale, commission, refund, transfer.',
            'amount.required'  => 'The amount is required.',
            'amount.numeric'   => 'The amount must be a valid number.',
            'amount.min'       => 'The amount must be greater than zero.',
            'direction.required' => 'The transaction direction is required.',
            'direction.in'       => 'The direction must be either in or out.',
            'status.in'          => 'The status must be pending, completed, or failed.',
        ];
    }
}
