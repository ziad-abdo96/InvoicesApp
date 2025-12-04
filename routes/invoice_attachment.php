<?php

use App\Http\Controllers\InvoiceAttachmentController;
use Illuminate\Support\Facades\Route;

Route::post('/upload-file/{id}', [InvoiceAttachmentController::class, 'uploadFile'])->name('upload-file');

Route::get('/open-file/{file_name}', [InvoiceAttachmentController::class, 'openFile'])->name('open-file');

Route::get('/download-file/{file_name}', [InvoiceAttachmentController::class, 'downloadFile'])->name('download-file');

Route::delete('/delete-file/{id}', [InvoiceAttachmentController::class, 'deleteFile'])->name('delete-file');
