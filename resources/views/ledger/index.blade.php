@extends('layouts.master')

@section('top')
    <!-- DataTables -->
    <link rel="stylesheet" href="{{ asset('assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css') }}">
@endsection

@section('content')
    <div class="box box-success">
        <div class="row">
            <div class="col-lg-4 col-xs-6"></div>
            <div class="col-lg-4 col-xs-6">
                <div class="small-box bg-maroon">
                    <div class="inner">
                        <h3 id="total-balance">
                            {{ number_format($totalBalance, 2) }}
                        </h3>
                        <p>
                            @php
                                $selectedCustomer = request('customer_id')
                                    ? App\Customer::find(request('customer_id'))
                                    : null;
                            @endphp
                            @if($selectedCustomer && request('salesperson_id') && $selectedSalespersonName)
                                {{ $selectedCustomer->nama }} — {{ $selectedSalespersonName }} bills due
                            @elseif($selectedCustomer)
                                {{ $selectedCustomer->nama }} Balance
                            @elseif(request('salesperson_id') && $selectedSalespersonName)
                                {{ $selectedSalespersonName }} — Market Cash (their bills only)
                            @else
                                Total Cash Running In Market
                            @endif
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-xs-6"></div>
        </div>

        @if(request('salesperson_id'))
        <div class="row" style="margin-bottom: 10px;">
            <div class="col-md-10 col-md-offset-1">
                <div class="alert alert-info" style="margin-bottom: 0;">
                    <strong>{{ $selectedSalespersonName ?: 'Salesperson' }}:</strong>
                    bill-wise view —
                    {{ $salespersonCustomerCount }} customer(s) they sold to
                    @if($sharedCustomerCount > 0)
                        &nbsp;|&nbsp;
                        <strong>{{ $sharedCustomerCount }}</strong> shared with others
                        (only <em>this</em> salesperson’s bills are counted)
                    @else
                        &nbsp;|&nbsp; No shared customers.
                    @endif
                </div>
            </div>
        </div>
        @endif

        <div class="box-header">
            <h3 class="box-title">List of Ledger</h3>
        </div>

        <form method="GET" action="{{ url()->current() }}" id="ledger-filter-form">
            <div class="row">
                <div class="col-md-3">
                    <div class="box-header">
                        <label class="control-label">Salesperson</label>
                        <select name="salesperson_id" class="form-control select" id="salesperson_id">
                            <option value="">-- All Salespersons --</option>
                            @foreach($users as $id => $name)
                                <option value="{{ $id }}" {{ request('salesperson_id') == $id ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="box-header">
                        <label class="control-label">Customer</label>
                        <select name="customer_id" class="form-control select" id="customer_id">
                            <option value="">-- Choose Customer --</option>
                            @foreach($customers as $id => $name)
                                <option value="{{ $id }}" {{ request('customer_id') == $id ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                        @if(request('salesperson_id') && $salespersonCustomerCount === 0)
                            <span class="help-block text-muted">No customers found for this salesperson.</span>
                        @elseif(request('salesperson_id'))
                            <span class="help-block text-muted">Customers they sold to — list shows only their bills.</span>
                        @endif
                    </div>
                </div>

                @if(request('customer_id') || request('salesperson_id'))
                <div class="col-md-2">
                    <div class="box-header">
                        <label class="control-label">Date From</label>
                        <input type="date" name="date_from" class="form-control" id="date_from" value="{{ request('date_from') }}">
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="box-header">
                        <label class="control-label">Date To</label>
                        <input type="date" name="date_to" class="form-control" id="date_to" value="{{ request('date_to') }}">
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="box-header">
                        <label class="control-label">&nbsp;</label>
                        <div>
                            <button type="submit" class="btn btn-primary">Filter</button>
                            <a href="{{ url()->current() }}" class="btn btn-default">Clear</a>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </form>

        @if(auth()->user()->role === 'admin')
        <div class="box-header">
            <a onclick="addForm()" class="btn btn-success"><i class="fa fa-plus"></i> Add Ledger</a>

            @if(request('customer_id'))
                <a href="{{ route('ledger.exportPDF', ['customer_id' => request('customer_id'), 'salesperson_id' => request('salesperson_id'), 'date_from' => request('date_from'), 'date_to' => request('date_to')]) }}"
                   class="btn btn-danger" target="_blank">
                    <i class="fa fa-file-pdf-o"></i> Export Customer PDF
                </a>
            @endif
        </div>
        @endif

        <div class="box-body">
            <table id="sales-table" class="table table-bordered table-hover table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Bill Number</th>
                        <th>Bill Amount</th>
                        <th>Amount Paid</th>
                        <th>Balance</th>
                        <th>Description</th>
                        <th>Transaction Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    @include('ledger.form')
@endsection

@section('bot')
    <script src=" {{ asset('assets/bower_components/datatables.net/js/jquery.dataTables.min.js') }} "></script>
    <script src="{{ asset('assets/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js') }} "></script>
    <script src="{{ asset('assets/validator/validator.min.js') }}"></script>

    <script type="text/javascript">
        function buildFilterUrl(overrides) {
            var params = {};
            var salesperson = $('#salesperson_id').val();
            var customer = $('#customer_id').val();
            var dateFrom = $('#date_from').val();
            var dateTo = $('#date_to').val();

            if (salesperson) params.salesperson_id = salesperson;
            if (customer) params.customer_id = customer;
            if (dateFrom) params.date_from = dateFrom;
            if (dateTo) params.date_to = dateTo;

            if (overrides) {
                Object.keys(overrides).forEach(function (key) {
                    if (overrides[key] === null || overrides[key] === '') {
                        delete params[key];
                    } else {
                        params[key] = overrides[key];
                    }
                });
            }

            var qs = $.param(params);
            return "{{ url()->current() }}" + (qs ? '?' + qs : '');
        }

        var table = $('#sales-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('api.ledger') }}",
                data: function (d) {
                    d.salesperson_id = $('#salesperson_id').val();
                    d.customer_id = $('#customer_id').val();
                    d.date_from = "{{ request('date_from') }}";
                    d.date_to = "{{ request('date_to') }}";
                }
            },
            columns: [
                {
                    data: null,
                    name: 'id',
                    render: function (data, type, row, meta) {
                        return meta.row + 1;
                    }
                },
                { data: 'customer_name', name: 'customer_name' },
                { data: 'bill_number', name: 'bill_number' },
                { data: 'bill_amount', name: 'bill_amount' },
                { data: 'amount_paid', name: 'amount_paid' },
                { data: 'balance', name: 'balance' },
                { data: 'description', name: 'description' },
                { data: 'transaction_date', name: 'transaction_date' },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                }
            ]
        });

        // Changing salesperson rebuilds customer list from server
        $('#salesperson_id').on('change', function () {
            window.location.href = buildFilterUrl({
                salesperson_id: $(this).val() || null,
                customer_id: null
            });
        });

        $('#ledger-filter-form #customer_id').on('change', function () {
            window.location.href = buildFilterUrl({
                customer_id: $(this).val() || null
            });
        });

        function loadLedgerCustomerBalance(customerId) {
            if (!customerId) {
                $('#current_due').val('0.00');
                updateLedgerRemaining();
                return;
            }

            $.get("{{ url('ledgers-by-customer') }}/" + customerId, function (response) {
                var due = parseFloat(response.total_due) || 0;
                $('#current_due').val(due.toFixed(2));
                updateLedgerRemaining();
            });
        }

        function updateLedgerRemaining() {
            var due = parseFloat($('#current_due').val()) || 0;
            var paid = parseFloat($('#amount_paid').val()) || 0;
            var remaining = due - paid;
            if (remaining < 0) {
                remaining = 0;
            }
            $('#ledger_remaining').val(remaining.toFixed(2));
        }

        function addForm() {
            save_method = "add";
            $('input[name=_method]').val('POST');
            $('#modal-form').modal('show');
            $('#modal-form form')[0].reset();
            $('.modal-title').text('Add Ledger');
            resetLedgerPayment();

            var filterCustomer = "{{ request('customer_id') }}";
            var filterSalesperson = "{{ request('salesperson_id') }}";

            if (filterCustomer) {
                $('#ledger_customer_id').val(filterCustomer).trigger('change');
            } else {
                $('#current_due').val('0.00');
                updateLedgerRemaining();
            }
            if (filterSalesperson) {
                $('#salesman_id').val(filterSalesperson);
            }

            $('#transaction_date').val(new Date().toISOString().slice(0, 10));
        }

        function editForm(id) {
            save_method = 'edit';
            $('input[name=_method]').val('PATCH');
            $('#modal-form form')[0].reset();
            $.ajax({
                url: "{{ url('ledger') }}" + '/' + id + "/edit",
                type: "GET",
                dataType: "JSON",
                success: function(data) {
                    $('#modal-form').modal('show');
                    $('.modal-title').text('Edit ledger');

                    $('#id').val(data.id);
                    $('#nama').val(data.nama);
                    $('#alamat').val(data.alamat);
                    $('#email').val(data.email);
                    $('#telepon').val(data.telepon);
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
                    url: "{{ url('ledger') }}" + '/' + id,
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
                        });
                        setTimeout(function() {
                            window.location.reload();
                        }, 1500);
                    },
                    error: function() {
                        swal({
                            title: 'Oops...',
                            text: data.message,
                            type: 'error',
                            timer: '1500'
                        })
                    }
                });
            });
        }

        $(function() {
            window.LEDGER_PAYMENT_OPTIONS = @json($paymentOptions ?? ['methods' => [], 'accounts' => []]);

            function ledgerMethodNeedsAccount(methodId) {
                return methodId === 'easypaisa' || methodId === 'jazzcash' || methodId === 'bank_account';
            }

            function toggleLedgerPaymentSection() {
                updateLedgerRemaining();
                var paid = parseFloat($('#amount_paid').val()) || 0;
                if (paid > 0) {
                    $('#ledger-payment-section').show();
                } else {
                    $('#ledger-payment-section').hide();
                    resetLedgerPayment();
                }
            }

            window.resetLedgerPayment = function () {
                $('#payment_method, #payment_account').val('');
                $('.ledger-pay-method').removeClass('btn-success').addClass('btn-default');
                $('#ledger-pay-account').hide().empty().append('<option value="">-- Select account --</option>');
                $('#ledger-pay-summary').text('');
            };

            function setLedgerPaymentMethod(methodId) {
                $('#payment_method').val(methodId);
                $('#payment_account').val('');
                $('.ledger-pay-method').removeClass('btn-success').addClass('btn-default');
                $('.ledger-pay-method[data-method="' + methodId + '"]').removeClass('btn-default').addClass('btn-success');

                var $account = $('#ledger-pay-account');
                $account.empty().append('<option value="">-- Select account --</option>');

                if (ledgerMethodNeedsAccount(methodId)) {
                    var accounts = (window.LEDGER_PAYMENT_OPTIONS.accounts || {})[methodId] || [];
                    accounts.forEach(function (acc) {
                        $account.append('<option value="' + acc.id + '">' + acc.label + (acc.sub ? ' · ' + acc.sub : '') + '</option>');
                    });
                    $account.show();
                } else {
                    $account.hide();
                }
                updateLedgerPaySummary();
            }

            function updateLedgerPaySummary() {
                var method = $('#payment_method').val();
                var accountId = $('#payment_account').val();
                if (!method) {
                    $('#ledger-pay-summary').text('');
                    return;
                }
                var label = $('.ledger-pay-method[data-method="' + method + '"]').text();
                if (ledgerMethodNeedsAccount(method) && accountId) {
                    label += ' → ' + $('#ledger-pay-account option:selected').text();
                }
                $('#ledger-pay-summary').text('Selected: ' + label);
            }

            function validateLedgerPayment() {
                var paid = parseFloat($('#amount_paid').val()) || 0;
                var due = parseFloat($('#current_due').val()) || 0;

                if (paid > due && due > 0) {
                    swal('Amount paid', 'Amount paid cannot be more than current due.', 'warning');
                    return false;
                }

                if (paid <= 0) {
                    return true;
                }
                var method = $('#payment_method').val();
                if (!method) {
                    swal('Payment method', 'Please select how payment was received.', 'warning');
                    return false;
                }
                if (ledgerMethodNeedsAccount(method) && !$('#payment_account').val()) {
                    swal('Payment account', 'Please select the account that received the payment.', 'warning');
                    return false;
                }
                return true;
            }

            $('#ledger_customer_id').on('change', function () {
                loadLedgerCustomerBalance($(this).val());
            });

            $('#amount_paid').on('input', toggleLedgerPaymentSection);

            $(document).on('click', '.ledger-pay-method', function () {
                setLedgerPaymentMethod($(this).data('method'));
            });

            $('#ledger-pay-account').on('change', function () {
                $('#payment_account').val($(this).val());
                updateLedgerPaySummary();
            });

            $('#modal-form form').validator().on('submit', function(e) {
                if (!e.isDefaultPrevented()) {
                    if (!validateLedgerPayment()) {
                        return false;
                    }

                    var id = $('#id').val();
                    if (save_method == 'add') url = "{{ url('ledger') }}";
                    else url = "{{ url('ledger') . '/' }}" + id;

                    $.ajax({
                        url: url,
                        type: "POST",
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
                            });
                            setTimeout(function() {
                                window.location.reload();
                            }, 1500);
                        },
                        error: function(xhr) {
                            var msg = (xhr.responseJSON && xhr.responseJSON.message)
                                ? xhr.responseJSON.message
                                : 'Something went wrong';
                            swal({
                                title: 'Oops...',
                                text: msg,
                                type: 'error',
                                timer: '2500'
                            });
                        }
                    });
                    return false;
                }
            });
        });
    </script>
@endsection
