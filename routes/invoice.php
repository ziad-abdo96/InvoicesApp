<?php

use App\Http\Controllers\InvoiceController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::resource('invoices', InvoiceController::class);

    Route::delete('archiving/{invoice}', [InvoiceController::class, 'archivingInvoice'])->name('invoices-archive');
    Route::get('show-archive', [InvoiceController::class, 'showArchive'])->name('show-archive');

    Route::post('unarchive/{invoice}/', [InvoiceController::class, 'unarchiveInvoice'])->name('invoices-unarchive');
    Route::get('print/{invoice}/', [InvoiceController::class, 'printInvoice'])->name('print-invoice');

    Route::get('/get-products/{section}', [InvoiceController::class, 'getProducts']);
    Route::get('/show-status/{id}', [InvoiceController::class, 'showStatus'])->name('show-status');

    Route::put('/update-status/{invoice}', [InvoiceController::class, 'updateStatus'])->name('update-status');
});
