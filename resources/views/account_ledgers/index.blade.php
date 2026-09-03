@extends('layouts.master')

@section('top')
    <style>
        .acc-page .page-intro {
            margin: 4px 0 0;
            color: #777;
            font-size: 13px;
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
                                    <label>To whom</label>
                                    <input type="text" name="to_whom" class="form-control" placeholder="Name" required>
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
                    <div class="hb-head">History — {{ $selected['label'] }}</div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped" style="margin:0;">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>To whom</th>
                                    <th>Description</th>
                                    <th class="text-right">In</th>
                                    <th class="text-right">Out</th>
                                    <th class="text-right">Balance</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($history as $row)
                                    <tr>
                                        <td>{{ $row->transaction_date }}</td>
                                        <td>
                                            <span class="type-pill type-{{ $row->type }}">{{ $row->type }}</span>
                                        </td>
                                        <td>{{ $row->to_whom ?: '—' }}</td>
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
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="empty-msg">
                                            No entries yet. Set a starting balance to begin.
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
@endsection
