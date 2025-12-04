<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'product_name' => 'required|string|max:100', 
            'description'  => 'required|string',
            'section_id'   => 'required|string',
        ];
    }

    public function messages()
    {
        return [
            'product_name.required' => 'اسم المنتج مطلوب',
            'product_name.string' => 'المنتج يجب أن يكون نصًا',
            'product_name.max' => 'اسم المنتج يجب ألا يتجاوز 100 حرفًا',
            'description.required' => 'الوصف مطلوب',
            'description.string' => 'الوصف يجب أن يكون نصًا',
            'section_id.required' => 'اسم القسم مطلوب',
        ];
    }
}
