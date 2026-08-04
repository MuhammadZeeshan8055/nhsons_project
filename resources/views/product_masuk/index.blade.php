@extends('layouts.master')

@section('top')
<!-- DataTables -->
<link rel="stylesheet" href="{{ asset('assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css') }}">

<!-- daterange picker -->
<link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap-daterangepicker/daterangepicker.css') }}">
<!-- bootstrap datepicker -->
<link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css') }}">
<style>
    span#view-group-grand-total {
        margin-right: 15%;
    }
</style>
@endsection

@section('content')
<div class="box box-success">

    <div class="box-header">
        <h3 class="box-title">Purchase Products List</h3>
    </div>

    @if (auth()->user()->role === 'admin')
    <div class="box-header">
        <button onclick="addForm()" class="btn btn-success"><i class="fa fa-plus"></i> Add New Purchase</button>
        <a href="{{ route('exportPDF.productMasukAll') }}" class="btn btn-danger"><i class="fa fa-file-pdf-o"></i> Export PDF</a>
        <a href="{{ route('exportExcel.productMasukAll') }}" class="btn btn-primary"><i class="fa fa-file-excel-o"></i> Export Excel</a>
    </div>
    @endif

    <!-- Table wrapper for responsiveness -->
    <div class="box-body table-responsive">
        <table id="products-in-table" class="table table-bordered table-hover table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Supplier</th>
                    @if (auth()->user()->role === 'admin')
                    <th>Total</th>
                    @else
                    <th>Items</th>
                    @endif
                    <th>In Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

@include('product_masuk.form')

@endsection

@section('bot')
<!-- DataTables -->
<script src="{{ asset('assets/bower_components/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js') }}"></script>

<!-- InputMask -->
<script src="{{ asset('assets/plugins/input-mask/jquery.inputmask.js') }}"></script>
<script src="{{ asset('assets/plugins/input-mask/jquery.inputmask.date.extensions.js') }}"></script>
<script src="{{ asset('assets/plugins/input-mask/jquery.inputmask.extensions.js') }}"></script>
<!-- date-range-picker -->
<script src="{{ asset('assets/bower_components/moment/min/moment.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/bootstrap-daterangepicker/daterangepicker.js') }}"></script>
<!-- bootstrap datepicker -->
<script src="{{ asset('assets/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js') }}"></script>
<!-- bootstrap color picker -->
<script src="{{ asset('assets/bower_components/bootstrap-colorpicker/dist/js/bootstrap-colorpicker.min.js') }}"></script>
<!-- bootstrap time picker -->
<script src="{{ asset('assets/plugins/timepicker/bootstrap-timepicker.min.js') }}"></script>
<script src="{{ asset('assets/validator/validator.min.js') }}"></script>

