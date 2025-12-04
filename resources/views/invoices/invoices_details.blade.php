@extends('layouts.master')
@section('css')
@endsection
@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">قائمة الفواتير</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/
                    تفاصيل الفتورة</span>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection

@section('content')
    <div class="row">
        @if (session()->has('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>{{ session()->get('success') }}</strong>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        <div class="col-xl-12">
            <div class="card mg-b-20">
                <div class="card-header pb-0">
                    <div class="tab-menu-heading">
                        <div class="tabs-menu1">
                            <ul class="nav panel-tabs main-nav-line">
                                <li><a href="#tab1" class="nav-link active" data-toggle="tab">معلومات الفاتورة</a></li>
                                <li><a href="#tab2" class="nav-link" data-toggle="tab">حالات الدفع</a></li>
                                <li><a href="#tab3" class="nav-link" data-toggle="tab">المرفقات</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="panel-body tabs-menu-body main-content-body-right border">
                    <div class="tab-content">
                        <!-- معلومات الفاتورة -->
                        <div class="tab-pane active" id="tab1">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <tbody>
                                            <tr>
                                                <td>رقم الفاتورة</td>
                                                <td>{{ $invoice->invoice_number }}</td>
                                                <td>تاريخ الإصدار</td>
                                                <td>{{ $invoice->invoice_date }}</td>
                                            </tr>
                                            <tr>
                                                <td>القسم</td>
                                                <td>{{ $invoice->section->section_name }}</td>
                                                <td>المنتج</td>
                                                <td>{{ $invoice->product->product_name }}</td>
                                            </tr>
                                            <tr>
                                                <td>الخصم</td>
                                                <td>{{ $invoice->discount }}</td>
                                                <td>الإجمالي مع الضريبة</td>
                                                <td>{{ $invoice->total_amount }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- حالات الدفع -->
                        <div class="tab-pane" id="tab2">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>رقم الفاتورة</th>
                                                <th>حالة الدفع</th>
                                                <th>تاريخ الدفع</th>
                                                <th>الملاحظات</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($invoice_details as $detail)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $detail->invoice_number }}</td>
                                                    <td>{{ $detail->status }}</td>
                                                    <td>{{ $detail->updated_at }}</td>
                                                    <td>{{ $detail->description }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- المرفقات -->
                        <div class="tab-pane" id="tab3">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <div class="card-body">
                                        <p class="text-danger">* صيغة المرفق pdf, jpeg ,.jpg , png </p>
                                        <h5 class="card-title">اضافة مرفقات</h5>
                                        <form method="post" action="{{ route('upload-file', $invoice->id) }}"
                                            enctype="multipart/form-data">
                                            @csrf
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="customFile"
                                                    name="file" required>
                                                <label class="custom-file-label" for="customFile">حدد
                                                    المرفق</label>
                                            </div><br><br>
                                            <button type="submit" class="btn btn-primary btn-sm "
                                                name="uploadedFile">تاكيد</button>
                                        </form>
                                    </div>
                                    @if ($invoice_attachments->isNotEmpty())
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>اسم الملف</th>
                                                    <th>أضيف بواسطة</th>
                                                    <th>تاريخ الإضافة</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($invoice_attachments as $attachment)
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ $attachment->file_name }}</td>
                                                        <td>{{ $attachment->user->name }}</td>
                                                        <td>{{ $attachment->created_at }}</td>
                                                        <td>
                                                            <a class="btn btn-outline-success btn-sm"
                                                                href="{{ route('open-file', $attachment->file_name) }}"
                                                                role="button"><i class="fas fa-eye"></i>&nbsp;
                                                                عرض</a>

                                                            <a class="btn btn-outline-info btn-sm"
                                                                href="{{ route('download-file', $attachment->file_name) }}"
                                                                role="button"><i class="fas fa-download"></i>&nbsp;
                                                                تحميل</a>

                                                            <button class="btn btn-outline-danger btn-sm"
                                                                data-toggle="modal" data-id="{{ $attachment->id }}"
                                                                data-invoice_number="{{ $attachment->invoice_number }}"
                                                                data-target="#delete_file">حذف</button>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- المودال لحذف المرفق -->
        <div class="modal fade" id="delete_file" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">حذف المرفق</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="" method="post" id="delete-form">
                        @method('delete')
                        @csrf
                        <div class="modal-body">
                            <p class="text-center">
                            <h6 style="color:red">هل أنت متأكد من عملية حذف المرفق؟</h6>
                            </p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">إلغاء</button>
                            <button type="submit" class="btn btn-danger">تأكيد</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>

    </div>
@endsection
@section('js')
    <script>
        $('#delete_file').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget); // الزر الذي فتح المودال
            var fileId = button.data('id'); // استرجاع الـ id من البيانات

            var modal = $(this);

            // الحصول على رابط الحذف باستخدام الدالة route في Blade
            var actionUrl = '{{ route('delete-file', ':id') }}';
            actionUrl = actionUrl.replace(':id', fileId); // استبدال الـ :id بالـ fileId الفعلي

            // تعيين رابط الحذف في النموذج
            modal.find('#delete-form').attr('action', actionUrl);
        });
    </script>
@endsection
