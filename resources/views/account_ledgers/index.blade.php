@extends('layouts.master')

@section('top')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css">
    <style>
        .acc-page .page-intro {
            margin: 4px 0 0;
            color: #777;
            font-size: 13px;
        }
        .acc-page .history-filters {
            padding: 12px;
            border-bottom: 1px solid #eee;
            background: #fafafa;
        }
        .acc-page .history-filters label {
            display: block;
            margin-bottom: 4px;
            font-size: 12px;
            font-weight: 600;
            color: #555;
        }
        .acc-page .history-filters .form-control {
            height: 34px;
        }
        .acc-page #acc-date-range {
            cursor: pointer;
            background: #fff;
        }
        .acc-page .history-filters .filter-actions {
            margin-top: 22px;
        }
        .acc-page .history-filters .filter-actions .btn {
            margin-right: 4px;
        }
        .daterangepicker {
            z-index: 9999 !important;
        }
        .acc-page .small-box {
            margin-bottom: 15px;
        }
        .acc-page .small-box h3 {
            font-size: 22px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .acc-page .small-box p {
            font-size: 13px;
        }
        .acc-page .small-box.is-active {
            outline: 3px solid #333;
            outline-offset: -3px;
        }
        .acc-page .acc-hero {
            border: 1px solid #ddd;
            background: #fff;
            padding: 14px 16px;
            margin-bottom: 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        .acc-page .acc-hero h4 {
            margin: 0 0 4px;
            font-size: 18px;
            font-weight: 700;
        }
        .acc-page .acc-hero .meta {
            color: #888;
            font-size: 12px;
        }
        .acc-page .acc-hero .balance-box {
            text-align: right;
        }
        .acc-page .acc-hero .balance-label {
            display: block;
            font-size: 11px;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .acc-page .acc-hero .balance-value {
            display: block;
            font-size: 22px;
            font-weight: 700;
            color: #00a65a;
            line-height: 1.2;
        }
        .acc-page .acc-hero .balance-value.is-neg {
            color: #dd4b39;
        }
        .acc-page .forms-row {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 14px;
        }
        .acc-page .form-panel {
            flex: 1 1 220px;
            border: 1px solid #ddd;
            background: #fff;
        }
        .acc-page .form-panel .fp-head {
            padding: 8px 12px;
            font-size: 13px;
            font-weight: 700;
            border-bottom: 1px solid #eee;
            background: #f9f9f9;
            color: #444;
        }
        .acc-page .form-panel .fp-body {
            padding: 12px;
        }
        .acc-page .form-panel .form-group {
            margin-bottom: 10px;
        }
        .acc-page .form-panel label {
            font-size: 12px;
            font-weight: 600;
            color: #555;
        }
        .acc-page .history-box {
            border: 1px solid #ddd;
            background: #fff;
        }
        .acc-page .history-box .hb-head {
            padding: 10px 12px;
            font-size: 13px;
            font-weight: 700;
            border-bottom: 1px solid #ddd;
            background: #f7f7f7;
        }
        .acc-page .type-pill {
            display: inline-block;
            padding: 2px 7px;
            font-size: 11px;
            font-weight: 600;
            border-radius: 2px;
            text-transform: uppercase;
            background: #eee;
            color: #555;
        }
        .acc-page .type-pill.type-opening { background: #ececec; color: #444; }
        .acc-page .type-pill.type-in { background: #e8f5e9; color: #2e7d32; }
        .acc-page .type-pill.type-out { background: #fdecea; color: #c62828; }
        .acc-page .amt-in { color: #2e7d32; font-weight: 600; }
        .acc-page .amt-out { color: #c62828; font-weight: 600; }
        .acc-page .empty-msg {
            text-align: center;
            padding: 28px 12px;
            color: #999;
        }
        .acc-page .alert {
            margin-bottom: 14px;
        }
        .acc-page .total-bar {
            margin: 0 0 16px;
            padding: 10px 14px;
            background: #f4f4f4;
            border: 1px solid #ddd;
            font-size: 13px;
            font-weight: 700;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .acc-page .row-actions {
            white-space: nowrap;
        }
        .acc-page .row-actions .btn {
            margin-right: 2px;
        }
    </style>
@endsection

@section('content')
    @php
        $totalAll = 0;
        foreach ($accounts as $a) {
            $totalAll += $a['balance'];
        }

        // Colors by method — same style as dashboard small-boxes
        $methodColors = [
            'cash' => 'bg-green',
            'easypaisa' => 'bg-purple',
            'jazzcash' => 'bg-yellow',
            'bank_account' => 'bg-aqua',
        ];
        $methodIcons = [
            'cash' => 'fa-money',
            'easypaisa' => 'fa-mobile',
            'jazzcash' => 'fa-mobile',
            'bank_account' => 'fa-university',
        ];
        // Rotate extras if many bank accounts so boxes stay distinct
        $bankColors = ['bg-aqua', 'bg-primary', 'bg-navy', 'bg-teal'];
        $bankIndex = 0;
    @endphp

    <div class="acc-page">
        <div class="box box-success">
            <div class="box-header with-border">
                <h3 class="box-title">Account Balances</h3>
                <p class="page-intro">
                    Click an account to open its history. Starting balance → money in from bills → money out when transferred.
                </p>
            </div>

            <div class="box-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <div class="row">
                    @foreach($accounts as $account)
                        @php
                            if ($account['method'] === 'bank_account') {
                                $bg = $bankColors[$bankIndex % count($bankColors)];
                                $bankIndex++;
                            } else {
                                $bg = $methodColors[$account['method']] ?? 'bg-gray';
                            }
                            $icon = $methodIcons[$account['method']] ?? 'fa-credit-card';
                            $isActive = (string) $selectedKey === (string) $account['key'];
                        @endphp
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="small-box {{ $bg }} {{ $isActive ? 'is-active' : '' }}">
                                <div class="inner">
                                    <h3>PKR {{ number_format($account['balance'], 0) }}</h3>
                                    <p>{{ $account['label'] }}</p>
                                </div>
                                <div class="icon">
                                    <i class="fa {{ $icon }}"></i>
                                </div>
                                <a href="{{ route('account-ledgers.index', ['account' => $account['key']]) }}"
                                   class="small-box-footer">
                                    {{ $isActive ? 'Selected' : 'Open history' }}
                                    <i class="fa fa-arrow-circle-right"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="total-bar">
                    <span>All accounts total</span>
                    <span>PKR {{ number_format($totalAll, 2) }}</span>
                </div>

                <div class="acc-hero">
                    <div>
                        <h4>{{ $selected['label'] }}</h4>
                        <div class="meta">{{ \App\Helpers\AccountLedgerHelper::methodLabel($selected['method']) }}</div>
                    </div>
                    <div class="balance-box">
                        <span class="balance-label">Current balance</span>
                        <span class="balance-value {{ $selected['balance'] < 0 ? 'is-neg' : '' }}">
                            PKR {{ number_format($selected['balance'], 2) }}
                        </span>
                    </div>
                </div>

                <div class="forms-row">
                    @if(!$selected['has_opening'])
                        <div class="form-panel">
                            <div class="fp-head">Starting balance</div>
                            <div class="fp-body">
                                <form method="post" action="{{ route('account-ledgers.opening') }}">
                                    {{ csrf_field() }}
                                    <input type="hidden" name="account" value="{{ $selectedKey }}">
                                    <div class="form-group">
                                        <label>Amount</label>
                                        <input type="number" step="0.01" min="0" name="amount" class="form-control" required placeholder="0.00">
                                    </div>
                                    <div class="form-group">
                                        <label>Date</label>
                                        <input type="date" name="transaction_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-sm btn-block">Save starting balance</button>
                                </form>
                            </div>
                        </div>
                    @endif

                    <div class="form-panel">
                        <div class="fp-head">Out — transfer to someone</div>
                        <div class="fp-body">
                            <form method="post" action="{{ route('account-ledgers.out') }}">
                                {{ csrf_field() }}
                                <input type="hidden" name="account" value="{{ $selectedKey }}">
                                <div class="form-group">
                                    <label>Amount</label>
                                    <input type="number" step="0.01" min="0.01" name="amount" class="form-control" required placeholder="0.00">
                                </div>
                                <div class="form-group">
                                    <label>Supplier <span class="text-muted">(optional)</span></label>
                                    <select name="supplier_id" class="form-control">
                                        <option value="">-- Not a supplier --</option>
                                        @foreach(($suppliers ?? []) as $id => $name)
                                            <option value="{{ $id }}">{{ $name }}</option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted">If selected, amount is also reduced from supplier ledger.</small>
                                </div>
                                <div class="form-group">
                                    <label>To whom</label>
                                    <input type="text" name="to_whom" class="form-control" placeholder="Name (or leave blank if supplier selected)">
                                </div>
                                <div class="form-group">
                                    <label>Date</label>
                                    <input type="date" name="transaction_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                                </div>
                                <div class="form-group">
                                    <label>Note <span class="text-muted">(optional)</span></label>
                                    <input type="text" name="description" class="form-control" placeholder="Optional note">
                                </div>
                                <button type="submit" class="btn btn-danger btn-sm btn-block">Save out</button>
                            </form>
                        </div>
                    </div>

                    <div class="form-panel">
                        <div class="fp-head">Manual in</div>
                        <div class="fp-body">
                            <form method="post" action="{{ route('account-ledgers.in') }}">
                                {{ csrf_field() }}
                                <input type="hidden" name="account" value="{{ $selectedKey }}">
                                <div class="form-group">
                                    <label>Amount</label>
                                    <input type="number" step="0.01" min="0.01" name="amount" class="form-control" required placeholder="0.00">
                                </div>
                                <div class="form-group">
                                    <label>Date</label>
                                    <input type="date" name="transaction_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                                </div>
                                <div class="form-group">
                                    <label>Note <span class="text-muted">(optional)</span></label>
                                    <input type="text" name="description" class="form-control" placeholder="Optional note">
                                </div>
                                <button type="submit" class="btn btn-success btn-sm btn-block">Save in</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="history-box">
                    <div class="hb-head">History — {{ $selected['label'] }} <small class="text-muted">(newest first)</small></div>

                    <div class="history-filters">
                        <form method="GET" action="{{ route('account-ledgers.index') }}" id="acc-history-filter">
                            <input type="hidden" name="account" value="{{ $selectedKey }}">
                            <input type="hidden" name="date_from" id="acc-date-from" value="{{ $dateFrom }}">
                            <input type="hidden" name="date_to" id="acc-date-to" value="{{ $dateTo }}">

                            <div class="row">
                                <div class="col-md-4 col-sm-6">
                                    <div class="form-group" style="margin-bottom:8px;">
                                        <label for="acc-date-range">Month / Date range</label>
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                            <input type="text" id="acc-date-range" class="form-control" readonly
                                                   placeholder="Select month or range"
                                                   value="{{ ($dateFrom && $dateTo) ? date('m/d/Y', strtotime($dateFrom)) . ' - ' . date('m/d/Y', strtotime($dateTo)) : '' }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <div class="form-group" style="margin-bottom:8px;">
                                        <label for="acc-name">Name</label>
                                        <input type="text" name="name" id="acc-name" class="form-control"
                                               value="{{ $name }}" placeholder="Name / note">
                                    </div>
                                </div>
                                <div class="col-md-5 col-sm-12">
                                    <div class="filter-actions">
                                        <button type="submit" class="btn btn-primary btn-sm">
                                            <i class="fa fa-filter"></i> Filter
                                        </button>
                                        <a href="{{ route('account-ledgers.index', ['account' => $selectedKey]) }}"
                                           class="btn btn-default btn-sm">Clear</a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped" style="margin:0;">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th class="text-right">In</th>
                                    <th class="text-right">Out</th>
                                    <th class="text-right">Balance</th>
                                    <th class="text-center" style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($history as $row)
                                    @php
                                        $partyName = !empty($row->from_whom) ? $row->from_whom : ($row->to_whom ?: null);
                                    @endphp
                                    <tr>
                                        <td>{{ $row->transaction_date }}</td>
                                        <td>
                                            <span class="type-pill type-{{ $row->type }}">{{ $row->type }}</span>
                                        </td>
                                        <td>{{ $partyName ?: '—' }}</td>
                                        <td>
                                            {{ $row->description ?: '—' }}
                                            @if($row->reference)
                                                <small class="text-muted">· {{ $row->reference }}</small>
                                            @endif
                                        </td>
                                        <td class="text-right">
                                            @if($row->type !== 'out')
                                                <span class="amt-in">{{ number_format($row->amount, 2) }}</span>
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td class="text-right">
                                            @if($row->type === 'out')
                                                <span class="amt-out">{{ number_format($row->amount, 2) }}</span>
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td class="text-right"><strong>{{ number_format($row->balance_after, 2) }}</strong></td>
                                        <td class="text-center row-actions">
                                            <button type="button"
                                                    class="btn btn-xs btn-primary btn-edit-entry"
                                                    data-id="{{ $row->id }}"
                                                    data-type="{{ $row->type }}"
                                                    data-amount="{{ $row->amount }}"
                                                    data-to-whom="{{ $row->to_whom }}"
                                                    data-description="{{ $row->description }}"
                                                    data-date="{{ $row->transaction_date }}"
                                                    title="Edit">
                                                <i class="fa fa-pencil"></i>
                                            </button>
                                            <form method="post"
                                                  action="{{ route('account-ledgers.destroy', $row->id) }}"
                                                  style="display:inline;"
                                                  onsubmit="return confirm('Delete this entry? Balances will recalculate.');">
                                                {{ csrf_field() }}
                                                {{ method_field('DELETE') }}
                                                <input type="hidden" name="account" value="{{ $selectedKey }}">
                                                <button type="submit" class="btn btn-xs btn-danger" title="Delete">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="empty-msg">
                                            @if($dateFrom || $dateTo || $name)
                                                No entries match these filters.
                                            @else
                                                No entries yet. Set a starting balance to begin.
                                            @endif
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Edit entry modal --}}
    <div class="modal fade" id="editEntryModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form method="post" id="edit-entry-form" action="">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}
                    <input type="hidden" name="account" value="{{ $selectedKey }}">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title">Edit entry <small id="edit-entry-type" class="text-muted"></small></h4>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Amount</label>
                            <input type="number" step="0.01" min="0" name="amount" id="edit-amount" class="form-control" required>
                        </div>
                        <div class="form-group" id="edit-to-whom-wrap">
                            <label>To whom</label>
                            <input type="text" name="to_whom" id="edit-to-whom" class="form-control" maxlength="150">
                        </div>
                        <div class="form-group">
                            <label>Date</label>
                            <input type="date" name="transaction_date" id="edit-date" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Note <span class="text-muted">(optional)</span></label>
                            <input type="text" name="description" id="edit-description" class="form-control" maxlength="255">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('bot')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <script>
        $(function () {
            var dateFrom = '{{ $dateFrom }}';
            var dateTo = '{{ $dateTo }}';
            var start = dateFrom ? moment(dateFrom) : moment().startOf('month');
            var end = dateTo ? moment(dateTo) : moment().endOf('month');

            $('#acc-date-range').daterangepicker({
                startDate: start,
                endDate: end,
                autoUpdateInput: !!dateFrom,
                alwaysShowCalendars: true,
                showDropdowns: true,
                opens: 'left',
                drops: 'auto',
                parentEl: 'body',
                ranges: {
                    'This Month': [moment().startOf('month'), moment().endOf('month')],
                    'Last Month': [
                        moment().subtract(1, 'month').startOf('month'),
                        moment().subtract(1, 'month').endOf('month')
                    ],
                    'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                    'Today': [moment(), moment()]
                },
                locale: {
                    format: 'MM/DD/YYYY',
                    cancelLabel: 'Clear'
                }
            });

            $('#acc-date-range').on('apply.daterangepicker', function (e, picker) {
                $(this).val(picker.startDate.format('MM/DD/YYYY') + ' - ' + picker.endDate.format('MM/DD/YYYY'));
                $('#acc-date-from').val(picker.startDate.format('YYYY-MM-DD'));
                $('#acc-date-to').val(picker.endDate.format('YYYY-MM-DD'));
                $('#acc-history-filter').submit();
            });

            $('#acc-date-range').on('cancel.daterangepicker', function () {
                $(this).val('');
                $('#acc-date-from').val('');
                $('#acc-date-to').val('');
                $('#acc-history-filter').submit();
            });

            var updateUrlBase = "{{ url('account-ledgers') }}";

            $(document).on('click', '.btn-edit-entry', function () {
                var btn = $(this);
                var type = btn.data('type');
                var id = btn.data('id');

                $('#edit-entry-form').attr('action', updateUrlBase + '/' + id);
                $('#edit-entry-type').text('(' + type + ')');
                $('#edit-amount').val(btn.data('amount'));
                $('#edit-to-whom').val(btn.data('to-whom') || '');
                $('#edit-description').val(btn.data('description') || '');
                $('#edit-date').val(btn.data('date'));

                if (type === 'out') {
                    $('#edit-to-whom-wrap').show();
                    $('#edit-to-whom').prop('required', true);
                    $('#edit-amount').attr('min', '0.01');
                } else {
                    $('#edit-to-whom-wrap').hide();
                    $('#edit-to-whom').prop('required', false);
                    $('#edit-amount').attr('min', type === 'opening' ? '0' : '0.01');
                }

                $('#editEntryModal').modal('show');
            });
        });
    </script>
@endsection
