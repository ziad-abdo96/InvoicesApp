<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSectionRequest extends FormRequest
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
                'section_name' => 'required|string|max:100|unique:sections,section_name',
                'description' => 'required|string',
        ];
    }

    public function messages() {
        return [
            'section_name.required' => 'يرجي ادخال اسم القسم',
            'section_name.string' => 'اسم القسم مسجل مسبقا',
            'section_name.max' => 'اسم القسم يجب ان لا يتجاوز 100 حرف',
            'description.required' => 'يرجي ادخال الوصف',
            'description.string' => 'لابد ان يكون الوصف نص',
        ];
    }
}
