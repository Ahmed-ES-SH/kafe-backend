<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreInvoiceRequest extends FormRequest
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
            'user_id'        => 'required|exists:users,id',
            'service_id'     => 'nullable|exists:services,id',
            'order_id'       => 'nullable|exists:orders,id',
            'type'           => 'required|in:service,contact,add_credit',
            'invoice_number' => 'required|string|unique:invoices,invoice_number',
            'amount'         => 'required|numeric|min:0.01',
            'paid_at'        => 'nullable|date',
        ];
    }


    public function messages(): array
    {
        return [
            'user_id.required'    => 'The user ID is required.',
            'user_id.exists'      => 'The selected user does not exist.',
            'service_id.exists'   => 'The selected service does not exist.',
            'order_id.exists'     => 'The selected order does not exist.',
            'type.required'       => 'The invoice type is required.',
            'type.in'             => 'The invoice type must be one of: service, contact, add_credit.',
            'invoice_number.required' => 'The invoice number is required.',
            'invoice_number.unique'   => 'The invoice number must be unique.',
            'amount.required'     => 'The amount is required.',
            'amount.numeric'      => 'The amount must be a valid number.',
            'amount.min'          => 'The amount must be greater than zero.',
            'paid_at.date'        => 'The paid_at field must be a valid date.',
        ];
    }
}
