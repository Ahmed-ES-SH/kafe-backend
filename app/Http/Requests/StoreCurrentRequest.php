<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCurrentRequest extends FormRequest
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
            'service_id' => ['required', 'exists:services,id'],
            'buyer_id'   => ['required', 'exists:users,id'],
            'seller_id'  => ['required', 'exists:users,id', 'different:buyer_id'],
            'amount'     => ['required', 'numeric', 'min:1'],
            'commission' => ['required', 'numeric', 'min:0'],
            'net_amount' => ['required', 'numeric', 'min:0'],
            'status'     => ['nullable', 'in:pending,in_progress,delivered,completed,cancelled,disputed'],
        ];
    }
}
