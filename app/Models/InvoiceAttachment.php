<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceAttachment extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'file_name',
        'file_path',
        'invoice_id',
        'user_id'
    ];

    public function user ()
    {
        return $this->belongsTo(User::class);
    }
}
