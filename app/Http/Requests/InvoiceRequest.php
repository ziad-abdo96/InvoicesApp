<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InvoiceRequest extends FormRequest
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
        
        
        $id = $this->route('invoice');
        return [
            'invoice_number' => 'required|unique:invoices,invoice_number,' . $id,
            'invoice_date'      => 'required|date_format:Y-m-d',
            'due_date'          => 'required|date_format:Y-m-d|after_or_equal:invoice_date',
            'section_id'        => 'required|exists:sections,id',
            'product_id'        => 'required|exists:products,id',
            'collected_amount'  => 'nullable|numeric|min:0',
            'commission_amount' => 'required|numeric|min:0',
            'discount'          => 'nullable|numeric|min:0|max:100',
            'rate_vat'          => 'required|numeric|min:0|max:100',
            'value_vat'         => 'required|numeric|min:0|max:100',
            'total_amount'      => 'required|numeric|min:0|max:100',
            'description'       => 'nullable|string',
            'file'              => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ];
    }

    public function messages ()
    {
        return [
            'invoice_number.required'    => 'رقم الفاتورة مطلوب.',
            'invoice_number.unique'      => 'رقم الفاتورة مستخدم بالفعل.',
            'invoice_date.required'      => 'تاريخ الفاتورة مطلوب.',
            'invoice_date.date_format'   => 'تاريخ الفاتورة يجب أن يكون بالتنسيق: يوم-شهر-سنة.',
            'due_date.required'          => 'تاريخ الاستحقاق مطلوب.',
            'due_date.date_format'       => 'تاريخ الاستحقاق يجب أن يكون بالتنسيق: يوم-شهر-سنة.',
            'due_date.after_or_equal'    => 'تاريخ الاستحقاق يجب أن يكون مساوياً أو بعد تاريخ الفاتورة.',
            'section_id.required'        => 'القسم مطلوب.',
            'section_id.exists'          => 'القسم المحدد غير موجود.',
            'product_id.required'        => 'المنتج مطلوب.',
            'product_id.exists'          => 'المنتج المحدد غير موجود.',
            'collected_amount.numeric'   => 'المبلغ المحصل يجب أن يكون رقمياً.',
            'commission_amount.required' => 'مبلغ العمولة مطلوب.',
            'commission_amount.numeric'  => 'مبلغ العمولة يجب أن يكون رقمياً.',
            'discount.numeric'           => 'الخصم يجب أن يكون رقمياً.',
            'rate_vat.required'          => 'نسبة الضريبة مطلوبة.',
            'rate_vat.numeric'           => 'نسبة الضريبة يجب أن تكون رقمية.',
            'rate_vat.max'               => 'نسبة الضريبة يجب ألا تتجاوز 100%.',
            'value_vat.required'         => 'قيمة الضريبة مطلوبة.',
            'value_vat.numeric'          => 'قيمة الضريبة يجب أن تكون رقمية.',
            'total_amount.required'      => 'المبلغ الإجمالي مطلوب.',
            'total_amount.numeric'       => 'المبلغ الإجمالي يجب أن يكون رقمياً.',
            'file.file'                  => 'يجب أن يكون الملف صالحًا.',
            'file.mimes'                 => 'الملف يجب أن يكون من الأنواع: jpg, jpeg, png, pdf.',
            'file.max'                   => 'الملف يجب ألا يتجاوز حجمه 2 ميجابايت.',
        ];
    }
}
