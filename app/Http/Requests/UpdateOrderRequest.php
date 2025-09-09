<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderRequest extends FormRequest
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
    public function rules()
    {
        return [
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|nullable|string',
            'image' => 'sometimes|nullable|string',
            'category_id' => 'sometimes|required|exists:categories,id',
            'location' => 'sometimes|nullable|json',
            'is_location_available' => 'sometimes|boolean',
            'user_id' => 'sometimes|required|exists:users,id',
            'deadline' => 'nullable|integer',
            'is_physical' => 'boolean',
            'price_determined' => 'nullable|numeric',
            'duration_determined' => 'nullable|numeric',
            'status' => ['sometimes', 'string', 'in:open_for_offers,in_progress,completed,cancelled'],
            'min_budget' => 'sometimes|required|numeric|min:0',
            'max_budget' => 'sometimes|required|numeric|gte:min_budget',
            'is_public' => 'nullable|boolean'
        ];
    }


    public function messages()
    {
        return [
            'title.required' => [
                'ar' => 'عنوان الطلب مطلوب.',
                'en' => 'The order title is required.',
            ],
            'title.max' => [
                'ar' => 'عنوان الطلب لا يجب أن يزيد عن 255 حرفًا.',
                'en' => 'The order title must not exceed 255 characters.',
            ],
            'category_id.required' => [
                'ar' => 'فئة الطلب مطلوبة.',
                'en' => 'Category is required.',
            ],
            'category_id.exists' => [
                'ar' => 'فئة الطلب غير موجودة.',
                'en' => 'Category does not exist.',
            ],
            'user_id.required' => [
                'ar' => 'المستخدم مطلوب.',
                'en' => 'User is required.',
            ],
            'user_id.exists' => [
                'ar' => 'المستخدم غير موجود.',
                'en' => 'User does not exist.',
            ],
            'location.json' => [
                'ar' => 'مكان الطلب يجب أن يكون بيانات JSON صحيحة.',
                'en' => 'Location must be a valid JSON string.',
            ],
            'min_budget.required' => [
                'ar' => 'الحد الأدنى للميزانية مطلوب.',
                'en' => 'The minimum budget is required.',
            ],
            'min_budget.numeric' => [
                'ar' => 'الحد الأدنى للميزانية يجب أن يكون رقماً.',
                'en' => 'The minimum budget must be a number.',
            ],
            'min_budget.min' => [
                'ar' => 'الحد الأدنى للميزانية لا يمكن أن يكون سالباً.',
                'en' => 'The minimum budget cannot be negative.',
            ],
            'max_budget.required' => [
                'ar' => 'الحد الأقصى للميزانية مطلوب.',
                'en' => 'The maximum budget is required.',
            ],
            'max_budget.numeric' => [
                'ar' => 'الحد الأقصى للميزانية يجب أن يكون رقماً.',
                'en' => 'The maximum budget must be a number.',
            ],
            'max_budget.gte' => [
                'ar' => 'الحد الأقصى يجب أن يكون أكبر من أو يساوي الحد الأدنى.',
                'en' => 'The maximum budget must be greater than or equal to the minimum budget.',
            ],
        ];
    }
}
