@extends('layouts.master')


@section('top')
    <!-- DataTables --><!-- Log on to codeastro.com for more projects! -->
    <link rel="stylesheet" href="{{ asset('assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css') }}">
    {{-- <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css"> --}}
    @include('sweet::alert')
@endsection

@section('content')
    <div class="box box-success">

        <div class="box-header">
            <h3 class="box-title">List of Customers</h3>
        </div>
        @if(in_array(auth()->user()->role, ['admin', 'staff', 'hafiz']))
        <div class="box-header">
            <a onclick="addForm()" class="btn btn-success"><i class="fa fa-plus"></i> Add Customers</a>
            @if(auth()->user()->role === 'admin')
            <a href="{{ route('exportPDF.customersAll') }}" class="btn btn-danger"><i class="fa fa-file-pdf-o"></i> Export
                PDF</a>
            <a href="{{ route('exportExcel.customersAll') }}" class="btn btn-primary"><i class="fa fa-file-excel-o"></i>
                Export Excel</a>
            @endif
        </div>
        @endif


        <!-- /.box-header -->
        <div class="box-body">
            <table id="customer-table" class="table table-bordered table-hover table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        {{-- <th>Address</th> --}}
                        {{-- <th>Email</th> --}}
                        <th>Contact</th>
                        <th>Salesperson</th>
                        @if(auth()->user()->role === 'admin')
                        <th>Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
        <!-- /.box-body -->
    </div>

    {{-- @include('customers.form_import') --}}

    @include('customers.form')
@endsection

@section('bot')
    <!-- DataTables -->
    <script src=" {{ asset('assets/bower_components/datatables.net/js/jquery.dataTables.min.js') }} "></script>
    <script src="{{ asset('assets/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js') }} "></script>

    {{-- Validator --}}
    <script src="{{ asset('assets/validator/validator.min.js') }}"></script>

    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script> --}}

    {{-- <script> --}}
    {{-- $(function () { --}}
    {{-- $('#items-table').DataTable() --}}
    {{-- $('#example2').DataTable({ --}}
    {{-- 'paging'      : true, --}}
    {{-- 'lengthChange': false, --}}
    {{-- 'searching'   : false, --}}
    {{-- 'ordering'    : true, --}}
    {{-- 'info'        : true, --}}
    {{-- 'autoWidth'   : false --}}
    {{-- }) --}}
    {{-- }) --}}
    {{-- </script> --}}

    <script type="text/javascript">
        var isAdmin = @json(auth()->user()->role === 'admin');
        var columns = [{
                data: null,
                name: 'id',
                render: function(data, type, row, meta) {
                    return meta.row + 1; // Sequential numbering starting from 1
                }
            },
            {
                data: 'nama',
                name: 'nama'
            },
            // {data: 'alamat', name: 'alamat'},
            // {data: 'email', name: 'email'},
            {
                data: 'telepon',
                name: 'telepon'
            },
            {
                data: 'salesperson_name',
                name: 'salesperson_name',
                defaultContent: ''
            }
        ];

        if (isAdmin) {
            columns.push({
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            });
        }

        var table = $('#customer-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('api.customers') }}",
            order: [[0, 'desc']],
            columns: columns
        });

        function addForm() {
            save_method = "add";
            $('input[name=_method]').val('POST');
            $('#modal-form').modal('show');
            $('#modal-form form')[0].reset();
            $('#salesperson_id').val('');
            $('.modal-title').text('Add Customers');
        }

        function editForm(id) {
            save_method = 'edit';
            $('input[name=_method]').val('PATCH');
            $('#modal-form form')[0].reset();
            $.ajax({
                url: "{{ url('customers') }}" + '/' + id + "/edit",
                type: "GET",
                dataType: "JSON",
                success: function(data) {
                    $('#modal-form').modal('show');
                    $('.modal-title').text('Edit Customers');

                    $('#id').val(data.id);
                    $('#nama').val(data.nama);
                    // $('#alamat').val(data.alamat);
                    // $('#email').val(data.email);
                    $('#telepon').val(data.telepon);
                    $('#salesperson_id').val(data.salesperson_id || '');
                },
                error: function() {
                    alert("Nothing Data");
                }
            });
        }

        function deleteData(id) {
            var csrf_token = $('meta[name="csrf-token"]').attr('content');
            swal({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                type: 'warning',
                showCancelButton: true,
                cancelButtonColor: '#d33',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then(function() {
                $.ajax({
                    url: "{{ url('customers') }}" + '/' + id,
                    type: "POST",
                    data: {
                        '_method': 'DELETE',
                        '_token': csrf_token
                    },
                    success: function(data) {
                        table.ajax.reload();
                        swal({
                            title: 'Success!',
                            text: data.message,
                            type: 'success',
                            timer: '1500'
                        })
                    },
                    error: function(xhr) {
                        var message = (xhr.responseJSON && xhr.responseJSON.message)
                            ? xhr.responseJSON.message
                            : 'Unable to delete customer';
                        swal({
                            title: 'Oops...',
                            text: message,
                            type: 'error',
                            timer: '2500'
                        })
                    }
                });
            });
        }

        $(function() {
            $('#telepon').on('input', function() {
                this.value = this.value.replace(/\D/g, '').slice(0, 11);
            });

            $('#modal-form form').validator().on('submit', function(e) {
                if (!e.isDefaultPrevented()) {
                    
                    // Disable submit button to prevent duplicate submissions
                    const $submitBtn = $('#modal-form button[type="submit"]');
                    $submitBtn.prop('disabled', true).text('Submitting...');
                    
                    var id = $('#id').val();
                    if (save_method == 'add') url = "{{ url('customers') }}";
                    else url = "{{ url('customers') . '/' }}" + id;

                    $.ajax({
                        url: url,
                        type: "POST",
                        //hanya untuk input data tanpa dokumen
                        //                      data : $('#modal-form form').serialize(),
                        data: new FormData($("#modal-form form")[0]),
                        contentType: false,
                        processData: false,
                        success: function(data) {
                            $('#modal-form').modal('hide');
                            table.ajax.reload();
                            swal({
                                title: 'Success!',
                                text: data.message,
                                type: 'success',
                                timer: '1500'
                            })
                            
                            // Re-enable submit button
                            $submitBtn.prop('disabled', false).text('Submit');
                        },
                        error: function(xhr) {
                            var message = 'Unable to save customer';
                            if (xhr.responseJSON) {
                                if (xhr.responseJSON.errors && xhr.responseJSON.errors.telepon) {
                                    message = xhr.responseJSON.errors.telepon[0];
                                } else if (xhr.responseJSON.message) {
                                    message = xhr.responseJSON.message;
                                }
                            }
                            swal({
                                title: 'Oops...',
                                text: message,
                                type: 'error',
                                timer: '2500'
                            })
                            
                            // Re-enable submit button on error
                            $submitBtn.prop('disabled', false).text('Submit');
                        }
                    });
                    return false;
                }
            });
        });
    </script>
@endsection
