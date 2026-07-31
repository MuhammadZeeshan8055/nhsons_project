@extends('layouts.master')

@section('top')
    <link rel="stylesheet" href="{{ asset('assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css') }}">
@endsection

@section('content')
    <div class="box box-success">
        <div class="box-header">
            <h3 class="box-title">Payment Options</h3>
            <p class="help-block" style="margin:6px 0 0;">
                Manage EasyPaisa, JazzCash and Bank accounts shown when staff creates a sale order.
                Cash does not need an entry here.
            </p>
        </div>

        <div class="box-header">
            <a onclick="addForm()" class="btn btn-success"><i class="fa fa-plus"></i> Add Payment Option</a>
        </div>

        <div class="box-body">
            <div class="table-responsive">
                <table id="payments-table" class="table table-bordered table-hover table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Method</th>
                            <th>Name</th>
                            <th>Account / Phone</th>
                            <th>Sort</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

    @include('payments.form')
@endsection

@section('bot')
    <script src="{{ asset('assets/bower_components/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/validator/validator.min.js') }}"></script>

    <script type="text/javascript">
        var save_method;
        var table = $('#payments-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('api.payments') }}",
            order: [[1, 'asc'], [4, 'asc']],
            columns: [
                {
                    data: null,
                    name: 'id',
                    searchable: false,
                    orderable: false,
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                { data: 'method_label', name: 'method' },
                { data: 'name', name: 'name' },
                { data: 'account_no', name: 'account_no', defaultContent: '' },
                { data: 'sort_order', name: 'sort_order' },
                { data: 'status_label', name: 'is_active', orderable: false, searchable: false },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ]
        });

        function addForm() {
            save_method = 'add';
            $('input[name=_method]').val('POST');
            $('#modal-form form')[0].reset();
            $('#is_active').prop('checked', true);
            $('#sort_order').val(0);
            $('#id').val('');
            $('#modal-form').modal('show');
            $('.modal-title').text('Add Payment Option');
        }

        function editForm(id) {
            save_method = 'edit';
            $('input[name=_method]').val('PATCH');
            $('#modal-form form')[0].reset();
            $.ajax({
                url: "{{ url('payments') }}/" + id + "/edit",
                type: 'GET',
                dataType: 'JSON',
                success: function (data) {
                    $('#modal-form').modal('show');
                    $('.modal-title').text('Edit Payment Option');
                    $('#id').val(data.id);
                    $('#method').val(data.method);
                    $('#name').val(data.name);
                    $('#account_no').val(data.account_no);
                    $('#sort_order').val(data.sort_order);
                    $('#is_active').prop('checked', data.is_active == 1 || data.is_active === true);
                },
                error: function () {
                    alert('Nothing Data');
                }
            });
        }

        function deleteData(id) {
            var csrf_token = $('meta[name="csrf-token"]').attr('content');
            swal({
                title: 'Delete this payment option?',
                text: 'It will no longer appear in the sale order form.',
                type: 'warning',
                showCancelButton: true,
                cancelButtonColor: '#d33',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                useRejections: false
            }).then(function (result) {
                if (!(result && (result.value === true || result === true))) {
                    return;
                }
                $.ajax({
                    url: "{{ url('payments') }}/" + id,
                    type: 'POST',
                    data: {
                        _method: 'DELETE',
                        _token: csrf_token
                    },
                    success: function (data) {
                        table.ajax.reload(null, false);
                        swal({
                            title: 'Success!',
                            text: data.message,
                            type: 'success',
                            timer: 1500
                        });
                    },
                    error: function () {
                        swal({
                            title: 'Oops...',
                            text: 'Something went wrong!',
                            type: 'error',
                            timer: 1500
                        });
                    }
                });
            });
        }

        $('#modal-form form').on('submit', function (e) {
            e.preventDefault();
            if (!this.checkValidity()) {
                this.reportValidity();
                return false;
            }

            var id = $('#id').val();
            var url = save_method === 'add'
                ? "{{ url('payments') }}"
                : "{{ url('payments') }}/" + id;

            var formData = $(this).serializeArray();
            // Ensure unchecked checkbox sends 0
            if (!$('#is_active').is(':checked')) {
                formData = formData.filter(function (item) {
                    return item.name !== 'is_active';
                });
                formData.push({ name: 'is_active', value: '0' });
            }

            $.ajax({
                url: url,
                type: 'POST',
                data: $.param(formData),
                success: function (data) {
                    $('#modal-form').modal('hide');
                    table.ajax.reload(null, false);
                    swal({
                        title: 'Success!',
                        text: data.message,
                        type: 'success',
                        timer: 1500
                    });
                },
                error: function (xhr) {
                    var msg = 'Something went wrong!';
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        msg = Object.values(xhr.responseJSON.errors).map(function (e) {
                            return e[0];
                        }).join('\n');
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    swal({
                        title: 'Oops...',
                        text: msg,
                        type: 'error'
                    });
                }
            });
            return false;
        });
    </script>
@endsection
