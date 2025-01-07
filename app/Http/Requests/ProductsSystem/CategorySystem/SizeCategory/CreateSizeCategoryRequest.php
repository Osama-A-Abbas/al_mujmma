<?php
//use namespace App\Http\Requests\ProductsSystem\SizeCategory\CreateSizeCategoryRequest;

namespace App\Http\Requests\ProductsSystem\CategorySystem\SizeCategory;

use Illuminate\Foundation\Http\FormRequest;

class CreateSizeCategoryRequest extends FormRequest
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
            'size_category_name' => 'required|string|max:255',
        ];
    }


    /**
     * Get the custom error messages for validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'size_category_name.required' => 'The category name is required.',
            'size_category_name.string' => 'The category name must be a valid string.',
            'size_category_name.max' => 'The category name may not be greater than 255 characters.',
        ];
    }
}
