<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $fillable = [
        'invoice_number',
        'invoice_date',
        'due_date',
        'collected_amount',
        'commission_amount',
        'discount',
        'rate_vat',
        'value_vat',
        'total_amount',
        'status',
        'description',
        'section_id',
        'product_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function section ()
    {
        return $this->belongsTo(Section::class);
    }

    public function product ()
    {
        return $this->belongsTo(Product::class);
    }

    public function invoiceDetails ()
    {
        return $this->hasMany(InvoiceDetail::class);
    }

    public function invoiceAttachments ()
    {
        return $this->hasMany(InvoiceAttachment::class);
    }


}
