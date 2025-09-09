<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;


class StoreOrderAdditionalDetailesRequest extends FormRequest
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
            'order_id' => ['required', 'exists:orders,id'],
            'additional_type' => ['required', Rule::in(['file', 'pdf', 'text'])],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],

            // Make file_path required only if the type is file or pdf
            'file_path' => [
                'nullable',
                'string',
                'max:10240',
                Rule::requiredIf(function () {
                    return in_array($this->input('additional_type'), ['file', 'pdf']);
                }),
            ],
        ];
    }



    public function messages(): array
    {
        return [
            'order_id.required' => 'Order ID is required.',
            'order_id.exists' => 'The selected order does not exist.',

            'additional_type.required' => 'Additional type is required.',
            'additional_type.in' => 'Invalid additional type selected.',

            'title.required' => 'Title is required.',
            'title.max' => 'Title must not exceed 255 characters.',

            'description.string' => 'Description must be a valid string.',

            'file_path.required' => 'File path is required when the type is file or pdf.',
        ];
    }
}
