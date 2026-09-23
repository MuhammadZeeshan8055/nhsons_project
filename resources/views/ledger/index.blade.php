@extends('layouts.master')

@section('top')
    <!-- DataTables -->
    <link rel="stylesheet" href="{{ asset('assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css') }}">
    @if(!empty($isSalesperson))
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css">
    @endif
    <link rel="stylesheet" href="{{ asset('assets/plugins/select2/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/dist/css/alt/AdminLTE-select2.min.css') }}">
    <style>
        #modal-form .select2-container {
            width: 100% !important;
        }
        #modal-form .select2-container .select2-selection--single {
            border: 1px solid #d2d6de;
            border-radius: 4px;
            height: 34px;
        }
        #modal-form .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 32px;
            padding-left: 8px;
        }
        #modal-form .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 32px;
        }
        .select2-container--open {
            z-index: 10050 !important;
        }
        .select2-dropdown {
            z-index: 10051 !important;
        }

        /* Staff / Hafiz mobile-compact ledger UI only */
        @if(!empty($isSalesperson))
        .staff-ledger-page .box {
            margin-bottom: 10px;
        }
        .staff-ledger-page .box-header {
            padding: 10px 12px 6px;
        }
        .staff-ledger-page .box-body {
            padding: 8px 12px 12px;
        }
        .staff-ledger-page .box-title {
            font-size: 16px;
        }
        .staff-ledger-page .add-ledger-actions {
            display: flex;
            gap: 8px;
        }
        .staff-ledger-page .add-ledger-btn {
            display: block;
            flex: 1;
            height: 46px;
            font-size: 15px;
            font-weight: 600;
            line-height: 32px;
        }
        .staff-ledger-page .today-entries-title {
            margin: 4px 0 0;
            font-size: 14px;
            font-weight: 600;
        }
        .staff-ledger-page .staff-ledger-filter {
            margin: 0 0 10px;
        }
        .staff-ledger-page .staff-ledger-filter label {
            display: block;
            margin-bottom: 4px;
            font-size: 13px;
            font-weight: 600;
        }
        .staff-ledger-page #ledger-date-range {
            cursor: pointer;
            background: #fff;
            height: 40px;
        }
        .staff-ledger-page #staff-date-clear {
            height: 40px;
            font-weight: 600;
        }
        .staff-ledger-page #staff-customer-filter {
            width: 100%;
        }
        .staff-ledger-page .select2-container {
            width: 100% !important;
        }
        .staff-ledger-page .select2-container .select2-selection--single {
            height: 40px;
            border: 1px solid #d2d6de;
        }
        .staff-ledger-page .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 38px;
            font-size: 15px;
        }
        .staff-ledger-page .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 38px;
        }
        .staff-ledger-page .staff-balance-box {
            background: #d81b60;
            color: #fff;
            border-radius: 8px;
            padding: 12px 14px;
            margin-bottom: 12px;
        }
        .staff-ledger-page .staff-balance-box h3 {
            margin: 0 0 4px;
            font-size: 22px;
        }
        .staff-ledger-page .staff-balance-box p {
            margin: 0;
            font-size: 13px;
            opacity: .95;
        }
        .staff-ledger-page .today-entry-card .entry-meta span.due {
            font-weight: 700;
        }
        .staff-ledger-page .empty-entries {
            text-align: center;
            padding: 20px 8px;
            color: #888;
            font-size: 14px;
        }
        @media (max-width: 767px) {
            .daterangepicker {
                left: 8px !important;
                right: 8px !important;
                width: auto !important;
                max-width: calc(100vw - 16px);
                padding: 8px !important;
            }
            .daterangepicker .drp-calendar.right {
                display: none !important;
            }
            .daterangepicker .drp-calendar.left {
                display: block !important;
                max-width: 100%;
                padding: 0 !important;
            }
            .daterangepicker .drp-calendar.left .calendar-table {
                padding: 0;
            }
            .daterangepicker .drp-calendar.left .next,
            .daterangepicker .drp-calendar.left .prev {
                display: table-cell !important;
                visibility: visible !important;
            }
            .daterangepicker th,
            .daterangepicker td {
                min-width: 34px;
                width: 14.28%;
                height: 34px;
                line-height: 34px;
                padding: 0;
                font-size: 13px;
            }
            .daterangepicker .drp-selected {
                display: none;
            }
            .daterangepicker .drp-buttons {
                text-align: right;
                padding: 6px 0 0;
                margin: 0;
                border-top: 1px solid #eee;
            }
            .daterangepicker .drp-buttons .btn {
                margin-top: 6px;
                padding: 4px 12px;
            }
        }
        .staff-ledger-page .today-entry-card {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 10px 12px;
            margin-bottom: 8px;
            background: #fff;
        }
        .staff-ledger-page .today-entry-card .entry-name {
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 4px;
        }
        .staff-ledger-page .today-entry-card .entry-meta {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            font-size: 13px;
            color: #444;
        }
        .staff-ledger-page .today-entry-card .entry-desc {
            margin-top: 4px;
            font-size: 12px;
            color: #777;
        }
        .staff-ledger-page .today-table-wrap {
            display: none;
        }

        .staff-ledger-modal .modal-dialog {
            margin: 8px;
            width: auto;
            max-width: 100%;
        }
        .staff-ledger-modal .modal-header {
            padding: 10px 12px;
        }
        .staff-ledger-modal .modal-title {
            font-size: 16px;
            margin: 0;
        }
        .staff-ledger-modal .modal-body {
            padding: 8px 12px;
            max-height: calc(100vh - 130px);
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
        }
        .staff-ledger-modal .box-body {
            padding: 0;
        }
        .staff-ledger-modal .form-horizontal .form-group {
            margin-bottom: 8px;
            margin-left: 0 !important;
            margin-right: 0 !important;
        }
        .staff-ledger-modal .form-group > label {
            margin-bottom: 2px;
            font-size: 12px;
            font-weight: 600;
        }
        .staff-ledger-modal .form-control {
            height: 40px;
            font-size: 15px;
            padding: 6px 10px;
        }
        .staff-ledger-modal .staff-ledger-hidden {
            display: none !important;
        }
        .staff-ledger-modal .staff-ledger-help {
            display: none;
        }
        .staff-ledger-modal .staff-optional {
            font-weight: 400;
            font-size: 11px;
        }
        .staff-ledger-modal .staff-ledger-date-note {
            margin: 0 0 4px;
            font-size: 12px;
            color: #666;
        }
        .staff-ledger-modal .ledger-amount-row > [class*="col-"] {
            padding-left: 4px;
            padding-right: 4px;
        }
        .staff-ledger-modal .ledger-amount-row {
            margin-left: -4px;
            margin-right: -4px;
        }
        .staff-ledger-modal .ledger-amount-row .form-control {
            font-size: 14px;
            padding: 6px 6px;
            text-align: center;
        }
        .staff-ledger-modal .ledger-pay-methods {
            display: flex;
            flex-wrap: wrap;
            width: 100%;
        }
        .staff-ledger-modal .ledger-pay-methods > .btn-group {
            float: none;
            display: block;
            width: 50%;
            margin: 0;
        }
        .staff-ledger-modal .ledger-pay-methods .btn {
            height: 40px;
            font-size: 13px;
            border-radius: 0;
            white-space: normal;
        }
        .staff-ledger-modal .modal-footer {
            padding: 8px 12px;
            text-align: right;
        }
        .staff-ledger-modal .modal-footer .btn {
            min-width: 96px;
            height: 40px;
            font-size: 15px;
        }
        .staff-ledger-modal .select2-container .select2-selection--single {
            height: 40px;
        }
        .staff-ledger-modal .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 38px;
            font-size: 15px;
        }
        .staff-ledger-modal .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 38px;
        }
        @endif
    </style>
