<?php

namespace App\Http\Controllers;

use App\Http\Requests\InvoiceRequest;
use App\Models\Invoice;
use App\Models\InvoiceAttachment;
use App\Models\InvoiceDetail;
use App\Models\Section;
use App\Models\User;
use App\Notifications\AddInvoiceNotification;
use App\Notifications\InvoicePaid;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with(['section', 'product'])->get();
        return view('invoices.invoices', compact('invoices'));
    }

    // to show the invoice page to create
    public function create()
    {
        $sections = Section::get();
        return view('invoices.add_invoices', compact('sections'));
    }


    //store invoices
    public function store(InvoiceRequest $request)
    {
        $invoice = Invoice::create([
            'invoice_number'    => $request->invoice_number,
            'invoice_date'      => $request->invoice_date,
            'due_date'          => $request->due_date,
            'section_id'        => $request->section_id,
            'product_id'        => $request->product_id,
            'collected_amount'  => $request->collected_amount,
            'commission_amount' => $request->commission_amount,
            'discount'          => $request->discount,
            'rate_vat'          => $request->rate_vat,
            'value_vat'         => $request->value_vat,
            'total_amount'      => $request->total_amount,
            'description'       => $request->description,
        ]);

        InvoiceDetail::create([
            'invoice_id'     => $invoice->id,
            'description'    => $request->description,
            'section_id'     => $request->section_id,
            'product_id'     => $request->product_id,
            'user_id'        => Auth::id(),
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileExtension = $file->getClientOriginalExtension();
            $newFileName = uniqid() . '.' . $fileExtension;
            $newFilePath = "assets/files/$newFileName";
            $file->move(public_path('assets/files'), "$newFileName");

            InvoiceAttachment::create([
                'invoice_number' => $request->invoice_number,
                'file_name' => $newFileName,
                'file_path' => $newFilePath,
                'invoice_id' => $invoice->id,
                'user_id' => Auth::id(),
            ]);
        }

        $user = User::all();
        Notification::send($user, new AddInvoiceNotification($invoice->id));
        
        

        return redirect()->route('invoices.index')->with('success', 'تم اضافة الفاتورة');
    }



    // to show details
    public function show(Request $request, $id)
    {
        $invoice = Invoice::where('id', $id)
            ->with(['section', 'product'])
            ->first();
        $invoice_details = InvoiceDetail::where('invoice_id', $id)
            ->with(['user', 'section', 'product'])
            ->get();
        $invoice_attachments = InvoiceAttachment::where('invoice_id', $id)
            ->with('user')
            ->get();
        if ($request->notification_id) {
            $id = $request->notification_id;
            $notification = Auth::user()->unreadNotifications()->where('id', $id)->first();
            dd($notification);
            $notification->markAsRead();
        }
        return view('invoices.invoices_details', compact('invoice', 'invoice_details', 'invoice_attachments'));
    }

    // show the edit page of invoices
    public function edit(invoice $invoice)
    {
        $invoice = Invoice::with('product')->where('id', $invoice->id)->first();
        $sections = Section::get();
        return view('invoices.edit_invoices', compact('invoice', 'sections'));
    }

    // update invoices
    public function update(InvoiceRequest $request, $id)
    {
        $invoice = Invoice::findOrFail($id);
        $invoice->update([
            'invoice_number'    => $request->invoice_number,
            'invoice_date'      => $request->invoice_date,
            'due_date'          => $request->due_date,
            'section_id'        => $request->section_id,
            'product_id'        => $request->product_id,
            'collected_amount'  => $request->collected_amount,
            'commission_amount' => $request->commission_amount,
            'discount'          => $request->discount,
            'rate_vat'          => $request->rate_vat,
            'value_vat'         => $request->value_vat,
            'total_amount'      => $request->total_amount,
            'description'       => $request->description,
        ]);
        return redirect()->route('invoices.index')->with('success', 'تم التعديل بنجاح');
    }

    // destroy invoices
    public function destroy(Invoice $invoice)
    {
        $attachments = $invoice->invoiceAttachments;

        foreach ($attachments as $attachment) {
            $path = "assets/files/{$attachment->file_name}";
            if (Storage::disk('public_path')->exists($path)) {
                Storage::disk('public_path')->delete($path);
            }
        }
        $invoice->forceDelete();

        return redirect()->back()->with('success', 'تم الحذف بنجاح.');
    }

    // archive invoice
    public function archivingInvoice(Invoice $invoice)
    {
        if ($invoice->trashed()) {
            return redirect()->back()->with('success', 'بفعل مأرشف');
        }
        $invoice->delete();
        return redirect()->back()->with('success', 'تمت الارشفة بنجاح.');
    }

    // show archived invoices
    public function showArchive()
    {
        $invoices = Invoice::onlyTrashed()->get();
        return view('invoices.invoices', compact('invoices'));
    }

    // to unarchive the invoice
    public function unarchiveInvoice($id)
    {
        $invoice = Invoice::withTrashed()->findOrFail($id)->restore();


        return redirect()->route('invoices.index')->with('success', 'تم الاسترجاع');
    }

    public function showStatus($id)
    {
        $invoice = Invoice::with(['section', 'product'])->findOrFail($id);
        return view('invoices.edit_invoice_status', compact("invoice"));
    }

    public function updateStatus(InvoiceRequest $request, $id)
    {

        $invoice = Invoice::findOrFail($id);

        InvoiceDetail::create([
            'invoice_id'     => $id,
            'invoice_number' => $request->invoice_number,
            'status'         => $request->status,
            'payment_date'   => $request->payment_date,
            'description'    => $request->description,
            'user_id'        => Auth::id(),
            'section_id'     => $request->section_id,
            'product_id'     => $request->product_id,
        ]);

        $invoice->update([
            'status' => $request->status,
        ]);
        return redirect()->route('invoices.index');
    }


    public function printInvoice($id)
    {
        $invoice = Invoice::with(['section', 'product'])->findOrFail($id);
        return view('invoices.print_invoice', compact('invoice'));
    }
}
