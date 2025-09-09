<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactMessageRequest extends FormRequest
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
            'name'    => 'required|string|max:255',          // الاسم مطلوب وبحد أقصى 255 حرفًا.
            'email'   => 'required|email|max:255',          // البريد الإلكتروني مطلوب ويجب أن يكون تنسيقه صحيحًا.
            'phone_number'   => 'required|string|max:20',          // الهاتف اختياري وبحد أقصى 20 حرفًا.
            'subject' => 'nullable|string|max:255',         // الموضوع اختياري وبحد أقصى 255 حرفًا.
            'content' => 'required|string|min:10',          // الرسالة مطلوبة وبحد أدنى 10 أحرف.
        ];
    }


    public function messages()
    {
        return [
            'name.required' => [
                'ar' => 'الاسم مطلوب',
                'en' => 'The name is required.',
            ],
            'name.max' => [
                'ar' => 'يجب ألا يتجاوز الاسم 255 حرفًا.',
                'en' => 'The name must not exceed 255 characters.',
            ],
            'email.required' => [
                'ar' => 'البريد الإلكتروني مطلوب.',
                'en' => 'The email is required.',
            ],
            'email.email' => [
                'ar' => 'يجب أن يكون البريد الإلكتروني بصيغة صحيحة.',
                'en' => 'The email must be a valid email address.',
            ],
            'email.max' => [
                'ar' => 'يجب ألا يتجاوز البريد الإلكتروني 255 حرفًا.',
                'en' => 'The email must not exceed 255 characters.',
            ],
            'phone_number.required' => [
                'ar' => 'رقم الهاتف مطلوب.',
                'en' => 'The phone number is required.',
            ],
            'phone_number.string' => [
                'ar' => 'يجب أن يكون رقم الهاتف نصًا.',
                'en' => 'The phone number must be a string.',
            ],
            'phone_number.max' => [
                'ar' => 'يجب ألا يتجاوز رقم الهاتف 20 حرفًا.',
                'en' => 'The phone number must not exceed 20 characters.',
            ],
            'subject.max' => [
                'ar' => 'يجب ألا يتجاوز الموضوع 255 حرفًا.',
                'en' => 'The subject must not exceed 255 characters.',
            ],
            'content.required' => [
                'ar' => 'محتوى الرسالة مطلوب.',
                'en' => 'The message content is required.',
            ],
            'content.string' => [
                'ar' => 'يجب أن يكون محتوى الرسالة نصًا.',
                'en' => 'The message content must be a string.',
            ],
            'content.min' => [
                'ar' => 'يجب ألا يقل محتوى الرسالة عن 10 أحرف.',
                'en' => 'The message content must be at least 10 characters.',
            ],
        ];
    }
}
