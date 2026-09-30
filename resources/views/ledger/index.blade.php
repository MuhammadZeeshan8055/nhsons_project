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

        #modal-form .ledger-pay-section-title {
            margin: 0 0 6px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .03em;
            color: #555;
        }
        #modal-form .ledger-pay-label {
            display: block;
            margin-bottom: 4px;
            font-size: 12px;
            font-weight: 700;
            color: #555;
        }
        #modal-form .ledger-pay-splits-list {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 8px;
        }
        #modal-form .ledger-pay-splits-list:empty {
            display: none;
        }
        #modal-form .ledger-pay-split-chip {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 10px;
            background: #f0fff6;
            border: 1px solid #b5e0c5;
            border-radius: 8px;
            font-size: 13px;
            color: #2e7d4f;
        }
        #modal-form .ledger-pay-split-chip-text {
            flex: 1;
            min-width: 0;
            font-weight: 600;
        }
        #modal-form .ledger-pay-split-chip-remove {
            flex: 0 0 28px;
            width: 28px;
            height: 28px;
            border: 1px solid #ddd;
            background: #fff;
            color: #dd4b39;
            border-radius: 4px;
            font-size: 16px;
            line-height: 1;
        }
        #modal-form .ledger-pay-method-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 6px;
        }
        #modal-form .ledger-pay-method-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 3px;
            min-height: 52px;
            padding: 6px 4px;
            border: 1.5px solid #d8dde6;
            border-radius: 8px;
            background: #fff;
            color: #333;
            font-size: 10px;
            font-weight: 600;
            line-height: 1.15;
            text-align: center;
            -webkit-tap-highlight-color: transparent;
            cursor: pointer;
            user-select: none;
        }
        #modal-form .ledger-pay-method-btn .ledger-pay-icon {
            width: 22px;
            height: 22px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: 700;
            color: #fff;
        }
        #modal-form .ledger-pay-method-btn[data-method="cash"] .ledger-pay-icon { background: #5cb85c; }
        #modal-form .ledger-pay-method-btn[data-method="easypaisa"] .ledger-pay-icon { background: #00a651; }
        #modal-form .ledger-pay-method-btn[data-method="jazzcash"] .ledger-pay-icon { background: #d32f2f; }
        #modal-form .ledger-pay-method-btn[data-method="bank_account"] .ledger-pay-icon { background: #3c8dbc; }
        #modal-form .ledger-pay-method-btn.ledger-adjust-btn .ledger-pay-icon { background: #f39c12; }
        #modal-form .ledger-pay-method-btn.is-selected {
            border-color: #00a65a;
            background: #f0fff6;
        }
        #modal-form .ledger-pay-method-btn.ledger-adjust-btn.is-selected {
            border-color: #f39c12;
            background: #fff8ee;
        }
        #modal-form .ledger-adjust-fields {
            margin-top: 8px;
            margin-bottom: 4px;
        }
        #modal-form .ledger-adjust-type-toggle {
            display: flex;
            gap: 8px;
            margin-bottom: 8px;
        }
        #modal-form .ledger-adjust-type-btn {
            flex: 1;
            min-height: 36px;
            border: 1.5px solid #d8dde6;
            border-radius: 8px;
            background: #fff;
            font-size: 13px;
            font-weight: 600;
            color: #555;
            cursor: pointer;
        }
        #modal-form .ledger-adjust-type-btn.is-active {
            border-color: #f39c12;
            background: #fff8ee;
            color: #c87f0a;
        }
        @media (max-width: 480px) {
            #modal-form .ledger-pay-method-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }
        #modal-form .ledger-pay-account-wrap {
            display: none;
            margin-top: 8px;
        }
        #modal-form .ledger-pay-account-wrap.is-visible {
            display: block;
        }
        #modal-form .ledger-pay-account-list {
            display: flex;
            flex-direction: column;
            gap: 6px;
            max-height: 160px;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
        }
        #modal-form .ledger-pay-account-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            min-height: 44px;
            padding: 8px 10px;
            border: 1.5px solid #d8dde6;
            border-radius: 8px;
            background: #fff;
            text-align: left;
            -webkit-tap-highlight-color: transparent;
            cursor: pointer;
        }
        #modal-form .ledger-pay-account-btn .ledger-pay-radio {
            flex: 0 0 16px;
            width: 16px;
            height: 16px;
            border: 2px solid #bbb;
            border-radius: 50%;
            position: relative;
        }
        #modal-form .ledger-pay-account-btn.is-selected {
            border-color: #00a65a;
            background: #f0fff6;
        }
        #modal-form .ledger-pay-account-btn.is-selected .ledger-pay-radio {
            border-color: #00a65a;
        }
        #modal-form .ledger-pay-account-btn.is-selected .ledger-pay-radio:after {
            content: '';
            position: absolute;
            top: 2px;
            left: 2px;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #00a65a;
        }
        #modal-form .ledger-pay-account-btn .ledger-pay-account-text { flex: 1; min-width: 0; }
        #modal-form .ledger-pay-account-btn .ledger-pay-account-label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #222;
        }
        #modal-form .ledger-pay-account-btn .ledger-pay-account-sub {
            display: block;
            font-size: 11px;
            color: #777;
            margin-top: 1px;
        }
        #modal-form .ledger-pay-selected-summary {
            display: none;
            margin-top: 8px;
            padding: 6px 8px;
            background: #fff;
            border: 1px dashed #b5e0c5;
            border-radius: 6px;
            font-size: 12px;
            color: #2e7d4f;
        }
        #modal-form .ledger-pay-selected-summary.is-visible {
            display: block;
        }
        #modal-form .ledger-pay-amount-wrap {
            margin-top: 8px;
        }
        #modal-form #ledger-add-pay-row {
            width: 100%;
            height: 40px;
            margin-top: 8px;
            font-size: 14px;
        }
        #modal-form .ledger-pay-split-toggle {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 8px 0 0;
            font-size: 13px;
            color: #555;
            font-weight: 600;
        }
        #modal-form .ledger-pay-split-toggle input {
            margin: 0;
        }
        #modal-form .ledger-pay-split-only {
            display: none;
        }
        #modal-form.ledger-pay-split-mode .ledger-pay-split-only {
            display: block;
        }
        #modal-form.ledger-pay-split-mode #ledger_amount_paid {
            background: #f5f5f5;
        }
        #modal-form .ledger-pay-split-hint {
            margin: 6px 0 0;
            font-size: 11px;
            color: #888;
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
            max-height: calc(100vh - 16px);
            max-height: calc(100dvh - 16px);
        }
        .staff-ledger-modal .modal-content {
            max-height: calc(100vh - 16px);
            max-height: calc(100dvh - 16px);
            overflow: hidden;
            background: #fff;
        }
        /* Form wraps header/body/footer — flex must be on the form, not modal-content */
        .staff-ledger-modal .modal-content > form {
            display: flex;
            flex-direction: column;
            max-height: calc(100vh - 16px);
            max-height: calc(100dvh - 16px);
            min-height: 0;
            margin: 0;
        }
        .staff-ledger-modal .modal-header {
            padding: 10px 12px;
            flex-shrink: 0;
        }
        .staff-ledger-modal .modal-title {
            font-size: 16px;
            margin: 0;
        }
        .staff-ledger-modal .modal-body {
            padding: 8px 12px;
            flex: 1 1 auto;
            min-height: 0;
            max-height: none;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
            background: #fff;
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
        .staff-ledger-modal .modal-footer {
            padding: 8px 12px;
            text-align: right;
            flex-shrink: 0;
            border-top: 1px solid #e5e5e5;
            background: #fff;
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
                @php
                    $paymentsByIdForLabels = \App\Payment::all()->keyBy('id');
                @endphp
                @forelse($ledgerEntries as $entry)
                    @php
                        $payLabel = ($entry->amount_paid > 0)
                            ? \App\Helpers\PaymentHelper::formatPaymentSplitsLabel($entry, $paymentsByIdForLabels)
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

        function isLedgerAdjustMethod(method) {
            return method === 'discount' || method === 'return';
        }

        function getLedgerAdjustType() {
            var $active = $('#ledger-adjust-fields .ledger-adjust-type-btn.is-active');
            return ($active.data('type') || 'discount');
        }

        function getLedgerAdjustAmount() {
            if (!$('#ledger-adjust-btn').hasClass('is-selected')) {
                return 0;
            }
            return parseFloat($('#ledger_adjust_amount').val()) || 0;
        }

        function getVisibleLedgerAmount() {
            if (getLedgerEntryType() === 'charge') {
                return parseFloat($('#ledger_amount_charge').val()) || 0;
            }
            return (parseFloat($('#ledger_amount_paid').val()) || 0) + getLedgerAdjustAmount();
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
            var adjust = getLedgerAdjustAmount();
            var remaining = due - paid - adjust;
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
            window.LEDGER_PAY_SPLITS = [];
            window.LEDGER_PAY_SPLIT_MODE = false;
            initLedgerSelect2();

            function ledgerMethodNeedsAccount(methodId) {
                return methodId === 'easypaisa' || methodId === 'jazzcash' || methodId === 'bank_account';
            }

            function isLedgerPaySplitMode() {
                return !!window.LEDGER_PAY_SPLIT_MODE;
            }

            function formatLedgerPayLabel(method, accountId) {
                if (!method) return '';
                if (method === 'discount') return 'Discount';
                if (method === 'return') return 'Return';
                var methods = (window.LEDGER_PAYMENT_OPTIONS.methods || []);
                var label = method;
                for (var m = 0; m < methods.length; m++) {
                    if (methods[m].id === method) {
                        label = methods[m].label;
                        break;
                    }
                }
                if (ledgerMethodNeedsAccount(method) && accountId) {
                    var accounts = (window.LEDGER_PAYMENT_OPTIONS.accounts || {})[method] || [];
                    for (var i = 0; i < accounts.length; i++) {
                        if (String(accounts[i].id) === String(accountId)) {
                            label += ' → ' + accounts[i].label + (accounts[i].sub ? ' · ' + accounts[i].sub : '');
                            return label;
                        }
                    }
                }
                return label;
            }

            function renderLedgerPayAccounts(methodId, selectedAccountId) {
                var $wrap = $('#ledger-pay-account-wrap');
                var $list = $('#ledger-pay-account-list');
                var accounts = ((window.LEDGER_PAYMENT_OPTIONS && window.LEDGER_PAYMENT_OPTIONS.accounts) || {})[methodId] || [];
                $list.empty();

                if (!accounts.length) {
                    $wrap.removeClass('is-visible');
                    return;
                }

                accounts.forEach(function (acc) {
                    var selected = selectedAccountId && String(selectedAccountId) === String(acc.id) ? ' is-selected' : '';
                    $list.append(
                        '<button type="button" class="ledger-pay-account-btn' + selected + '" data-account="' + acc.id + '">' +
                            '<span class="ledger-pay-radio"></span>' +
                            '<span class="ledger-pay-account-text">' +
                                '<span class="ledger-pay-account-label">' + acc.label + '</span>' +
                                (acc.sub ? '<span class="ledger-pay-account-sub">' + acc.sub + '</span>' : '') +
                            '</span>' +
                        '</button>'
                    );
                });
                $wrap.addClass('is-visible');
            }

            function updateLedgerAdjustLabel() {
                var type = getLedgerAdjustType();
                $('#ledger_adjust_amount_label').text(type === 'return' ? 'Return amount' : 'Discount amount');
            }

            function appendLedgerAdjustHidden($hidden) {
                var amount = getLedgerAdjustAmount();
                var type = getLedgerAdjustType();
                if (amount > 0) {
                    $hidden.append(
                        '<input type="hidden" name="pay_method[]" value="' + type + '">' +
                        '<input type="hidden" name="pay_account[]" value="">' +
                        '<input type="hidden" name="pay_amount[]" value="' + amount + '">'
                    );
                }
            }

            function rebuildLedgerPayHiddenInputs() {
                var $hidden = $('#ledger-pay-hidden-inputs');
                $hidden.empty();

                if (isLedgerPaySplitMode()) {
                    (window.LEDGER_PAY_SPLITS || []).forEach(function (split) {
                        if (isLedgerAdjustMethod(split.payment_method || '')) {
                            return;
                        }
                        var amount = parseFloat(split.amount) || 0;
                        $hidden.append(
                            '<input type="hidden" name="pay_method[]" value="' + (split.payment_method || '') + '">' +
                            '<input type="hidden" name="pay_account[]" value="' + (split.payment_account || '') + '">' +
                            '<input type="hidden" name="pay_amount[]" value="' + amount + '">'
                        );
                    });
                    appendLedgerAdjustHidden($hidden);
                    return;
                }

                var method = $('#payment_method').val();
                var account = $('#payment_account').val();
                var paid = parseFloat($('#ledger_amount_paid').val()) || 0;
                if (method && !isLedgerAdjustMethod(method) && paid > 0) {
                    $hidden.append(
                        '<input type="hidden" name="pay_method[]" value="' + method + '">' +
                        '<input type="hidden" name="pay_account[]" value="' + (method === 'cash' ? '' : (account || '')) + '">' +
                        '<input type="hidden" name="pay_amount[]" value="' + paid + '">'
                    );
                }
                appendLedgerAdjustHidden($hidden);
            }

            function renderLedgerPaySplitsList() {
                var $list = $('#ledger-pay-splits-list');
                $list.empty();
                (window.LEDGER_PAY_SPLITS || []).forEach(function (split, index) {
                    var label = formatLedgerPayLabel(split.payment_method, split.payment_account);
                    var amount = parseFloat(split.amount) || 0;
                    $list.append(
                        '<div class="ledger-pay-split-chip" data-index="' + index + '">' +
                            '<div class="ledger-pay-split-chip-text">' + label + ' · PKR ' + amount.toFixed(2) + '</div>' +
                            '<button type="button" class="ledger-pay-split-chip-remove" title="Remove">&times;</button>' +
                        '</div>'
                    );
                });
                rebuildLedgerPayHiddenInputs();
            }

            function syncLedgerPaidFromSplits() {
                if (!isLedgerPaySplitMode()) return;
                var total = 0;
                (window.LEDGER_PAY_SPLITS || []).forEach(function (s) {
                    total += parseFloat(s.amount) || 0;
                });
                $('#ledger_amount_paid').val(total ? total.toFixed(2) : '');
                if (typeof updateLedgerRemaining === 'function') {
                    updateLedgerRemaining();
                }
                renderLedgerPaySplitsList();
                window.toggleLedgerPaymentSection();
            }

            function setLedgerPaySplitMode(on) {
                window.LEDGER_PAY_SPLIT_MODE = !!on;
                $('#ledger-pay-split-toggle').prop('checked', window.LEDGER_PAY_SPLIT_MODE);
                $('#modal-form').toggleClass('ledger-pay-split-mode', window.LEDGER_PAY_SPLIT_MODE);
                $('#ledger_amount_paid').prop('readonly', window.LEDGER_PAY_SPLIT_MODE);

                if (window.LEDGER_PAY_SPLIT_MODE) {
                    var method = $('#payment_method').val();
                    var account = $('#payment_account').val();
                    var paid = parseFloat($('#ledger_amount_paid').val()) || 0;
                    if (!window.LEDGER_PAY_SPLITS.length && method && paid > 0) {
                        window.LEDGER_PAY_SPLITS.push({
                            payment_method: method,
                            payment_account: method === 'cash' || isLedgerAdjustMethod(method) ? null : account,
                            amount: paid
                        });
                    }
                    syncLedgerPaidFromSplits();
                    updateLedgerPaySummary();
                } else {
                    if (window.LEDGER_PAY_SPLITS.length) {
                        var first = window.LEDGER_PAY_SPLITS[0];
                        var sum = 0;
                        window.LEDGER_PAY_SPLITS.forEach(function (s) { sum += parseFloat(s.amount) || 0; });
                        setLedgerPaymentMethod(first.payment_method, first.payment_account);
                        $('#ledger_amount_paid').val(sum ? sum.toFixed(2) : '');
                        window.LEDGER_PAY_SPLITS = [];
                        renderLedgerPaySplitsList();
                    }
                    $('#ledger_composer_pay_amount').val('');
                    updateLedgerPaySummary();
                    if (typeof updateLedgerRemaining === 'function') {
                        updateLedgerRemaining();
                    }
                    rebuildLedgerPayHiddenInputs();
                    window.toggleLedgerPaymentSection();
                }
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
                if (paid > 0 || isLedgerPaySplitMode()) {
                    $('#ledger-payment-section').show();
                } else {
                    $('#ledger-payment-section').hide();
                $('#payment_method, #payment_account').val('');
                $('#ledger-pay-method-grid .ledger-pay-method-btn:not(.ledger-adjust-btn)').removeClass('is-selected');
                $('#ledger-pay-account-wrap').removeClass('is-visible');
                $('#ledger-pay-account-list').empty();
                $('#ledger-pay-summary').removeClass('is-visible').text('');
                window.LEDGER_PAY_SPLITS = [];
                renderLedgerPaySplitsList();
            }
            };

            window.resetLedgerAdjust = function () {
                $('#ledger-adjust-btn').removeClass('is-selected');
                $('#ledger_adjust_amount').val('');
                $('#ledger-adjust-fields').hide();
                $('#ledger-adjust-fields .ledger-adjust-type-btn').removeClass('is-active');
                $('#ledger-adjust-fields .ledger-adjust-type-btn[data-type="discount"]').addClass('is-active');
                updateLedgerAdjustLabel();
            };

            window.resetLedgerPayment = function () {
                window.LEDGER_PAY_SPLITS = [];
                window.LEDGER_PAY_SPLIT_MODE = false;
                $('#ledger-pay-split-toggle').prop('checked', false);
                $('#modal-form').removeClass('ledger-pay-split-mode');
                $('#ledger_amount_paid').prop('readonly', false);
                $('#ledger_composer_pay_amount').val('');
                $('#payment_method, #payment_account').val('');
                $('#ledger-pay-method-grid .ledger-pay-method-btn:not(.ledger-adjust-btn)').removeClass('is-selected');
                $('#ledger-pay-account-wrap').removeClass('is-visible');
                $('#ledger-pay-account-list').empty();
                $('#ledger-pay-summary').removeClass('is-visible').text('');
                $('#ledger-pay-splits-list').empty();
                $('#ledger-pay-hidden-inputs').empty();
                window.resetLedgerAdjust();
            };

            function setLedgerAdjustMode(on, type, amount) {
                $('#ledger-adjust-btn').toggleClass('is-selected', !!on);
                $('#ledger-adjust-fields').toggle(!!on);
                if (!on) {
                    $('#ledger_adjust_amount').val('');
                } else {
                    if (type) {
                        $('#ledger-adjust-fields .ledger-adjust-type-btn').removeClass('is-active');
                        $('#ledger-adjust-fields .ledger-adjust-type-btn[data-type="' + type + '"]').addClass('is-active');
                        updateLedgerAdjustLabel();
                    }
                    if (amount != null && amount !== '') {
                        $('#ledger_adjust_amount').val(parseFloat(amount) || amount);
                    }
                }
                updateLedgerRemaining();
                syncLedgerAmountFields();
                rebuildLedgerPayHiddenInputs();
            }

            function setLedgerPaymentMethod(methodId, accountId) {
                methodId = methodId || '';
                accountId = accountId || '';
                if (isLedgerAdjustMethod(methodId)) {
                    methodId = '';
                    accountId = '';
                }
                var adjustOn = $('#ledger-adjust-btn').hasClass('is-selected');
                $('#payment_method').val(methodId);
                $('#payment_account').val(methodId === 'cash' ? '' : accountId);
                $('#ledger-pay-method-grid .ledger-pay-method-btn').removeClass('is-selected');
                if (adjustOn) {
                    $('#ledger-adjust-btn').addClass('is-selected');
                }
                if (methodId) {
                    $('#ledger-pay-method-grid .ledger-pay-method-btn[data-method="' + methodId + '"]').addClass('is-selected');
                }

                if (methodId && ledgerMethodNeedsAccount(methodId)) {
                    renderLedgerPayAccounts(methodId, accountId);
                } else {
                    $('#ledger-pay-account-wrap').removeClass('is-visible');
                    $('#ledger-pay-account-list').empty();
                }
                updateLedgerPaySummary();
                if (!isLedgerPaySplitMode()) {
                    rebuildLedgerPayHiddenInputs();
                }
            }

            function updateLedgerPaySummary() {
                var $summary = $('#ledger-pay-summary');
                if (isLedgerPaySplitMode()) {
                    $summary.removeClass('is-visible').text('');
                    return;
                }
                var method = $('#payment_method').val();
                var accountId = $('#payment_account').val();
                if (!method) {
                    $summary.removeClass('is-visible').text('');
                    return;
                }
                $summary.addClass('is-visible').text('Selected: ' + formatLedgerPayLabel(method, accountId));
            }

            function addLedgerComposerPayment() {
                var method = $('#payment_method').val();
                var account = $('#payment_account').val();
                var amount = parseFloat($('#ledger_composer_pay_amount').val()) || 0;

                if (!method) {
                    swal('Payment method', 'Please select how payment was received.', 'warning');
                    return;
                }
                if (amount <= 0) {
                    swal('Amount', 'Please enter the payment amount.', 'warning');
                    return;
                }
                if (ledgerMethodNeedsAccount(method) && !account) {
                    swal('Payment account', 'Please select the account that received the payment.', 'warning');
                    return;
                }

                window.LEDGER_PAY_SPLITS.push({
                    payment_method: method,
                    payment_account: method === 'cash' || isLedgerAdjustMethod(method) ? null : account,
                    amount: amount
                });
                syncLedgerPaidFromSplits();
                setLedgerPaymentMethod('', '');
                $('#ledger_composer_pay_amount').val('');
            }

            function validateLedgerPayment() {
                var paid = parseFloat($('#ledger_amount_paid').val()) || 0;
                var adjust = getLedgerAdjustAmount();
                var isCharge = getLedgerEntryType() === 'charge';

                if (isCharge) {
                    var chargeAmount = parseFloat($('#ledger_amount_charge').val()) || 0;
                    if (chargeAmount <= 0) {
                        swal('Amount', 'Please enter a charge amount.', 'warning');
                        return false;
                    }
                    if (!$.trim($('#description').val() || '')) {
                        swal('Description', 'Please enter a description (e.g. Builty, Bykea).', 'warning');
                        return false;
                    }
                    return true;
                }

                if ($('#ledger-adjust-btn').hasClass('is-selected') && adjust <= 0) {
                    swal('Adjust', 'Enter amount, or turn off Adjust.', 'warning');
                    return false;
                }

                if (paid <= 0 && adjust <= 0) {
                    swal('Amount', 'Please enter amount paid and/or an adjustment.', 'warning');
                    return false;
                }

                if (isLedgerPaySplitMode()) {
                    if (paid > 0) {
                        if ($('#payment_method').val() || (parseFloat($('#ledger_composer_pay_amount').val()) || 0) > 0) {
                            swal('Add payment', 'Tap “Add this payment” first, or clear the selection.', 'warning');
                            return false;
                        }
                        if (!(window.LEDGER_PAY_SPLITS || []).length) {
                            swal('Split payment', 'Add at least one payment, or turn off Split payment.', 'warning');
                            return false;
                        }
                        for (var i = 0; i < window.LEDGER_PAY_SPLITS.length; i++) {
                            var s = window.LEDGER_PAY_SPLITS[i];
                            if (!s.payment_method || isLedgerAdjustMethod(s.payment_method) || !(parseFloat(s.amount) > 0)) {
                                swal('Payment split', 'Each payment must have a method and amount.', 'warning');
                                return false;
                            }
                            if (ledgerMethodNeedsAccount(s.payment_method) && !s.payment_account) {
                                swal('Payment account', 'Please select the account for each non-cash payment.', 'warning');
                                return false;
                            }
                        }
                    }
                    rebuildLedgerPayHiddenInputs();
                    return true;
                }

                if (paid > 0) {
                    var method = $('#payment_method').val();
                    if (!method || isLedgerAdjustMethod(method)) {
                        swal('Payment method', 'Please select how payment was received.', 'warning');
                        return false;
                    }
                    if (ledgerMethodNeedsAccount(method) && !$('#payment_account').val()) {
                        swal('Payment account', 'Please select the account that received the payment.', 'warning');
                        return false;
                    }
                }

                rebuildLedgerPayHiddenInputs();
                return true;
            }

            $('#ledger_customer_id').on('change', function () {
                if (getLedgerEntryType() === 'payment') {
                    loadLedgerCustomerBalance($(this).val());
                }
            });

            $(document).on('input', '.ledger-amount-input', function () {
                if (!isLedgerPaySplitMode()) {
                    window.toggleLedgerPaymentSection();
                    rebuildLedgerPayHiddenInputs();
                } else {
                    updateLedgerRemaining();
                }
            });

            $(document).on('click', '#ledger-adjust-btn', function (e) {
                e.preventDefault();
                e.stopPropagation();
                var turnOn = !$(this).hasClass('is-selected');
                setLedgerAdjustMode(turnOn);
                if (turnOn) {
                    $('#ledger_adjust_amount').focus();
                }
            });

            $(document).on('click', '#ledger-adjust-fields .ledger-adjust-type-btn', function (e) {
                e.preventDefault();
                $('#ledger-adjust-fields .ledger-adjust-type-btn').removeClass('is-active');
                $(this).addClass('is-active');
                updateLedgerAdjustLabel();
                rebuildLedgerPayHiddenInputs();
            });

            $(document).on('input', '#ledger_adjust_amount', function () {
                updateLedgerRemaining();
                syncLedgerAmountFields();
                rebuildLedgerPayHiddenInputs();
            });

            $(document).on('click', '#ledger-pay-method-grid .ledger-pay-method-btn:not(.ledger-adjust-btn)', function () {
                var method = $(this).data('method');
                var previous = $('#payment_method').val();
                setLedgerPaymentMethod(method, method === previous ? $('#payment_account').val() : '');
            });

            $(document).on('click', '#ledger-pay-account-list .ledger-pay-account-btn', function () {
                var accountId = $(this).data('account');
                $('#payment_account').val(accountId);
                $('#ledger-pay-account-list .ledger-pay-account-btn').removeClass('is-selected');
                $(this).addClass('is-selected');
                updateLedgerPaySummary();
                if (!isLedgerPaySplitMode()) {
                    rebuildLedgerPayHiddenInputs();
                }
            });

            $(document).on('change', '#ledger-pay-split-toggle', function () {
                setLedgerPaySplitMode($(this).is(':checked'));
            });

            $(document).on('click', '#ledger-add-pay-row', function () {
                addLedgerComposerPayment();
            });

            $(document).on('click', '#ledger-pay-splits-list .ledger-pay-split-chip-remove', function () {
                var index = $(this).closest('.ledger-pay-split-chip').data('index');
                window.LEDGER_PAY_SPLITS.splice(index, 1);
                syncLedgerPaidFromSplits();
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
