<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceRequest extends FormRequest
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
            'user_id' => ['required', 'exists:users,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:5'],
            'revisions_numbers' => ['required', 'numeric'],
            'delivery_time' => ['required', 'integer', 'min:1'],
            'category_id' => ['required', 'exists:categories,id'],
            'image' => ['required', 'image', 'max:5048'],
            'images' => ['required', 'array'],
            'images.*' => ['required_with:images', 'image', 'max:5048'],
            'location' => ['nullable', 'json'],
            'addons' => ['nullable', 'array'],
            'addons.*.title' => ['required_with:addons', 'string', 'max:255'],
            'addons.*.description' => ['required_with:addons', 'string'],
            'addons.*.price' => ['required_with:addons', 'numeric', 'min:0'],
            'addons.*.extra_days' => ['required_with:addons', 'integer', 'min:0'],
            'keywords' => ['required', 'array'],
            'keywords.*.keyword' => ['required_with:keywords', 'string', 'max:255'],
            'status' => ['required', 'in:pending,approved,rejected,suspended'],
            'technologies_used' => ['required', 'array'],
            'is_physical' => ['nullable', 'boolean'],
            'features' => ['required', 'array'],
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


        if ($this->has('keywords') && is_string($this->keywords)) {
            $this->merge([
                'keywords' => json_decode($this->keywords, true),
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
            'title.required' => [
                'ar' => 'عنوان الخدمة مطلوب.',
                'en' => 'The service title is required.',
            ],
            'title.string' => [
                'ar' => 'يجب أن يكون عنوان الخدمة نصًا.',
                'en' => 'The title must be a string.',
            ],

            'description.required' => [
                'ar' => 'الوصف مطلوب.',
                'en' => 'The description is required.',
            ],


            'revisions_numbers.required' => [
                'ar' => 'عدد المراجعات مطلوب.',
                'en' => 'The Revisions Numbers is required.',
            ],


            'price.required' => [
                'ar' => 'السعر مطلوب.',
                'en' => 'The price is required.',
            ],



            'delivery_time.required' => [
                'ar' => 'مدة التسليم مطلوبة.',
                'en' => 'Delivery time is required.',
            ],

            'category_id.required' => [
                'ar' => 'القسم مطلوب.',
                'en' => 'The category is required.',
            ],
            'category_id.exists' => [
                'ar' => 'القسم المحدد غير موجود.',
                'en' => 'The selected category does not exist.',
            ],

            'image.image' => [
                'ar' => 'الملف يجب أن يكون صورة.',
                'en' => 'The file must be an image.',
            ],

            'addons.*.title.required_with' => [
                'ar' => 'عنوان الترقية (بالإنجليزية) مطلوب.',
                'en' => 'Addon title (EN) is required.',
            ],
            'addons.*.title_ar.required_with' => [
                'ar' => 'عنوان الترقية (بالعربية) مطلوب.',
                'en' => 'Addon title (AR) is required.',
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
