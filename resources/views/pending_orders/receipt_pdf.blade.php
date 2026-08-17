<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Receipt {{ $order->bill_number }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #000;
            margin: 0;
            padding: 8px;
        }
        .center { text-align: center; }
        .tag { font-size: 10px; color: #000; font-weight: bold; margin-bottom: 6px; }
        .logo { max-width: 100px; max-height: 100px; }
        .line { border-top: 1px dashed #333; margin: 8px 0; }
        table.meta { width: 100%; margin-bottom: 4px; }
        table.meta td { padding: 2px 0; vertical-align: top; }
        table.meta td.r { text-align: right; }
        table.items { width: 100%; border-collapse: collapse; }
        table.items th {
            text-align: left;
            font-size: 10px;
            padding: 0 2px 4px;
            border-bottom: 1px dashed #333;
        }
        table.items th.num,
        table.items td.num { text-align: right; white-space: nowrap; }
        table.items th.price,
        table.items td.price { padding-right: 10px; }
        table.items td {
            padding: 5px 2px;
            vertical-align: top;
            border-bottom: 1px dotted #999;
        }
        .item-name { font-weight: bold; font-size: 11px; line-height: 1.25; }
        .item-name-long { font-size: 9px; line-height: 1.2; }
        table.totals { width: 100%; margin-top: 4px; }
        table.totals td { padding: 2px 0; }
        table.totals td.r { text-align: right; }
        .grand { font-size: 13px; font-weight: bold; }
        .pay { font-size: 10px; margin-top: 4px; }
        .thanks { text-align: center; font-size: 10px; margin-top: 8px; }
        .dev-note {
            text-align: center;
            font-size: 8px;
            margin-top: 10px;
            line-height: 1.4;
            color: #333;
        }
    </style>
</head>
<body>
@php
    $customer = $order->customer;
    $money = function ($n) {
        return \App\Helpers\ReceiptHelper::money($n);
    };
    $date = \App\Helpers\ReceiptHelper::date($order->tanggal);
@endphp

<div class="center">
    @if(file_exists(public_path('assets/img/nh_logo.png')))
        <img class="logo" src="{{ public_path('assets/img/nh_logo.png') }}" alt="NH & Sons">
    @endif
    <div class="tag">Sale Receipt</div>
</div>

<div class="line"></div>

<table class="meta">
    <tr><td>Bill #</td><td class="r">{{ $order->bill_number }}</td></tr>
    <tr><td>Date</td><td class="r">{{ $date }}</td></tr>
    <tr><td>Customer</td><td class="r">{{ $customer ? $customer->nama : '—' }}</td></tr>
    @if($customer && $customer->telepon)
        <tr><td>Phone</td><td class="r">{{ $customer->telepon }}</td></tr>
    @endif
    <tr><td>Salesperson</td><td class="r">{{ $order->user ? $order->user->name : '—' }}</td></tr>
</table>

<div class="line"></div>

<table class="items">
    <thead>
        <tr>
            <th width="40%">Item</th>
            <th class="num" width="12%">Qty</th>
            <th class="num price" width="22%">Price</th>
            <th class="num" width="26%">Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($order->items as $item)
            @php
                $name = $item->product ? $item->product->nama : 'Product';
                $isLong = mb_strlen($name) > 16;
            @endphp
            <tr>
                <td class="item-name {{ $isLong ? 'item-name-long' : '' }}">{{ $name }}</td>
                <td class="num">{{ $item->qty }}</td>
                <td class="num price">{{ $money($item->price) }}</td>
                <td class="num">{{ $money($item->total) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="line"></div>

<table class="totals">
    <tr><td>Paid</td><td class="r">PKR {{ $money($order->total_paid) }}</td></tr>
    <tr><td>Balance</td><td class="r">PKR {{ $money($balance) }}</td></tr>
    <tr class="grand"><td>TOTAL</td><td class="r">PKR {{ $money($order->grand_total) }}</td></tr>
</table>

@if($paymentText !== '')
    <div class="line"></div>
    <div class="pay"><strong>Payment:</strong> {{ $paymentText }}</div>
@endif

<div class="line"></div>
<div class="thanks">
    Thank you for shopping with us!<br>
    NH &amp; Sons
</div>
<div class="dev-note">
    @foreach(\App\Helpers\ReceiptHelper::developerCredit() as $label => $value)
        {{ $label }}: <strong>{{ $value }}</strong>@if(!$loop->last)<br>@endif
    @endforeach
</div>
</body>
</html>
