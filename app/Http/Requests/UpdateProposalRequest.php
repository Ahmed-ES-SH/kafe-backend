<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProposalRequest extends FormRequest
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
            'description' => 'sometimes|required|string|min:10',
            'price' => 'sometimes|required|numeric|min:0',
            'delivery_time' => 'sometimes|required|integer|min:1',
            'status' => 'sometimes|required|in:pending,accepted,rejected',
        ];
    }
}
