<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFavoriteRequest extends FormRequest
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
            'user_id' => 'required|exists:users,id',
            'item_type' => 'required|in:order,service',
            'order_id' => 'nullable|exists:orders,id|required_without:service_id',
            'service_id' => 'nullable|exists:services,id|required_without:order_id',
        ];
    }


    public function messages(): array
    {
        return [
            'order_id.required_without' => 'يجب تحديد الطلب أو الخدمة.',
            'service_id.required_without' => 'يجب تحديد الطلب أو الخدمة.',
            'order_id.exists' => 'الطلب المحدد غير موجود.',
            'service_id.exists' => 'الخدمة المحددة غير موجودة.',
        ];
    }
}
