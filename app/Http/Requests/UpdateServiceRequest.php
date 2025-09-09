<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateServiceRequest extends FormRequest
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
            'title' => ['nullable', 'string', 'min:8',  'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['nullable', 'numeric', 'min:5'],
            'revisions_numbers' => ['nullable', 'numeric'],
            'delivery_time' => ['nullable', 'integer', 'min:1'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'image' => ['nullable', 'image', 'max:5048'],
            'images' => ['nullable', 'array'],
            'deleted_images' => ['nullable', 'array'],
            'deleted_addons' => ['nullable', 'array'],
            'addons' => ['nullable', 'array'],
            'addons.*.title' => ['required_with:addons', 'string', 'max:255'],
            'addons.*.description' => ['required_with:addons', 'string'],
            'addons.*.price' => ['required_with:addons', 'numeric', 'min:0'],
            'addons.*.extra_days' => ['required_with:addons', 'integer', 'min:0'],
            'active' => ['nullable', 'in:1,0'],
            'order' => ['nullable', 'integer'],
            'contact_fee' => ['nullable'],
            'platform_fee' => ['nullable'],
            'platform_fee_type' => ['nullable'],
            'service_features' => ['nullable', 'array'],
            'service_features' => ['nullable', 'array'],
            'service_features.*.title' => ['required', 'string', 'max:255'],
            'status' => ['nullable', 'in:pending,approved,rejected,suspended'],
            'keywords' => ['nullable', 'array'],
            'is_physical' => ['nullable', 'boolean'],
            'location' => ['sometimes', 'nullable', 'json'],
            'technologies_used' => ['nullable', 'array'],
            'features' => ['nullable', 'array'],
            'keywords.*.keyword' => ['required_with:keywords', 'string', 'max:255'],
            'features.*.title' => ['required_with:features', 'string', 'max:255'],
        ];
    }

    protected function prepareForValidation()
    {
        // فك JSON addons إن كانت سلسلة
        if ($this->has('addons') && is_string($this->addons)) {
            $this->merge([
                'addons' => json_decode($this->addons, true),
            ]);
        }

        if ($this->has('features') && is_string($this->features)) {
            $this->merge([
                'features' => json_decode($this->features, true),
            ]);
        }


        if ($this->has('technologies_used') && is_string($this->technologies_used)) {
            $this->merge([
                'technologies_used' => json_decode($this->technologies_used, true),
            ]);
        }

        if ($this->has('service_features') && is_string($this->service_features)) {
            $this->merge([
                'service_features' => json_decode($this->service_features, true),
            ]);
        }


        if ($this->has('deleted_features') && is_string($this->deleted_features)) {
            $this->merge([
                'deleted_features' => json_decode($this->deleted_features, true),
            ]);
        }


        if ($this->has('keywords') && is_string($this->keywords)) {
            $this->merge([
                'keywords' => json_decode($this->keywords, true),
            ]);
        }

        // فك JSON deletedAddons إن كانت سلسلة
        if ($this->has('deletedAddons') && is_string($this->deletedAddons)) {
            $this->merge([
                'deletedAddons' => json_decode($this->deletedAddons, true),
            ]);
        }
        if ($this->has('deleted_images') && is_string($this->deleted_images)) {
            $this->merge([
                'deleted_images' => json_decode($this->deleted_images, true),
            ]);
        }
        if ($this->has('images') && is_string($this->images)) {
            $this->merge([
                'images' => json_decode($this->images, true),
            ]);
        }
    }


    public function messages(): array
    {
        return [
            'title.string' => [
                'ar' => 'يجب أن يكون عنوان الخدمة نصًا.',
                'en' => 'The title must be a string.',
            ],
            'title.max' => [
                'ar' => 'يجب ألا يتجاوز العنوان 255 حرفًا.',
                'en' => 'The title must not exceed 255 characters.',
            ],

            'description.string' => [
                'ar' => 'يجب أن يكون الوصف نصًا.',
                'en' => 'The description must be a string.',
            ],

            'revisions_numbers.numeric' => [
                'ar' => 'المراجعات يجب ان تكون رقم .',
                'en' => 'The Revisions Numbers Must be a number .',
            ],

            'price.numeric' => [
                'ar' => 'يجب أن يكون السعر رقمًا.',
                'en' => 'The price must be a number.',
            ],
            'price.min' => [
                'ar' => 'أقل سعر مسموح به هو 5 دولار.',
                'en' => 'The minimum price is $5.',
            ],

            'delivery_time.integer' => [
                'ar' => 'يجب أن تكون مدة التسليم رقمًا صحيحًا.',
                'en' => 'Delivery time must be an integer.',
            ],
            'delivery_time.min' => [
                'ar' => 'يجب ألا تقل مدة التسليم عن يوم واحد.',
                'en' => 'Delivery time must be at least one day.',
            ],

            'category_id.exists' => [
                'ar' => 'القسم المحدد غير موجود.',
                'en' => 'The selected category does not exist.',
            ],



            'status.in' => [
                'ar' => 'حالة الخدمة غير صالحة.',
                'en' => 'Invalid service status.',
            ],



            'addons.*.title.required_with' => [
                'ar' => 'عنوان الترقية (بالإنجليزية) مطلوب.',
                'en' => 'Addon title (EN) is required.',
            ],
            'addons.*.price.required_with' => [
                'ar' => 'السعر مطلوب لكل ترقية.',
                'en' => 'Price is required for each addon.',
            ],
            'addons.*.extra_days.required_with' => [
                'ar' => 'عدد الأيام الإضافية مطلوب.',
                'en' => 'Extra days are required.',
            ],
            'keywords.array' => [
                'ar' => 'يجب أن تكون الكلمات المفتاحية على شكل مصفوفة.',
                'en' => 'The keywords field must be an array.',
            ],
            'keywords.*.keyword.required_with' => [
                'ar' => 'حقل الكلمة المفتاحية مطلوب.',
                'en' => 'The keyword field is required.',
            ],
            'keywords.*.keyword.string' => [
                'ar' => 'الكلمة المفتاحية يجب أن تكون نصاً.',
                'en' => 'The keyword must be a string.',
            ],
            'keywords.*.keyword_ar.string' => [
                'ar' => 'الكلمة المفتاحية بالعربية يجب أن تكون نصاً.',
                'en' => 'The Arabic keyword must be a string.',
            ],
        ];
    }
}
