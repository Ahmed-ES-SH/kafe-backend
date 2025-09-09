<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class updateSectionRequest extends FormRequest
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
        $rules = [];

        // توليد قواعد الأعمدة column_1 إلى column_30
        for ($i = 1; $i <= 30; $i++) {
            // اجعل column_7 خاصًا بالصورة كما كان
            if ($i === 30) {
                $rules["column_$i"] = ['nullable', 'file', 'image', 'max:5048'];
            } else {
                $rules["column_$i"] = ['nullable', 'string'];
            }
        }

        return $rules;
    }
}
