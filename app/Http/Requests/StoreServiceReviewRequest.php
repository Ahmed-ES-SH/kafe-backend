<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreServiceReviewRequest extends FormRequest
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
            'purchase_id' => [
                'nullable',
                'integer',
                Rule::unique('service_reviews', 'purchase_id'), // كل عملية شراء يمكن تقييمها مرة واحدة
            ],
            'rating' => 'required|integer|min:1|max:5',
            'content' => 'required|string|min:10',
            'user_id' => 'required|exists:users,id',
            'provider_id' => 'required|exists:users,id',
        ];
    }


    public function messages(): array
    {
        return [
            'purchase_id.required' => 'يجب تحديد عملية الشراء.',
            'purchase_id.unique' => 'لقد قمت بتقييم هذه العملية مسبقًا.',
            'rating.required' => 'يرجى إدخال التقييم.',
            'rating.min' => 'أقل تقييم هو 1.',
            'rating.max' => 'أعلى تقييم هو 5.',
            'content.required' => 'يرجى كتابة المراجعة.',
            'content.min' => 'المراجعة يجب أن تحتوي على 10 أحرف على الأقل.',
        ];
    }
}
