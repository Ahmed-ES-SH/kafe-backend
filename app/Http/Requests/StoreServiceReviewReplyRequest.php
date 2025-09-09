<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceReviewReplyRequest extends FormRequest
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
            'content'      => 'required|string',
            'service_id'   => 'nullable|exists:services,id',
            'order_id'   =>   'nullable|exists:orders,id',
            'provider_id'  => 'required|exists:users,id',
            'purchase_id'  => 'required|exists:service_purchases,id',
            'review_id'    => 'required|exists:service_reviews,id',
            'recommend_rating' => 'nullable|integer|max:5',
            'service_quality_rating' => 'nullable|integer|max:5',
            'communication_rating' => 'nullable|integer|max:5',
        ];
    }


    public function messages(): array
    {
        return [
            'content.required'     => 'Reply content is required.',
            'content.string'       => 'Reply content must be a string.',
            'service_id.required'  => 'Service ID is required.',
            'service_id.exists'    => 'Service does not exist.',
            'provider_id.required' => 'Provider ID is required.',
            'provider_id.exists'   => 'Provider does not exist.',
            'purchase_id.required' => 'Purchase ID is required.',
            'purchase_id.exists'   => 'Purchase does not exist.',
            'review_id.required'   => 'Review ID is required.',
            'review_id.exists'     => 'Review does not exist.',
        ];
    }
}
