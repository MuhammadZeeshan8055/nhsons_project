@extends('layouts.master')

@section('top')
    <link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css') }}">
    <style>
        .pay-received-page .filter-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: flex-end;
            margin-bottom: 16px;
        }
        .pay-received-page .filter-group {
            min-width: 140px;
        }
        .pay-received-page .filter-group.filter-salesperson {
            min-width: 200px;
        }
        .pay-received-page .filter-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 4px;
            color: #555;
        }
        .pay-received-page .quick-btns {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .pay-received-page .quick-btns .btn.is-active {
            background: #00a65a;
            border-color: #008d4c;
            color: #fff;
        }
        .pay-received-page .summary-total {
            font-size: 18px;
            font-weight: 700;
            margin: 0;
        }
        .pay-received-page .empty-msg {
            text-align: center;
            padding: 28px 12px;
            color: #888;
        }
        .pay-received-page .status-pill {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .pay-received-page .status-pending { background: #f39c12; color: #fff; }
        .pay-received-page .status-approved { background: #00a65a; color: #fff; }
        .pay-received-page .status-ledger { background: #3c8dbc; color: #fff; }
        @media (max-width: 767px) {
            .pay-received-page .filter-group {
                width: 100%;
            }
            .pay-received-page .quick-btns .btn {
                flex: 1;
            }
        }
    </style>
@endsection

@section('content')
    <div class="pay-received-page">
        <div class="box box-success">
            <div class="box-header with-border">
                <h3 class="box-title">Payment Received</h3>
                <!-- <p class="help-block" style="margin:6px 0 0;">
                    Totals by Cash / EasyPaisa / JazzCash / Bank account.
                    Includes <strong>sale orders</strong> (pending + approved) and <strong>standalone ledger payments</strong> (no bill number) with amount paid &gt; 0.
                    Choose a salesperson to see only their linked cash and account amounts.
                </p> -->
            </div>
            <div class="box-body">
                <form method="get" action="{{ route('payment-received.index') }}" id="payment-received-form">
                    <input type="hidden" name="period" id="period" value="{{ $period }}">

                    <div class="filter-bar">
                        <div class="filter-group">
                            <label>Quick date</label>
                            <div class="quick-btns">
                                <button type="button" class="btn btn-default {{ $period === 'today' ? 'is-active' : '' }}" data-period="today">Today</button>
                                <button type="button" class="btn btn-default {{ $period === 'yesterday' ? 'is-active' : '' }}" data-period="yesterday">Yesterday</button>
                            </div>
                        </div>

                        <div class="filter-group">
                            <label>From</label>
                            <input type="text" name="from" id="from" class="form-control datepicker" value="{{ $period === 'custom' ? $dateFrom : '' }}" autocomplete="off" placeholder="yyyy-mm-dd">
                        </div>

                        <div class="filter-group">
                            <label>To</label>
                            <input type="text" name="to" id="to" class="form-control datepicker" value="{{ $period === 'custom' ? $dateTo : '' }}" autocomplete="off" placeholder="yyyy-mm-dd">
                        </div>

                        <div class="filter-group">
                            <label>Method</label>
                            <select name="method" id="method" class="form-control">
                                @foreach($methods as $value => $label)
                                    <option value="{{ $value }}" {{ (string)$method === (string)$value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="filter-group filter-salesperson">
                            <label>Salesperson</label>
                            <select name="salesperson_id" id="salesperson_id" class="form-control">
                                <option value="">All salespersons</option>
                                @foreach($salespersons as $id => $name)
                                    <option value="{{ $id }}" {{ (string)$salespersonId === (string)$id ? 'selected' : '' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="filter-group">
                            <label>&nbsp;</label>
                            <button type="submit" class="btn btn-primary" id="apply-custom">Apply</button>
                        </div>
                    </div>
                </form>

                <p style="margin-bottom:12px;color:#666;">
                    Date range: <strong>{{ $dateFrom }}</strong>
                    @if($dateFrom !== $dateTo)
                        to <strong>{{ $dateTo }}</strong>
                    @endif
                    @if($selectedSalespersonName)
                        · Salesperson: <strong>{{ $selectedSalespersonName }}</strong>
                    @endif
                </p>

                <h4 style="margin-top:0;">
                    Summary by account
                    @if($selectedSalespersonName)
                        <small style="font-weight:400;color:#666;">for {{ $selectedSalespersonName }}</small>
                    @endif
                </h4>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Method</th>
                                <th>Account</th>
                                <th class="text-center">Orders</th>
                                <th class="text-right">Total Received</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($summary as $row)
                                <tr>
                                    <td>{{ $row['method_label'] }}</td>
                                    <td>{{ $row['account_label'] }}</td>
                                    <td class="text-center">{{ $row['orders_count'] }}</td>
                                    <td class="text-right">PKR {{ number_format($row['total_received'], 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="empty-msg">No payments found for this filter.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if(count($summary))
                            <tfoot>
                                <tr>
                                    <th colspan="3" class="text-right">Grand Total</th>
                                    <th class="text-right summary-total">PKR {{ number_format($grandTotal, 2) }}</th>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>

                <hr>

                <h4>
                    Payment details
                    @if($selectedSalespersonName)
                        <small style="font-weight:400;color:#666;">for {{ $selectedSalespersonName }}</small>
                    @endif
                </h4>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-striped">
                        <thead>
                            <tr>
                                <th>Bill #</th>
                                <th>Date</th>
                                <th>Customer</th>
                                <th>Salesperson</th>
                                <th>Method / Account</th>
                                <th>Status</th>
                                <th class="text-right">Paid</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($details as $row)
                                <tr>
                                    <td>{{ $row['bill_number'] }}</td>
                                    <td>{{ $row['tanggal'] }}</td>
                                    <td>{{ $row['customer'] }}</td>
                                    <td>{{ $row['salesperson'] ?: '—' }}</td>
                                    <td>
                                        @if($row['method_label'] === 'Cash' && $row['account_label'] === 'Cash')
                                            Cash
                                        @else
                                            {{ $row['method_label'] }} → {{ $row['account_label'] }}
                                        @endif
                                    </td>
                                    <td>
                                        <span class="status-pill status-{{ $row['status'] }}">{{ $row['status'] }}</span>
                                    </td>
                                    <td class="text-right">PKR {{ number_format($row['total_paid'], 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="empty-msg">No order details for this filter.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('bot')
    <script src="{{ asset('assets/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js') }}"></script>
    <script>
        $(function () {
            $('.datepicker').datepicker({
                autoclose: true,
                format: 'yyyy-mm-dd',
                todayHighlight: true
            });

            $('.quick-btns [data-period]').on('click', function () {
                var period = $(this).data('period');
                $('#period').val(period);
                $('#from').val('');
                $('#to').val('');
                $('#payment-received-form').submit();
            });

            $('#apply-custom').on('click', function (e) {
                var from = $('#from').val();
                var to = $('#to').val();
                if (from || to) {
                    e.preventDefault();
                    if (!from || !to) {
                        alert('Please select both From and To dates.');
                        return;
                    }
                    $('#period').val('custom');
                    $('#payment-received-form').submit();
                }
            });

            $('#method, #salesperson_id').on('change', function () {
                $('#payment-received-form').submit();
            });
        });
    </script>
@endsection
