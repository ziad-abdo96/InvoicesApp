<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceAttachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class InvoiceAttachmentController extends Controller
{
    // open the attachment of invoices
    public function openFile($file_name)
    {
        $path = Storage::disk('public_path')->path("assets/files/$file_name");

        if (!file_exists($path)) {
            return abort(404, 'File not found.');
        }
        return response()->file($path);
    }

    // download the attachment of invoices
    public function downloadFile($file_name)
    {
        $path = Storage::disk('public_path')->path("assets/files/{$file_name}");

        if (!file_exists($path)) {
            return abort(404, 'File not found.');
        }
        return response()->download($path);
    }

    // upload the attachment of invoices
    public function uploadFile(Request $request)
    {
        if (!$request->hasFile('file') || !$request->file('file')->isValid()) {
            return redirect()->back()->with('error', 'يرجى اختيار ملف صالح لتحميله');
        }

        $attachment = Invoice::findOrFail($request->id);
        $file = $request->file('file');
        $fileExtension = $file->getClientOriginalExtension();
        $newFileName   = uniqid() . '.' . $fileExtension;
        $newFilePath = "assets/files/{$newFileName}";
        $file->move(public_path('assets/files'), $newFileName);

        InvoiceAttachment::create([
            'invoice_number' => $attachment->invoice_number,
            'file_name'      => $newFileName,
            'file_path'      => $newFilePath,
            'invoice_id'     => $request->id,
            'user_id' => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'تمت الاضافة بنجاح');
    }

    //delete the attachment of invoices
    public function deleteFile($id)
    {
        $attachment = InvoiceAttachment::findOrFail($id);
        $attachment->delete();
        Storage::disk('public_path')->delete("assets/files/{$attachment->file_name}");

        return redirect()->back()->with('success', 'تم الحذف بنجاج');
    }




















    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\InvoiceAttachment  $invoiceAttachment
     * @return \Illuminate\Http\Response
     */
    public function show(InvoiceAttachment $invoiceAttachment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\InvoiceAttachment  $invoiceAttachment
     * @return \Illuminate\Http\Response
     */
    public function edit(InvoiceAttachment $invoiceAttachment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\InvoiceAttachment  $invoiceAttachment
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, InvoiceAttachment $invoiceAttachment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\InvoiceAttachment  $invoiceAttachment
     * @return \Illuminate\Http\Response
     */
    public function destroy(InvoiceAttachment $invoiceAttachment)
    {
        //
    }
}
