@extends('layouts.master')

@section('content')
<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title">Supplier Ledger</h3>
    </div>
    <div class="box-body">

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form method="GET" action="{{ route('supplier-ledgers.index') }}" class="form-inline" style="margin-bottom: 20px;">
            <div class="form-group" style="margin-right: 10px;">
                <label>Supplier &nbsp;</label>
                <select name="supplier_id" class="form-control" required onchange="this.form.submit()">
                    <option value="">-- Choose Supplier --</option>
                    @foreach($suppliers as $id => $name)
                        <option value="{{ $id }}" {{ (string)$supplierId === (string)$id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="margin-right: 10px;">
                <label>From &nbsp;</label>
                <input type="date" name="date_from" class="form-control" value="{{ $dateFrom }}">
            </div>
            <div class="form-group" style="margin-right: 10px;">
                <label>To &nbsp;</label>
                <input type="date" name="date_to" class="form-control" value="{{ $dateTo }}">
            </div>
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
        </form>

        @if($supplierId)
            <div class="row" style="margin-bottom: 20px;">
                <div class="col-md-4">
                    <div class="info-box bg-yellow">
                        <span class="info-box-icon"><i class="fa fa-money"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Remaining to Pay</span>
                            <span class="info-box-number">PKR {{ number_format($due, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row" style="margin-bottom: 25px;">
                <div class="col-md-5">
                    <div class="box box-warning box-solid">
                        <div class="box-header with-border">
                            <h3 class="box-title">Opening Balance</h3>
                        </div>
                        <div class="box-body">
                            <p class="text-muted">Amount already owed to this supplier.</p>
                            <form method="post" action="{{ route('supplier-ledgers.opening') }}">
                                {{ csrf_field() }}
                                <input type="hidden" name="supplier_id" value="{{ $supplierId }}">
                                <div class="form-group">
                                    <label>Amount</label>
                                    <input type="number" step="0.01" min="0.01" name="amount" class="form-control" required placeholder="0.00">
                                </div>
                                <div class="form-group">
                                    <label>Date</label>
                                    <input type="date" name="transaction_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                                </div>
                                <button type="submit" class="btn btn-warning btn-sm">Save Opening Balance</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-5">
                    <div class="box box-success box-solid">
                        <div class="box-header with-border">
                            <h3 class="box-title">Pay Supplier</h3>
                        </div>
                        <div class="box-body">
                            <p class="text-muted">Pays supplier and deducts from selected bank/cash.</p>
                            <form method="post" action="{{ route('supplier-ledgers.payment') }}">
                                {{ csrf_field() }}
                                <input type="hidden" name="supplier_id" value="{{ $supplierId }}">
                                <div class="form-group">
                                    <label>Amount</label>
                                    <input type="number" step="0.01" min="0.01" name="amount" class="form-control" required placeholder="0.00">
                                </div>
                                <div class="form-group">
                                    <label>Pay From</label>
                                    <select name="account" class="form-control" required>
                                        @foreach($accounts as $acc)
                                            <option value="{{ $acc['key'] }}">{{ $acc['label'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Date</label>
                                    <input type="date" name="transaction_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                                </div>
                                <div class="form-group">
                                    <label>Note <span class="text-muted">(optional)</span></label>
                                    <input type="text" name="description" class="form-control" placeholder="Optional note">
                                </div>
                                <button type="submit" class="btn btn-success btn-sm">Save Payment</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Bill #</th>
                            <th>Description</th>
                            <th>Paid From</th>
                            <th class="text-right">Bill Amount</th>
                            <th class="text-right">Paid</th>
                            <th class="text-right">Remaining</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($entries as $row)
                            <tr>
                                <td>{{ $row->transaction_date }}</td>
                                <td>{{ $row->bill_number ?: '-' }}</td>
                                <td>{{ $row->description }}</td>
                                <td>
                                    @if($row->amount_paid > 0)
                                        {{ $row->paymentAccount ? $row->paymentAccount->displayLabel() : 'Cash' }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="text-right">{{ number_format($row->bill_amount, 2) }}</td>
                                <td class="text-right">{{ number_format($row->amount_paid, 2) }}</td>
                                <td class="text-right" style="font-weight:700; color: {{ $row->remaining > 0 ? '#c0392b' : '#27ae60' }};">
                                    {{ number_format($row->remaining, 2) }}
                                </td>
                                <td>
                                    <form method="post" action="{{ route('supplier-ledgers.destroy', $row->id) }}" onsubmit="return confirm('Delete this entry?');" style="display:inline;">
                                        {{ csrf_field() }}
                                        {{ method_field('DELETE') }}
                                        <button type="submit" class="btn btn-danger btn-xs"><i class="fa fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted">No entries yet for this supplier.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted">Select a supplier to view opening balance, payments, and remaining amount.</p>
        @endif
    </div>
</div>
@endsection
