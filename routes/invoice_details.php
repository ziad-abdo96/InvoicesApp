<?php

use App\Http\Controllers\InvoiceDetailController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
Route::get('/paid', [InvoiceDetailController::class, 'paidInvoices'])->name('invoices.paid');
Route::get('/unpaid', [InvoiceDetailController::class, 'unpaidInvoices'])->name('invoices.unpaid');
Route::get('/partial', [InvoiceDetailController::class, 'partialInvoices'])->name('invoices.partial');





});
