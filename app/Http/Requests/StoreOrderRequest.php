<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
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
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|file|max:5048',
            'category_id' => 'required|exists:categories,id',
            'min_budget' => 'required|numeric|min:0',
            'max_budget' => 'required|numeric|gte:min_budget',
            'location' => 'nullable|json',
            'deadline' => 'required|integer',
            'is_physical' => 'boolean',
            'is_location_available' => 'boolean',
            'user_id' => 'required|exists:users,id',
            'images' => "nullable|array",
            'keywords' => "nullable|array",
            'technologies_used' => "nullable|array",
            'order_additionals_detaile' => "nullable|array",
        ];
    }


    protected function prepareForValidation()
    {

        if ($this->has('technologies_used') && is_string($this->technologies_used)) {
            $this->merge([
                'technologies_used' => json_decode($this->technologies_used, true),
            ]);
        }

        if ($this->has('order_additionals_detaile') && is_string($this->order_additionals_detaile)) {
            $this->merge([
                'order_additionals_detaile' => json_decode($this->order_additionals_detaile, true),
            ]);
        }

        if ($this->has('keywords') && is_string($this->keywords)) {
            $this->merge([
                'keywords' => json_decode($this->keywords, true),
            ]);
        }
    }



    public function messages(): array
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
