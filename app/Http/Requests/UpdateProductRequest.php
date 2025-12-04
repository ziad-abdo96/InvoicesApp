<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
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
                'description'  => 'nullable|string|max:255',
                'section_id'   => 'required|integer|exists:sections,id',
        ];
    }
    public function messages()
    {
        return [
            'product_name.required' => 'اسم المنتج مطلوب.',
            'product_name.string'   => 'اسم المنتج يجب أن يكون نصًا.',
            'product_name.max'      => 'اسم المنتج يجب ألا يزيد عن 100 حرف.',
            'description.string'    => 'الوصف يجب أن يكون نصًا.',
            'description.max'       => 'الوصف يجب ألا يزيد عن 255 حرفًا.',
            'section_id.required'   => 'القسم مطلوب.',
            'section_id.integer'    => 'القسم يجب أن يكون رقمًا صحيحًا.',
            'section_id.exists'     => 'القسم المحدد غير موجود.',
        ];
    }
}
