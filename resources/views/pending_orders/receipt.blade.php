<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Receipt - {{ $order->bill_number }}</title>
    <link rel="stylesheet" href="{{ asset('assets/bower_components/font-awesome/css/font-awesome.min.css') }}">
    <style>
        /*
         * ============================================
         * EASY SETTINGS — change these numbers only
         * ============================================
         */
        :root {
            --receipt-width: 80mm;
            --logo-height: 110px;   /* logo display height */
            --logo-width: 95px;    /* logo display width  */
            --font-size: 11px;
            --item-long-size: 9px;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: #e8e8e8;
            font-family: "Courier New", Courier, monospace;
            color: #000;
            padding: 16px 12px 90px;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        /* Toolbar icons */
        .toolbar {
            position: fixed;
            left: 0; right: 0; bottom: 0;
            z-index: 20;
            display: flex;
            gap: 10px;
            justify-content: center;
            padding: 10px;
            background: #fff;
            border-top: 1px solid #ddd;
        }
        .toolbar button,
        .toolbar a {
            border: 0;
            border-radius: 50%;
            width: 44px;
            height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            cursor: pointer;
            text-decoration: none;
            color: #fff;
            box-shadow: 0 1px 4px rgba(0,0,0,.15);
        }
        .btn-print { background: #222; }
        .btn-download { background: #f39c12; }
        .btn-whatsapp { background: #25D366; }
        .btn-close { background: #6c757d; }

        .receipt {
            width: var(--receipt-width);
            max-width: 100%;
            margin: 0 auto;
            background: #fff;
            padding: 8px 10px 14px;
            box-shadow: 0 2px 12px rgba(0,0,0,.12);
        }

        .center { text-align: center; }
        .muted { color: #000; }

        /* Logo size — change --logo-height / --logo-width above */
        .logo {
            display: block;
            margin: 0 auto 2px;
            width: var(--logo-width);
            height: var(--logo-height);
            object-fit: contain;
        }

        .tagline {
            font-size: 10px;
            color: #000;
            margin-bottom: 2px;
            font-weight: 700;
        }

        .divider {
            border: 0;
            border-top: 1px dashed #333;
            margin: 8px 0;
        }

        .meta { font-size: var(--font-size); line-height: 1.45; }
        .meta .row { display: flex; justify-content: space-between; gap: 8px; }
        .meta .value { text-align: right; word-break: break-word; }

        .items {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            font-size: var(--font-size);
        }
        .items th {
            font-size: 10px;
            font-weight: 700;
            padding: 0 0 4px;
            border: 0;
            border-bottom: 1px dashed #333;
        }
        .items td {
            padding: 5px 0;
            vertical-align: top;
            border: 0;
        }
        .items .col-item { width: 40%; text-align: left; }
        .items .col-qty   { width: 12%; text-align: right; padding-right: 4px; white-space: nowrap; }
        .items .col-price { width: 22%; text-align: right; padding-right: 8px; white-space: nowrap; }
        .items .col-total { width: 26%; text-align: right; white-space: nowrap; }

        .item-name {
            display: block;
            font-weight: 700;
            font-size: var(--font-size);
            line-height: 1.25;
            padding-right: 6px;
            word-break: break-word;
        }
        .item-name.is-long {
            font-size: var(--item-long-size);
            line-height: 1.2;
        }

        .totals { font-size: var(--font-size); line-height: 1.5; }
        .totals .row { display: flex; justify-content: space-between; gap: 8px; }
        .totals .grand { font-size: 13px; font-weight: 700; margin-top: 2px; }

        .payment-block { font-size: 10px; line-height: 1.4; }

        .status-pill {
            display: inline-block;
            margin-top: 4px;
            padding: 2px 6px;
            border: 1px solid #333;
            font-size: 10px;
            text-transform: uppercase;
        }

        .footer-note { font-size: 10px; margin-top: 4px; line-height: 1.4; }
        .dev-note {
            font-size: 8px;
            margin-top: 10px;
            line-height: 1.4;
            color: #333;
            letter-spacing: 0.2px;
        }

        @media print {
            @page { size: 80mm auto; margin: 0; }

            html, body {
                width: 80mm !important;
                margin: 0 !important;
                padding: 0 !important;
                background: #fff !important;
                color: #000 !important;
            }

            .toolbar { display: none !important; }

            .receipt {
                width: 76mm !important;
                max-width: 76mm !important;
                margin: 0 !important;
                padding: 2mm !important;
                box-shadow: none !important;
            }

            .logo {
                width: 85px !important;
                height: 85px !important;
            }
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

<div class="toolbar">
    <button type="button" class="btn-print" onclick="window.print()" title="Print"><i class="fa fa-print"></i></button>
    <a class="btn-download" href="{{ $downloadUrl }}" title="Download PDF"><i class="fa fa-download"></i></a>
    <a class="btn-whatsapp" href="{{ $whatsappUrl }}" target="_blank" rel="noopener" title="WhatsApp"><i class="fa fa-whatsapp"></i></a>
    <button type="button" class="btn-close" onclick="window.close()" title="Close"><i class="fa fa-times"></i></button>
</div>

{{-- ===== RECEIPT BODY ===== --}}
<div class="receipt" id="receipt">
    <div class="center">
        <img class="logo" src="{{ asset('assets/img/nh_logo.png') }}" alt="NH & Sons">
        <div class="tagline">Sale Receipt</div>
    </div>

    <hr class="divider">

    <div class="meta">
        <div class="row"><span>Bill #</span><span class="value">{{ $order->bill_number }}</span></div>
        <div class="row"><span>Date</span><span class="value">{{ $date }}</span></div>
        <div class="row"><span>Customer</span><span class="value">{{ $customer ? $customer->nama : '—' }}</span></div>
        @if($customer && $customer->telepon)
            <div class="row"><span>Phone</span><span class="value">{{ $customer->telepon }}</span></div>
        @endif
        @if($customer && $customer->alamat)
            <div class="row"><span>Address</span><span class="value">{{ $customer->alamat }}</span></div>
        @endif
        <div class="row"><span>Salesperson</span><span class="value">{{ $order->user ? $order->user->name : '—' }}</span></div>
    </div>

    <hr class="divider">

    <table class="items">
        <colgroup>
            <col class="col-item">
            <col class="col-qty">
            <col class="col-price">
            <col class="col-total">
        </colgroup>
        <thead>
            <tr>
                <th class="col-item">Item</th>
                <th class="col-qty">Qty</th>
                <th class="col-price">Price</th>
                <th class="col-total">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($order->items as $item)
                @php
                    $productName = $item->product ? $item->product->nama : 'Product';
                    $isLong = mb_strlen($productName) > 16;
                @endphp
                <tr>
                    <td class="col-item">
                        <span class="item-name {{ $isLong ? 'is-long' : '' }}">{{ $productName }}</span>
                    </td>
                    <td class="col-qty">{{ $item->qty }}</td>
                    <td class="col-price">{{ $money($item->price) }}</td>
                    <td class="col-total">{{ $money($item->total) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="center muted">No items</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <hr class="divider">

    <div class="totals">
        <div class="row"><span>Paid</span><span>PKR {{ $money($order->total_paid) }}</span></div>
        <div class="row"><span>Balance</span><span>PKR {{ $money($balance) }}</span></div>
        <div class="row grand"><span>TOTAL</span><span>PKR {{ $money($order->grand_total) }}</span></div>
    </div>

    @if($paymentText !== '')
        <hr class="divider">
        <div class="payment-block">
            <strong>Payment</strong>
            <div style="margin-top:2px;">{{ $paymentText }}</div>
        </div>
    @endif

    <hr class="divider">

    <div class="center">
        <div class="status-pill">{{ strtoupper($order->status) }}</div>
        <div class="footer-note">Thank you for shopping with us!</div>
        <div class="dev-note">
            @foreach(\App\Helpers\ReceiptHelper::developerCredit() as $label => $value)
                {{ $label }}: <strong>{{ $value }}</strong>@if(!$loop->last)<br>@endif
            @endforeach
        </div>
    </div>
</div>

</body>
</html>
