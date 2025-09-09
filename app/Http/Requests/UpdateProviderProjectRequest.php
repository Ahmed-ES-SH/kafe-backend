<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProviderProjectRequest extends FormRequest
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
            'project_id' => 'required|exists:provider_projects,id',
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'image' => 'sometimes|image|max:2048',
            'likes_number' => 'nullable|integer|min:0',
            'views_number' => 'nullable|integer|min:0',
            'category_id' => 'sometimes|exists:categories,id',
            'provider_id' => 'sometimes|exists:users,id',
            'deleted_images' => 'nullable|array',
            'technologies_used' => 'nullable|array',
            'keywords' => 'nullable|array',
            'images' => 'nullable|array',
            'review_link' => 'nullable|url',
            'launch_date' => 'nullable',
        ];
    }

    protected function prepareForValidation()
    {
        if ($this->has('technologies_used') && is_string($this->technologies_used)) {
            $this->merge([
                'technologies_used' => json_decode($this->technologies_used, true),
            ]);
        }

        if ($this->has('keywords') && is_string($this->keywords)) {
            $this->merge([
                'keywords' => json_decode($this->keywords, true),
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
}