<script type="text/javascript">
    var table = $('#products-in-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('api.productsIn') }}",
        order: [[3, 'desc']],
        columns: [
            {
                data: null,
                name: 'id',
                orderable: false,
                searchable: false,
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            {
                data: 'supplier_name',
                name: 'supplier_name'
            },
            @if (auth()->user()->role === 'admin')
            {
                data: 'total',
                name: 'total',
                render: function(data) {
                    return parseFloat(data || 0).toFixed(2);
                }
            },
            @else
            {
                data: 'item_count',
                name: 'item_count'
            },
            @endif
            {
                data: 'tanggal',
                name: 'tanggal'
            },
            {
                data: null,
                name: 'action',
                orderable: false,
                searchable: false,
                render: function(data, type, row) {
                    var supplierId = row.supplier_id;
                    var tanggal = row.tanggal;
                    var html = '<a href="javascript:void(0)" onclick="viewGroup(' + supplierId + ', \'' + tanggal + '\')" class="btn btn-primary btn-xs"><i class="fa fa-eye"></i> View</a>';
                    @if (auth()->user()->role === 'admin')
                    html += ' <a href="javascript:void(0)" onclick="deleteGroup(' + supplierId + ', \'' + tanggal + '\')" class="btn btn-danger btn-xs"><i class="glyphicon glyphicon-trash"></i> Delete</a>';
                    @endif
                    return html;
                }
            }
        ]
    });

    // Responsive modal adjustments
    $(document).on('shown.bs.modal', function () {
        $('body').addClass('modal-open');
    });

    function addForm() {
        save_method = "add";
        $('input[name=_method]').val('POST');
        $('#modal-form').modal('show');
        $('#modal-form form')[0].reset();
        $('.modal-title').text('Add New Purchase');
    }

    function viewGroup(supplierId, tanggal) {
        $('#view-group-form').modal('show');
        $('#view-group-form .modal-title').text('View Purchase');
        $('#view-group-body').html('<p class="text-center">Loading...</p>');
        $('#view-group-footer').html('');

        $.ajax({
            url: "{{ url('/productsIn-group') }}/" + supplierId + "/" + encodeURIComponent(tanggal),
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                var isAdmin = {{ auth()->user()->role === 'admin' ? 'true' : 'false' }};
                var html = `
                    <div class="row">
                        <div class="col-md-4">
                            <label class="control-label">Date</label>
                            <input type="text" class="form-control" value="${data.tanggal}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="control-label">Supplier</label>
                            <input type="text" class="form-control" value="${data.supplier_name || ''}" readonly>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-2"><label class="control-label">Category</label></div>
                        <div class="col-md-3"><label class="control-label">Product</label></div>
                        <div class="col-md-2"><label class="control-label">Qty</label></div>
                        ${isAdmin ? '<div class="col-md-2"><label class="control-label">Price</label></div><div class="col-md-2"><label class="control-label">Total</label></div>' : ''}
                    </div>
                    <hr>
                    <div id="view-group-products">`;

                if (data.items && data.items.length > 0) {
                    for (var i = 0; i < data.items.length; i++) {
                        var item = data.items[i];
                        html += `
                            <div class="row" style="margin-bottom: 8px;">
                                <div class="col-md-2">
                                    <input type="text" class="form-control" value="${item.category_name || ''}" readonly>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control" value="${item.product_name || ''}" readonly>
                                </div>
                                <div class="col-md-2">
                                    <input type="text" class="form-control" value="${item.qty}" readonly>
                                </div>`;
                        if (isAdmin) {
                            html += `
                                <div class="col-md-2">
                                    <input type="text" class="form-control" value="${parseFloat(item.price || 0).toFixed(2)}" readonly>
                                </div>
                                <div class="col-md-2">
                                    <input type="text" class="form-control" value="${parseFloat(item.total_price || 0).toFixed(2)}" readonly>
                                </div>`;
                        }
                        html += `</div>`;
                    }
                } else {
                    html += `<div class="row"><div class="col-md-12">No products found.</div></div>`;
                }

                html += `</div>`;
                $('#view-group-body').html(html);

                if (isAdmin) {
                    var grandTotal = parseFloat(data.grand_total || 0).toFixed(2);
                    $('#view-group-footer').html(`
                        <div class="text-right" style="width:100%;">
                            <strong>Grand Total: PKR <span id="view-group-grand-total">${grandTotal}</span></strong>
                        </div>
                    `);
                }
            },
            error: function() {
                $('#view-group-body').html('<p class="text-danger text-center">Could not load purchase data.</p>');
            }
        });
    }

    function deleteGroup(supplierId, tanggal) {
        var csrf_token = $('meta[name="csrf-token"]').attr('content');
        swal({
            title: 'Are you sure?',
            text: "This will delete all products in this purchase group!",
            type: 'warning',
            showCancelButton: true,
            cancelButtonColor: '#d33',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then(function() {
            $.ajax({
                url: "{{ route('productsIn.destroyGroup') }}",
                type: "POST",
                data: {
                    '_token': csrf_token,
                    'supplier_id': supplierId,
                    'tanggal': tanggal
                },
                success: function(data) {
                    table.ajax.reload();
                    swal({
                        title: 'Success!',
                        text: data.message,
                        type: 'success',
                        timer: '1500'
                    });
                },
                error: function() {
                    swal({
                        title: 'Oops...',
                        text: 'Something went wrong!',
                        type: 'error',
                        timer: '1500'
                    });
                }
            });
        });
    }
</script>
@endsection
