@extends('layouts.master')

@section('top')
    <link rel="stylesheet" href="{{ asset('assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css') }}">
@endsection

@section('content')
    <div class="box box-success">
        <div class="box-header">
            <h3 class="box-title">List of System Users</h3>
        </div>

        @if(auth()->user()->role === 'admin')
        <div class="box-header">
            <a href="/register" class="btn btn-success"><i class="fa fa-plus"></i> Add User</a>
        </div>
        @endif

        <div class="box-body">
            <table id="user-table" class="table table-bordered table-hover table-striped">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Bill Series</th>
                    <th></th>
                </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    @include('user.form')
@endsection

@section('bot')
    <script src="{{ asset('assets/bower_components/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js') }}"></script>

    <script>
        var table = $('#user-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('api.users') }}",
            columns: [
                {data: 'id', name: 'id'},
                {data: 'name', name: 'name'},
                {data: 'email', name: 'email'},
                {data: 'role', name: 'role'},
                {data: 'bill_series', name: 'bill_series', defaultContent: ''},
                {data: 'action', name: 'action', orderable: false, searchable: false}
            ]
        });

        function editForm(id) {
            $('input[name=_method]').val('PATCH');
            $('#modal-form form')[0].reset();
            $.getJSON("{{ url('user') }}/" + id + "/edit", function (data) {
                $('#id').val(data.id);
                $('#name').val(data.name);
                $('#email').val(data.email);
                $('#bill_series').val(data.bill_series || '');
                $('#user-label').text(data.name);
                $('#modal-form').modal('show');
            });
        }

        $('#modal-form form').on('submit', function (e) {
            e.preventDefault();
            $.post("{{ url('user') }}/" + $('#id').val(), $(this).serialize())
                .done(function (data) {
                    $('#modal-form').modal('hide');
                    table.ajax.reload();
                    swal({ title: 'Saved', text: data.message, type: 'success', timer: 1200 });
                })
                .fail(function () {
                    swal({ title: 'Error', text: 'Could not save', type: 'error', timer: 1500 });
                });
        });
    </script>
@endsection