@endsection

@section('content')
    <div class="box box-success{{ !empty($isSalesperson) ? ' staff-ledger-page' : '' }}">
        @if(!empty($isSalesperson))
            {{-- Staff / Hafiz: add only + today's own entries --}}
            <div class="box-header">
                <h3 class="box-title">Ledger</h3>
            </div>

            <div class="box-header add-ledger-actions">
                <a onclick="addForm()" class="btn btn-success add-ledger-btn"><i class="fa fa-plus"></i> Add Received Amount</a>
                @if(!empty($canAddLedgerCharge))
                    <a onclick="addChargeForm()" class="btn btn-warning add-ledger-btn"><i class="fa fa-plus"></i> Add Ledger</a>
                @endif
            </div>

            <div class="box-body">
                <div class="staff-ledger-filter">
                    <label for="staff-customer-filter">Customer</label>
                    <select id="staff-customer-filter" class="form-control">
                        <option value="">-- Choose customer --</option>
                        @foreach($customers as $id => $name)
                            <option value="{{ $id }}" {{ (string) request('customer_id') === (string) $id ? 'selected' : '' }}>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>

                @php
                    $pickerFrom = $dateFrom ?: $todayDate;
                    $pickerTo = $dateTo ?: $todayDate;
                @endphp
                <div class="staff-ledger-filter">
                    <label for="ledger-date-range">Date</label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        <input type="text" id="ledger-date-range" class="form-control" readonly
                               value="{{ \Carbon\Carbon::parse($pickerFrom)->format('m/d/Y') }} - {{ \Carbon\Carbon::parse($pickerTo)->format('m/d/Y') }}">
                        <span class="input-group-btn">
                            <button type="button" id="staff-date-clear" class="btn btn-default">Clear</button>
                        </span>
                    </div>
                </div>
            </div>

            @if(!empty($selectedCustomer))
            <div class="box-body">
                <div class="staff-balance-box">
                    <h3>{{ number_format($totalBalance, 2) }}</h3>
                    <p>{{ $selectedCustomer->nama }} Balance</p>
                </div>
            </div>
            @endif

            <div class="box-header">
                <h4 class="box-title today-entries-title">
                    @if(!empty($selectedCustomer))
                        {{ $selectedCustomer->nama }} ledger
                        @if(!empty($dateFiltered) && !empty($dateFrom) && !empty($dateTo))
                            @if($dateFrom === $dateTo)
                                ({{ $dateFrom }})
                            @else
                                ({{ $dateFrom }} to {{ $dateTo }})
                            @endif
                        @endif
                    @elseif($dateFrom === $dateTo)
                        {{ $dateFrom === $todayDate ? "Today's received amounts" : 'Received amounts' }} ({{ $dateFrom }})
                    @else
                        Received amounts ({{ $dateFrom }} to {{ $dateTo }})
                    @endif
                </h4>
            </div>
            <div class="box-body">
                @forelse($ledgerEntries as $entry)
                    @php
                        $payLabel = ($entry->amount_paid > 0 && $entry->payment_method)
                            ? \App\Helpers\PaymentHelper::formatPaymentLabel(
                                $entry->payment_method,
                                $entry->payment_account,
                                $entry->paymentAccount ? collect([$entry->payment_account => $entry->paymentAccount]) : null
                            )
                            : '';
                    @endphp
                    <div class="today-entry-card">
                        <div class="entry-name">
                            @if(!empty($selectedCustomer))
                                {{ \Carbon\Carbon::parse($entry->transaction_date)->format('Y-m-d') }}
                                @if($entry->bill_number)
                                    · {{ $entry->bill_number }}
                                @endif
                            @else
                                {{ $entry->customer ? $entry->customer->nama : '-' }}
                            @endif
                        </div>
                        <div class="entry-meta">
                            @if(!empty($selectedCustomer))
                                <span>Bill: <strong>{{ number_format($entry->bill_amount, 2) }}</strong></span>
                                <span>Paid: <strong>{{ number_format($entry->amount_paid, 2) }}</strong></span>
                                <span class="due" style="color: {{ ($entry->running_balance ?? 0) > 0 ? '#c23321' : '#00a65a' }}">
                                    Bal: {{ number_format($entry->running_balance ?? 0, 2) }}
                                </span>
                            @else
                                <span>Paid: <strong>{{ number_format($entry->amount_paid, 2) }}</strong></span>
                                <span>{{ \Carbon\Carbon::parse($entry->transaction_date)->format('Y-m-d') }}</span>
                            @endif
                        </div>
                        @if($entry->description || $payLabel)
                            <div class="entry-desc">
                                {{ $entry->description ?: '' }}
                                @if($payLabel)
                                    {{ $entry->description ? ' · ' : '' }}{{ $payLabel }}
                                @endif
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="empty-entries">
                        @if(!empty($selectedCustomer) && !empty($dateFiltered))
                            No ledger entries for this customer in the selected dates.
                        @elseif(!empty($selectedCustomer))
                            No ledger entries for this customer.
                        @else
                            No received amounts for this date.
                        @endif
                    </div>
                @endforelse
            </div>
        @else
            {{-- Admin: full ledger UI --}}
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
                                    {{ $selectedCustomer->nama }} —> {{ $selectedSalespersonName }}
                                @elseif($selectedCustomer)
                                    {{ $selectedCustomer->nama }} Balance
                                @elseif(request('salesperson_id') && $selectedSalespersonName)
                                    {{ $selectedSalespersonName }} — Market Cash (their customers only)
                                @else
                                    Total Cash Running In Market
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-xs-6"></div>
            </div>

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
                                @foreach(($filterCustomers ?? $customers) as $id => $name)
                                    <option value="{{ $id }}" {{ request('customer_id') == $id ? 'selected' : '' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                            @if(request('salesperson_id') && $salespersonCustomerCount === 0)
                                <span class="help-block text-muted">No customers found for this salesperson.</span>
                            @elseif(request('salesperson_id'))
                                <span class="help-block text-muted">Customers they sold to</span>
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

            <div class="box-header">
                <a onclick="addForm()" class="btn btn-success"><i class="fa fa-plus"></i> Add Received Amount</a>
                @if(!empty($canAddLedgerCharge))
                    <a onclick="addChargeForm()" class="btn btn-warning"><i class="fa fa-plus"></i> Add Ledger</a>
                @endif

                @if(request('customer_id'))
                    <a href="{{ route('ledger.exportPDF', ['customer_id' => request('customer_id'), 'salesperson_id' => request('salesperson_id'), 'date_from' => request('date_from'), 'date_to' => request('date_to')]) }}"
                       class="btn btn-danger" target="_blank">
                        <i class="fa fa-file-pdf-o"></i> Export Customer PDF
                    </a>
                @endif
            </div>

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
        @endif
    </div>

    @include('ledger.form')
@endsection

@section('bot')
    @if(!empty($isSalesperson))
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    @endif
    <script src=" {{ asset('assets/bower_components/datatables.net/js/jquery.dataTables.min.js') }} "></script>
    <script src="{{ asset('assets/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js') }} "></script>
    <script src="{{ asset('assets/validator/validator.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/select2/select2.full.min.js') }}"></script>

    <script type="text/javascript">
        var isSalesperson = @json(!empty($isSalesperson));
        var canAddLedgerCharge = @json(!empty($canAddLedgerCharge));
        var lockedSalespersonId = @json($lockedSalespersonId ?? null);
        var todayDate = @json($todayDate ?? now()->toDateString());
        var table = null;

        function initLedgerSelect2($elements) {
            var $targets = $elements && $elements.length
                ? $elements
                : $('#modal-form select.select');

            $targets.each(function () {
                var $el = $(this);
                if ($el.prop('disabled')) {
                    return;
                }
                if ($el.hasClass('select2-hidden-accessible')) {
                    $el.off('.select2').select2('destroy');
                }
                $el.select2({
                    width: '100%',
                    allowClear: true,
                    minimumResultsForSearch: 0,
                    placeholder: $el.data('placeholder') || $el.find('option[value=""]').first().text() || 'Search...',
                    dropdownParent: $('#modal-form')
                });
            });
        }

        // Bootstrap modal steals focus from Select2 search box — allow typing
        if ($.fn.modal && $.fn.modal.Constructor) {
            $.fn.modal.Constructor.prototype.enforceFocus = function () {};
        }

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

        if (!isSalesperson) {
            table = $('#sales-table').DataTable({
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
        }

        function ensureLeftMonthNext($picker) {
            var $last = $picker.find('.drp-calendar.left thead tr').first().children('th').last();
            if ($last.length && !$last.hasClass('next')) {
                $last.addClass('next available');
            }
        }

        if (isSalesperson) {
            $('#staff-customer-filter').select2({
                width: '100%',
                allowClear: true,
                placeholder: 'Choose customer',
                dropdownParent: $('body')
            });
            $('#staff-customer-filter').on('change', function () {
                var id = $(this).val();
                window.location.href = id
                    ? "{{ url('ledger') }}?customer_id=" + id
                    : "{{ url('ledger') }}";
            });
            $('#staff-date-clear').on('click', function () {
                var customerId = $('#staff-customer-filter').val();
                window.location.href = customerId
                    ? "{{ url('ledger') }}?customer_id=" + customerId
                    : "{{ url('ledger') }}";
            });
        }

        if (isSalesperson && $('#ledger-date-range').length && typeof moment !== 'undefined' && $.fn.daterangepicker) {
            var pickerDateFrom = @json($dateFrom ?: $todayDate);
            var pickerDateTo = @json($dateTo ?: $todayDate);

            $('#ledger-date-range').daterangepicker({
                startDate: moment(pickerDateFrom, 'YYYY-MM-DD'),
                endDate: moment(pickerDateTo, 'YYYY-MM-DD'),
                autoApply: false,
                autoUpdateInput: true,
                alwaysShowCalendars: true,
                showDropdowns: false,
                linkedCalendars: false,
                opens: 'left',
                parentEl: 'body',
                locale: {
                    format: 'MM/DD/YYYY',
                    separator: ' - ',
                    applyLabel: 'Apply',
                    cancelLabel: 'Cancel'
                }
            });

            $('#ledger-date-range').on('apply.daterangepicker', function (ev, picker) {
                var params = {
                    date_from: picker.startDate.format('YYYY-MM-DD'),
                    date_to: picker.endDate.format('YYYY-MM-DD')
                };
                var customerId = $('#staff-customer-filter').val();
                if (customerId) {
                    params.customer_id = customerId;
                }
                window.location.href = "{{ url()->current() }}?" + $.param(params);
            });

            $('#ledger-date-range').on('show.daterangepicker', function (ev, picker) {
                ensureLeftMonthNext(picker.container);
            });
            $(document).on('click', '.daterangepicker .prev, .daterangepicker .next', function () {
                var $picker = $(this).closest('.daterangepicker');
                setTimeout(function () {
                    ensureLeftMonthNext($picker);
                }, 0);
            });
        }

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

        function getLedgerEntryType() {
            return $('#entry_type').val() === 'charge' ? 'charge' : 'payment';
        }

        function getVisibleLedgerAmount() {
            if (getLedgerEntryType() === 'charge') {
                return parseFloat($('#ledger_amount_charge').val()) || 0;
            }
            return parseFloat($('#ledger_amount_paid').val()) || 0;
        }

        function syncLedgerAmountFields() {
            var amount = getVisibleLedgerAmount();
            $('#ledger_amount').val(amount || '');
            if (getLedgerEntryType() === 'charge') {
                $('#bill_amount').val(amount);
                $('#amount_paid_hidden').val(0);
            } else {
                $('#bill_amount').val(0);
                $('#amount_paid_hidden').val(amount);
            }
        }

        function applyLedgerMode(type) {
            type = (type === 'charge') ? 'charge' : 'payment';
            $('#entry_type').val(type);

            if (type === 'charge') {
                $('#ledger-payment-fields').hide();
                $('#ledger-charge-fields').show();
                $('#description-optional').hide();
                $('#ledger_amount_paid').val('');
                if (typeof window.resetLedgerPayment === 'function') {
                    window.resetLedgerPayment();
                }
                $('.modal-title').text('Add Ledger');
            } else {
                $('#ledger-charge-fields').hide();
                $('#ledger-payment-fields').show();
                $('#description-optional').show();
                $('#ledger_amount_charge').val('');
                $('.modal-title').text('Add Received Amount');
            }

            syncLedgerAmountFields();
            if (typeof window.toggleLedgerPaymentSection === 'function') {
                window.toggleLedgerPaymentSection();
            } else {
                updateLedgerRemaining();
            }
        }

        function updateLedgerRemaining() {
            if (getLedgerEntryType() === 'charge') {
                return;
            }
            var due = parseFloat($('#current_due').val()) || 0;
            var paid = parseFloat($('#ledger_amount_paid').val()) || 0;
            var remaining = due - paid;
            $('#ledger_remaining').val(remaining.toFixed(2));

            var $label = $('#ledger_remaining_label');
            if (remaining < 0) {
                $label.text('Advance');
                $('#ledger_remaining').css('color', '#00a65a');
            } else {
                $label.text('Remaining');
                $('#ledger_remaining').css('color', remaining > 0 ? '#c23321' : '');
            }
        }

        function openLedgerModal(type) {
            save_method = "add";
            $('input[name=_method]').val('POST');
            $('#modal-form').modal('show');
            $('#modal-form form')[0].reset();
            if (typeof window.resetLedgerPayment === 'function') {
                window.resetLedgerPayment();
            }
            applyLedgerMode(type);

            initLedgerSelect2($('#ledger_customer_id, #salesman_id.select'));
            $('#ledger_customer_id').val(null).trigger('change');

            var filterCustomer = "{{ request('customer_id') }}";
            var filterSalesperson = "{{ request('salesperson_id') }}";

            if (filterCustomer) {
                $('#ledger_customer_id').val(filterCustomer).trigger('change');
            } else if (type === 'payment') {
                $('#current_due').val('0.00');
                updateLedgerRemaining();
            }

            if (isSalesperson) {
                $('#salesman_id').val(lockedSalespersonId);
                $('#transaction_date').val(todayDate).attr({ min: todayDate, max: todayDate });
            } else {
                if (filterSalesperson) {
                    $('#salesman_id').val(filterSalesperson).trigger('change');
                }
                $('#transaction_date').val(todayDate);
            }
        }

        function addForm() {
            openLedgerModal('payment');
        }

        function addChargeForm() {
            if (!canAddLedgerCharge) {
                swal('Not allowed', 'Only Usman and Shoaib can add ledger entries.', 'warning');
                return;
            }
            openLedgerModal('charge');
        }

        $(document).on('change', '#transaction_date', function () {
            if (isSalesperson) {
                this.value = todayDate;
            }
        });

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
                        if (table) table.ajax.reload();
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
                        var message = (xhr.responseJSON && xhr.responseJSON.message)
                            ? xhr.responseJSON.message
                            : 'Unable to delete ledger';
                        swal({
                            title: 'Oops...',
                            text: message,
                            type: 'error',
                            timer: '1500'
                        })
                    }
                });
            });
        }

        $(function() {
            window.LEDGER_PAYMENT_OPTIONS = @json($paymentOptions ?? ['methods' => [], 'accounts' => []]);
            initLedgerSelect2();

            function ledgerMethodNeedsAccount(methodId) {
                return methodId === 'easypaisa' || methodId === 'jazzcash' || methodId === 'bank_account';
            }

            window.toggleLedgerPaymentSection = function () {
                syncLedgerAmountFields();
                if (getLedgerEntryType() === 'charge') {
                    $('#ledger-payment-section').hide();
                    resetLedgerPayment();
                    return;
                }
                updateLedgerRemaining();
                var paid = parseFloat($('#ledger_amount_paid').val()) || 0;
                if (paid > 0) {
                    $('#ledger-payment-section').show();
                } else {
                    $('#ledger-payment-section').hide();
                    resetLedgerPayment();
                }
            };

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
                var amount = getVisibleLedgerAmount();
                var isCharge = getLedgerEntryType() === 'charge';

                if (amount <= 0) {
                    swal('Amount', isCharge ? 'Please enter a charge amount.' : 'Please enter amount paid.', 'warning');
                    return false;
                }

                if (isCharge) {
                    if (!$.trim($('#description').val() || '')) {
                        swal('Description', 'Please enter a description (e.g. Builty, Bykea).', 'warning');
                        return false;
                    }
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
                if (getLedgerEntryType() === 'payment') {
                    loadLedgerCustomerBalance($(this).val());
                }
            });

            $(document).on('input', '.ledger-amount-input', window.toggleLedgerPaymentSection);

            $(document).on('click', '.ledger-pay-method', function () {
                setLedgerPaymentMethod($(this).data('method'));
            });

            $('#ledger-pay-account').on('change', function () {
                $('#payment_account').val($(this).val());
                updateLedgerPaySummary();
            });

            $('#modal-form form').validator().on('submit', function(e) {
                if (!e.isDefaultPrevented()) {
                    syncLedgerAmountFields();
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
                            if (table) table.ajax.reload();
                            swal({
                                title: 'Success!',
                                text: data.message || 'Ledger added',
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
                                : ((xhr.responseJSON && xhr.responseJSON.errors)
                                    ? Object.values(xhr.responseJSON.errors)[0][0]
                                    : 'Something went wrong');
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
