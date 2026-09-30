@extends('layouts.master')
<style>
    .mt-3{
         margin-top: 3%;
    }
    .date_inputs {
        display: flex;
        gap: 20px;
        align-items: center;
    }
    
    /* Compact print-friendly styles */
    .salesperson-card {
        margin-bottom: 15px;
        background: white;
        border: 1px solid #ddd;
        page-break-inside: avoid;
    }
    .salesperson-header {
        background: #3c8dbc;
        color: white;
        padding: 6px 10px;
        font-size: 13px;
        font-weight: bold;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .salesperson-body {
        padding: 8px;
    }
    
    /* Excel-like table styling */
    .bill-flex-row {
        display: table;
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 0;
        font-size: 11px;
        line-height: 1.3;
    }
    
    .bill-info {
        display: table-cell;
        width: 90px;
        padding: 3px 6px;
        border: 1px solid #ddd;
        background: #f9f9f9;
        font-weight: 600;
        vertical-align: top;
        font-size: 13px;
    }
    
    .bill-products {
        display: table-cell;
        padding: 0;
        border: 1px solid #ddd;
        border-left: none;
        vertical-align: top;
    }
    
    .product-item {
        padding: 3px 6px;
        margin: 0;
        border-bottom: 1px solid #eee;
        background: white;
        font-size: 13px;
        line-height: 1.4;
    }
    
    .product-item:last-child {
        border-bottom: none;
    }
    
    .product-item hr {
        display: none;
    }
    
    .product-name {
        font-weight: 500;
        color: #333;
        display: inline-block;
        min-width: 150px;
        font-size: 13px;
    }
    .product-calc {
        color: #666;
        display: inline-block;
        font-size: 13px;
    }
    .product-calc strong {
        color: #000;
        font-weight: 700;
    }
    .profit {
        font-weight: 600;
        margin-left: 8px;
        font-size: 13px;
    }
    .profit-positive {
        color: #00a65a;
    }
    span.sp-total-profit.profit-positive {
        color: white;
    }
    .profit-negative {
        color: #dd4b39;
    }
    
    .salesperson-footer {
        background: #00a65a;
        color: white;
        padding: 6px 10px;
        font-size: 12px;
        font-weight: bold;
        display: flex;
        align-items: center;
        justify-content: space-around;
        gap: 30px;
    }
    
    .no-data {
        text-align: center;
        padding: 40px;
        color: #999;
        font-size: 16px;
    }
    .loading-spinner {
        text-align: center;
        padding: 50px;
    }
    .btn-success {
        float: right;
    }
    
    .due-receive {
        display: flex;
        align-items: center;
        gap: 50px;
    }

    /* Simplified Due Section */
    /* === Due & Receive Sections (Excel style unified with salesperson-card) === */
    .due-receive {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        margin-top: 20px;
    }

    .due-adjust-col,
    .rec-other {
        flex: 1 1 0;
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .due-amounts-section,
    .receive-amounts-section,
    .discount-amounts-section,
    .return-amounts-section {
        background: white;
        border: 1px solid #ddd;
        font-size: 12px;
        line-height: 1.4;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
    }
    
    /* Section headers (colored like salesperson headers) */
    .due-amounts-header {
        background: #dd4b39;
        color: white;
        padding: 6px 10px;
        font-size: 13px;
        font-weight: bold;
        border-bottom: 1px solid #c43b2d;
    }
    
    .receive-amounts-header {
        background: #00a65a;
        color: white;
        padding: 6px 10px;
        font-size: 13px;
        font-weight: bold;
        border-bottom: 1px solid #008a4d;
    }

    .discount-amounts-header {
        background: #00c0ef;
        color: white;
        padding: 6px 10px;
        font-size: 13px;
        font-weight: bold;
        border-bottom: 1px solid #00a7d0;
    }

    .return-amounts-header {
        background: #605ca8;
        color: white;
        padding: 6px 10px;
        font-size: 13px;
        font-weight: bold;
        border-bottom: 1px solid #4f4a93;
    }

    .discount-amount {
        color: #00a7d0;
        font-weight: 600;
    }

    .return-amount {
        color: #605ca8;
        font-weight: 600;
    }
    
    /* Excel-like rows */
    #due-amounts-list,
    #receive-amounts-list,
    #discount-amounts-list,
    #return-amounts-list {
        padding: 0;
        margin: 0;
    }
    
    .due-bill-block,
    .receive-bill-block,
    .adjust-bill-block {
        display: table;
        width: 100%;
        border-collapse: collapse;
        border-bottom: 1px solid #eee;
    }
    
    .due-bill-title,
    .receive-bill-title,
    .adjust-bill-title {
        display: table-cell;
        width: 100px;
        padding: 4px 6px;
        background: #f9f9f9;
        font-weight: 600;
        border-right: 1px solid #ddd;
        vertical-align: top;
    }
    
    .due-bill-details,
    .receive-bill-details,
    .adjust-bill-details {
        display: table-cell;
        padding: 4px 6px;
        vertical-align: top;
        border-left: none;
    }
    
    .due-amount {
        color: #dd4b39;
        font-weight: 600;
    }
    
    .receive-amount {
        color: #00a65a;
        font-weight: 600;
    }
    
    .due-bill-block:last-child,
    .receive-bill-block:last-child,
    .adjust-bill-block:last-child {
        border-bottom: none;
    }
    
    /* Print optimization */
    @media print {
        .due-receive {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
    
        .due-amounts-header,
        .receive-amounts-header {
            font-size: 14px;
            padding: 4px 8px;
        }
    
        .due-bill-title,
        .receive-bill-title,
        .adjust-bill-title,
        .due-bill-details,
        .receive-bill-details,
        .adjust-bill-details {
            font-size: 13px;
            padding: 3px 6px;
        }
    }


    /* Print optimizations */
    @media print {
        .box-header:first-child,
        .search-filter,
        .btn {
            display: none !important;
        }
        
        .salesperson-card {
            margin-bottom: 5px;
            page-break-inside: avoid;
        }
        
        .salesperson-header {
            padding: 4px 8px;
            font-size: 14px;
        }
        
        .salesperson-body {
            padding: 5px;
        }
        
        .product-item {
            padding: 2px 4px;
            font-size: 14px;
        }
        
        .bill-info {
            font-size: 14px;
            padding: 2px 4px;
        }
        
        .product-name,
        .product-calc,
        .profit {
            font-size: 14px;
        }

        .due-amounts-section {
            margin-top: 20px;
        }
        .receive-amounts-section{
            margin-top: 20px;
        }
        
        .customer-due-card {
            margin-bottom: 8px;
        }
        footer,
        .main-footer
        {
            display: none !important;
        }

        .payment-summary-section {
            margin-top: 12px;
            page-break-inside: avoid;
            border: 1px solid #000;
        }

        .payment-summary-header {
            background: #eee !important;
            color: #000 !important;
            border-bottom: 1px solid #000;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
            font-size: 12px;
            padding: 4px 8px;
        }

        .payment-summary-accounts {
            gap: 6px;
            padding: 8px;
        }

        .ps-account-card {
            border: 1px solid #999;
            background: #fff !important;
            padding: 4px 8px;
            min-width: 110px;
        }

        .ps-account-card .ps-method,
        .ps-account-card .ps-account-name {
            color: #000 !important;
            font-size: 11px;
        }

        .ps-account-card .ps-amount {
            color: #000 !important;
            font-size: 12px;
        }

        .payment-summary-footer {
            border-top: 1px solid #000;
            background: #f5f5f5 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
            font-size: 11px;
            padding: 4px 8px;
            color: #000 !important;
        }

        .payment-summary-footer .ps-footer-cash,
        .payment-summary-footer .ps-footer-online,
        .payment-summary-footer .ps-footer-total {
            color: #000 !important;
        }
    }
    .other-payments-section {
    background: white;
    border: 1px solid #ddd;
    font-size: 12px;
    line-height: 1.4;
    box-shadow: 0 1px 2px rgba(0,0,0,0.05);
    margin-top: 20px;
}

.other-payments-header {
    background: #f39c12;
    color: white;
    padding: 6px 10px;
    font-size: 13px;
    font-weight: bold;
    border-bottom: 1px solid #e08e0b;
}

.other-payment-block {
    display: flex;
    justify-content: space-between;
    padding: 6px 10px;
    border-bottom: 1px solid #eee;
}

.other-payment-block:last-child {
    border-bottom: none;
}

.payment-summary-section {
    background: white;
    border: 1px solid #ddd;
    font-size: 12px;
    line-height: 1.4;
    margin-top: 20px;
    width: 100%;
}

.payment-summary-header {
    background: #555;
    color: white;
    padding: 6px 10px;
    font-size: 13px;
    font-weight: bold;
    border-bottom: 1px solid #444;
}

.payment-summary-accounts {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    padding: 10px;
}

.ps-account-card {
    flex: 0 0 auto;
    min-width: 130px;
    border: 1px solid #ddd;
    background: #fff;
    padding: 6px 10px;
}

.ps-account-card .ps-method {
    display: block;
    font-size: 11px;
    font-weight: 600;
    color: #666;
    margin-bottom: 1px;
}

.ps-account-card .ps-account-name {
    display: block;
    font-size: 12px;
    font-weight: 600;
    color: #333;
    margin-bottom: 4px;
    word-break: break-word;
}

.ps-account-card .ps-amount {
    display: block;
    font-size: 14px;
    font-weight: 700;
    color: #222;
}

.ps-account-card .ps-count {
    display: none;
}

.payment-summary-footer {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
    padding: 6px 10px;
    border-top: 1px solid #ddd;
    background: #f9f9f9;
    font-size: 12px;
    font-weight: 700;
    color: #333;
}

.payment-summary-footer .ps-footer-cash,
.payment-summary-footer .ps-footer-online,
.payment-summary-footer .ps-footer-total {
    color: #333;
}

@media (max-width: 767px) {
    .ps-account-card {
        flex: 1 1 calc(50% - 8px);
        min-width: 0;
    }
}
</style>

@section('top')
    <link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap-daterangepicker/daterangepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css') }}">
@endsection

@section('content')
    <div class="box box-success">
        <div class="box-header">
            <div class="row mt-3">
                <div class="col-md-12">
                    <div class="search-filter">
                        <form id="combined-filter-form">
                            <div class="row" style="display:flex;align-items:center">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="salesperson">Sales Person</label>
                                        <select name="salesperson" id="salesperson" 
                                                class="form-control select customer-select">
                                            <option value="">All Sales Persons</option>
                                            @foreach($users as $id => $name)
                                                <option value="{{ $id }}">{{ $name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="from-date">Date Range</label>
                                        <div class="date_inputs">
                                            <input type="date" id="from-date" name="from_date" class="form-control" placeholder="From Date">
                                            <input type="date" id="to-date" name="to_date" class="form-control" placeholder="To Date">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <button type="button" id="apply-filters" class="btn btn-primary">Apply Filters</button>
                                    <button type="button" id="reset-filters" class="btn btn-default">Reset Filters</button>
                                    
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="box-header">
            <h3 class="box-title">Sale Order Tracking</h3>
            <button type="button" id="print-report" class="btn btn-success">
                <i class="fa fa-print"></i> Print Report
            </button>
        </div>

        <div class="box-body">
            <div id="sales-data-container" data-can-view-profit="{{ !empty($canViewProfit) ? '1' : '0' }}">
                <div class="loading-spinner">
                    <i class="fa fa-spinner fa-spin fa-3x"></i>
                    <p style="margin-top:20px;font-size:16px;">Loading sales data...</p>
                </div>
            </div>
            
            <div class="due-receive">
                <div class="due-adjust-col">
                    <!-- Due Amounts Section -->
                    <div id="due-amounts-container" style="display:none;">
                        <div class="due-amounts-section">
                            <div class="due-amounts-header">
                                Due Amounts
                            </div>
                            <div id="due-amounts-list">
                                <!-- Due amounts will be inserted here -->
                            </div>
                            <div id="due-total" class="section-total" style="text-align:right; font-weight:bold; padding:8px 10px; border-top:1px solid #ddd;"></div>
                        </div>
                    </div>

                    <!-- Discount Amounts Section -->
                    <div id="discount-amounts-container" style="display:none;">
                        <div class="discount-amounts-section">
                            <div class="discount-amounts-header">Discount Amounts</div>
                            <div id="discount-amounts-list"></div>
                            <div id="discount-total" class="section-total" style="text-align:right; font-weight:bold; padding:8px 10px; border-top:1px solid #ddd;"></div>
                        </div>
                    </div>

                    <!-- Return Amounts Section -->
                    <div id="return-amounts-container" style="display:none;">
                        <div class="return-amounts-section">
                            <div class="return-amounts-header">Return Amounts</div>
                            <div id="return-amounts-list"></div>
                            <div id="return-total" class="section-total" style="text-align:right; font-weight:bold; padding:8px 10px; border-top:1px solid #ddd;"></div>
                        </div>
                    </div>
                </div>
                
                <div class="rec-other">
                    <!-- Receive Amounts Section -->
                    <div class="receive-amounts-section" id="receive-amounts-container" style="display:none;">
                        <div class="receive-amounts-header">Receive Amounts</div>
                        <div id="receive-amounts-list"></div>
                        <div id="receive-total" class="section-total" style="text-align:right; font-weight:bold; padding:8px 10px; border-top:1px solid #ddd;"></div>
                    </div>
                    
                    <!-- Other Payments Section -->
                    <div class="other-payments-section" id="other-payments-container" style="display:none;">
                        <div class="other-payments-header">
                            Other Received Payments
                        </div>
                        <div id="other-payments-list"></div>
                        <div id="other-total" class="section-total" style="text-align:right; font-weight:bold; padding:8px 10px; border-top:1px solid #ddd;"></div>
                    </div>
                    
                </div>
                
            </div>

            <!-- Cash / Online summary for the filtered day or range -->
            <div class="payment-summary-section" id="payment-summary-container" style="display:none;">
                <div class="payment-summary-header">Cash &amp; Online Received</div>
                <div class="payment-summary-accounts" id="payment-summary-list"></div>
                <div class="payment-summary-footer">
                    <span class="ps-footer-cash">Cash: <span id="ps-cash-total">PKR 0.00</span></span>
                    <span class="ps-footer-online">Online: <span id="ps-online-total">PKR 0.00</span></span>
                    <span class="ps-footer-total">Total: <span id="ps-grand-total">PKR 0.00</span></span>
                </div>
            </div>

            
        </div>
    </div>

    <!-- Template for Salesperson Card (Hidden) -->
    <template id="salesperson-template">
        <div class="salesperson-card">
            <div class="salesperson-header">
                <span>Salesperson: <span class="sp-name"></span></span>
                <span class="sp-date"></span>
            </div>
            <div class="salesperson-body">
                <!-- Bills will be inserted here -->
            </div>
            <div class="salesperson-footer">
                <div>Total Sales: PKR <span class="sp-total-sales"></span></div>
                @if($canViewProfit)
                    <div>Total Profit: PKR <span class="sp-total-profit"></span></div>
                @endif
            </div>
        </div>
    </template>

    <!-- Template for Product Item (Hidden) -->
    <template id="product-template">
        <div class="product-item">
            <span class="product-name"></span>
            <span class="product-calc"></span>
            @if($canViewProfit)
                <span class="profit"></span>
            @endif
        </div>
    </template>

    <!-- Template for Customer Due Card (Hidden) -->
    <template id="customer-due-template">
        <div class="customer-due-card">
            <div class="customer-due-header">
                <span class="customer-name"></span>
                <span>Total Due: PKR <span class="customer-total-due"></span></span>
            </div>
            <div class="customer-due-body">
                <!-- Due bills will be inserted here -->
            </div>
        </div>
    </template>
@endsection

@section('bot')
    <script src="{{ asset('assets/bower_components/moment/min/moment.min.js') }}"></script>
    <script src="{{ asset('assets/bower_components/bootstrap-daterangepicker/daterangepicker.js') }}"></script>
    <script src="{{ asset('assets/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js') }}"></script>

    <script>
$(function() {
    var canViewProfit = $('#sales-data-container').data('can-view-profit') == 1;

    // Load initial data
    loadSalesData();

    // Apply filters
    $('#apply-filters').on('click', function() {
        var fromDate = $('#from-date').val();
        var toDate = $('#to-date').val();

        if ((fromDate && !toDate) || (!fromDate && toDate)) {
            alert('Please select both From and To dates or leave both empty');
            return;
        }

        loadSalesData();
    });

    // Reset filters
    $('#reset-filters').on('click', function() {
        $('#salesperson').val('');
        $('#from-date').val('');
        $('#to-date').val('');
        loadSalesData();
    });

    // Print button
    $('#print-report').on('click', function() {
        window.print();
    });

    // Load sales data function
    function loadSalesData() {
        $('#sales-data-container').html('<div class="loading-spinner"><i class="fa fa-spinner fa-spin fa-3x"></i><p style="margin-top:20px;font-size:16px;">Loading sales data...</p></div>');
        $('#due-amounts-container').hide();
        $('#discount-amounts-container').hide();
        $('#return-amounts-container').hide();
        $('#payment-summary-container').hide();

        var params = {};
        
        var salesperson = $('#salesperson').val();
        var fromDate = $('#from-date').val();
        var toDate = $('#to-date').val();

        if (salesperson) {
            params.salesperson = salesperson;
        }

        if (fromDate && toDate) {
            params.from_date = fromDate;
            params.to_date = toDate;
        }

        $.ajax({
            url: "{{ route('api.apiTrackSales') }}",
            type: 'GET',
            data: params,
            success: function(response) {
                var hasOtherPayments = response.other_payments && response.other_payments.length > 0;
                displaySalesData(response.data, hasOtherPayments);
            
                if (response.due_amounts && response.due_amounts.length > 0) {
                    displayDueAmounts(response.due_amounts);
                    $('#due-amounts-container').show();
                } else {
                    $('#due-amounts-container').hide();
                }

                if (response.discount_amounts && response.discount_amounts.length > 0) {
                    displayAdjustAmounts('discount', response.discount_amounts);
                } else {
                    $('#discount-amounts-container').hide();
                }

                if (response.return_amounts && response.return_amounts.length > 0) {
                    displayAdjustAmounts('return', response.return_amounts);
                } else {
                    $('#return-amounts-container').hide();
                }
            
                if (response.receive_amounts && response.receive_amounts.length > 0) {
                    displayReceiveAmounts(response.receive_amounts);
                    $('#receive-amounts-container').show();
                } else {
                    $('#receive-amounts-container').hide();
                }
            
                if (hasOtherPayments) {
                    displayOtherPayments(response.other_payments);
                } else {
                    $('#other-payments-container').hide();
                }

                if (response.payment_summary && response.payment_summary.grand_total > 0) {
                    displayPaymentSummary(response.payment_summary);
                } else {
                    $('#payment-summary-container').hide();
                }
            },


            error: function(xhr, status, error) {
                console.error('Error:', error);
                $('#sales-data-container').html('<div class="alert alert-danger">Error loading sales data. Please try again.</div>');
            }
        });
    }
    function displayOtherPayments(otherPayments) {
        console.log('Other Payments Data:', otherPayments);
    
        var container = $('#other-payments-list');
        container.empty();
    
        if (!otherPayments || otherPayments.length === 0) {
            $('#other-payments-container').hide();
            return;
        }
    
        // Check if otherPayments is already an array of salesmen with customers
        otherPayments.forEach(function(item) {
            console.log('Processing item:', item);
            
            // Check if item has a customers array property
            if (item.customers && Array.isArray(item.customers)) {
                item.customers.forEach(function(customer) {
                    var block = $('<div class="other-payment-block"></div>');
                    var nameSpan = $('<span></span>').text(customer.customer_name);
                    block.append(nameSpan);
                    var amountSpan = $('<span class="receive-amount"></span>').text('PKR ' + formatNumber(customer.total_amount));
                    block.append(amountSpan);
                    container.append(block);
                });
            } 
            // If customers is a direct property and we have customer_name at this level
            else if (item.customer_name && item.total_amount) {
                var block = $('<div class="other-payment-block"></div>');
                var nameSpan = $('<span></span>').text(item.customer_name);
                block.append(nameSpan);
                var amountSpan = $('<span class="receive-amount"></span>').text('PKR ' + formatNumber(item.total_amount));
                block.append(amountSpan);
                container.append(block);
            }
            else {
                console.error('Unexpected data structure:', item);
            }
        });
    
        $('#other-payments-container').show();
        
        let totalOther = 0;
        otherPayments.forEach(function(item) {
            if (item.customers && Array.isArray(item.customers)) {
                item.customers.forEach(function(customer) {
                    totalOther += parseFloat(customer.total_amount) || 0;
                });
            } else if (item.total_amount) {
                totalOther += parseFloat(item.total_amount) || 0;
            }
        });
        $('#other-total').text('Total Payment: PKR ' + formatNumber(totalOther));

    }

    function displayPaymentSummary(summary) {
        var container = $('#payment-summary-list');
        container.empty();

        if (!summary || !summary.rows || summary.rows.length === 0 || !(summary.grand_total > 0)) {
            $('#payment-summary-container').hide();
            return;
        }

        $('#ps-cash-total').text('PKR ' + formatNumber(summary.cash_total || 0));
        $('#ps-online-total').text('PKR ' + formatNumber(summary.online_total || 0));
        $('#ps-grand-total').text('PKR ' + formatNumber(summary.grand_total || 0));

        summary.rows.forEach(function(row) {
            var accountName = row.is_cash ? 'Cash' : (row.account_label || 'Account');

            var card = $('<div class="ps-account-card"></div>');
            card.append($('<span class="ps-method"></span>').text(row.method_label || ''));
            card.append($('<span class="ps-account-name"></span>').text(accountName));
            card.append($('<span class="ps-amount"></span>').text('PKR ' + formatNumber(row.total)));
            container.append(card);
        });

        $('#payment-summary-container').show();
    }



    // Display sales data using templates
    function displaySalesData(salesData, hasOtherPayments) {
        var container = $('#sales-data-container');
        container.empty();

        if (!salesData || salesData.length === 0) {
            if (hasOtherPayments) {
                return;
            }
            container.html('<div class="no-data"><i class="fa fa-info-circle fa-3x"></i><p style="margin-top:15px;">No sales data found for the selected criteria.</p></div>');
            return;
        }

        salesData.forEach(function(sp) {
            var bills = sp.bills || [];
            if (bills.length === 0 && !sp.has_other_payments) {
                return;
            }
            var spCard = createSalespersonCard(sp);
            container.append(spCard);
        });
    }

    function createSalespersonCard(sp) {
        var template = $('#salesperson-template').html();
        var $card = $(template);
        
        var fromDate = $('#from-date').val();
        var toDate = $('#to-date').val();
        
        function formatDate(dateStr) {
            if (!dateStr) return '';
            var d = new Date(dateStr);
            var day = String(d.getDate()).padStart(2, '0');
            var month = String(d.getMonth() + 1).padStart(2, '0');
            var year = String(d.getFullYear()).slice(-2);
            return day + '/' + month + '/' + year;
        }
        
        if (fromDate && toDate) {
            if (toDate === fromDate) {
                $card.find('.sp-date').text(formatDate(fromDate));
            } else {
                $card.find('.sp-date').text(formatDate(fromDate) + ' to ' + formatDate(toDate));
            }
        } else if (fromDate) {
            $card.find('.sp-date').text(formatDate(fromDate));
        } else {
            $card.find('.sp-date').text('');
        }

        $card.find('.sp-name').text(sp.user_name);
        $card.find('.sp-total-sales').text(formatNumber(sp.total_sales));

        if (canViewProfit) {
            $card.find('.sp-total-profit').text(formatNumber(sp.total_profit));
            var profitClass = sp.total_profit >= 0 ? 'profit-positive' : 'profit-negative';
            $card.find('.sp-total-profit').addClass(profitClass);
        }
    
        var body = $card.find('.salesperson-body');
        var bills = sp.bills || [];

        if (bills.length === 0 && sp.has_other_payments) {
            body.append('<div class="product-item" style="color:#666;">No sale orders but have the received amounts entry and are listed below</div>');
        }

        bills.forEach(function(bill) {
            var billWrapper = $('<div class="bill-flex-row"></div>');
    
            var billInfo = $('<div class="bill-info"></div>').text(bill.bill_number);
            var productsContainer = $('<div class="bill-products"></div>');
    
            (bill.items || []).forEach(function(item) {
                var productItem = createProductItem(item);
                productsContainer.append(productItem);
            });
    
            billWrapper.append(billInfo);
            billWrapper.append(productsContainer);
            body.append(billWrapper);
        });
    
        return $card;
    }

    function createProductItem(item) {
        var template = $('#product-template').html();
        var $product = $(template);

        $product.find('.product-name').text('- ' + item.product_name);

        var calc = item.qty + ' x PKR ' + formatNumber(item.price);
        if (canViewProfit) {
            calc += ' (Cost: PKR ' + formatNumber(item.cost_price) + ')';
        }
        calc += ' = <strong>PKR ' + formatNumber(item.total) + '</strong>';
        $product.find('.product-calc').html(calc);

        if (canViewProfit) {
            var profitText = 'Profit: ' + formatNumber(item.profit);
            var profitClass = item.profit >= 0 ? 'profit-positive' : 'profit-negative';
            $product.find('.profit').text(profitText).addClass(profitClass);
        }

        return $product;
    }

    // Display due amounts section
    function displayDueAmounts(dueAmounts) {
        var container = $('#due-amounts-list');
        container.empty();
    
        if (!dueAmounts || dueAmounts.length === 0) {
            $('#due-amounts-container').hide();
            return;
        }
    
        dueAmounts.forEach(function(customer) {
            customer.bills.forEach(function(bill) {
                var block = $('<div class="due-bill-block"></div>');
    
                // Bill Title
                block.append('<div class="due-bill-title">Bill #' + bill.bill_number + ':</div>');
    
                // Customer Info and Calculation
                var line = $('<div class="due-bill-details"></div>').html(
                    customer.customer_name + ': ' +
                    'PKR ' + formatNumber(bill.bill_amount) + ' - ' +
                    'PKR ' + formatNumber(bill.amount_paid) +
                    ' = <span class="due-amount">PKR ' + formatNumber(bill.due_amount) + '</span>'
                );
    
                block.append(line);
                block.append('<hr>');
                container.append(block);
            });
        });
    
        $('#due-amounts-container').show();
        
        let totalDue = 0;
        dueAmounts.forEach(function(customer) {
            customer.bills.forEach(function(bill) {
                totalDue += parseFloat(bill.due_amount) || 0;
            });
        });
        $('#due-total').text('Total Due: PKR ' + formatNumber(totalDue));

    }
    
    
    //receive amount block starts
    function displayReceiveAmounts(receiveAmounts) {
        var container = $('#receive-amounts-list');
        container.empty();
    
        if (!receiveAmounts || receiveAmounts.length === 0) {
            $('#receive-amounts-container').hide();
            return;
        }
    
        receiveAmounts.forEach(function(customer) {
            customer.bills.forEach(function(bill) {
                var block = $('<div class="receive-bill-block"></div>');
                block.append('<div class="receive-bill-title">Bill #' + bill.bill_number + ':</div>');
        
                var line = $('<div class="receive-bill-details"></div>').html(
                    customer.customer_name + ': ' +
                    'PKR ' + formatNumber(bill.bill_amount) + ' - ' +
                    'PKR ' + formatNumber(bill.amount_paid) +
                    ' = <span class="receive-amount">PKR ' + formatNumber(bill.receive_balance) + '</span>'
                );
        
                block.append(line);
                container.append(block);
            });
        });
        
        let totalReceive = 0;
        receiveAmounts.forEach(function(customer) {
            customer.bills.forEach(function(bill) {
                totalReceive += parseFloat(bill.receive_balance) || 0;
            });
        });
        $('#receive-total').text('Total Receive: PKR ' + formatNumber(totalReceive));


    }

    function displayAdjustAmounts(type, rows) {
        var isReturn = type === 'return';
        var containerId = isReturn ? '#return-amounts-container' : '#discount-amounts-container';
        var listId = isReturn ? '#return-amounts-list' : '#discount-amounts-list';
        var totalId = isReturn ? '#return-total' : '#discount-total';
        var amountClass = isReturn ? 'return-amount' : 'discount-amount';
        var totalLabel = isReturn ? 'Total Return: PKR ' : 'Total Discount: PKR ';

        var container = $(listId);
        container.empty();

        if (!rows || rows.length === 0) {
            $(containerId).hide();
            return;
        }

        var total = 0;
        rows.forEach(function(row) {
            var amount = parseFloat(row.amount) || 0;
            total += amount;

            var block = $('<div class="adjust-bill-block"></div>');
            var title = row.label ? (row.label + ':') : '—';
            block.append($('<div class="adjust-bill-title"></div>').text(title));

            var line = $('<div class="adjust-bill-details"></div>').html(
                (row.customer_name || 'Unknown') + ': ' +
                '<span class="' + amountClass + '">PKR ' + formatNumber(amount) + '</span>'
            );
            block.append(line);
            container.append(block);
        });

        $(totalId).text(totalLabel + formatNumber(total));
        $(containerId).show();
    }

    //receive amount block ends

    function createCustomerDueCard(customer) {
        var template = $('#customer-due-template').html();
        var $card = $(template);

        $card.find('.customer-name').text(customer.customer_name);
        $card.find('.customer-total-due').text(formatNumber(customer.total_due));

        var body = $card.find('.customer-due-body');

        customer.bills.forEach(function(bill) {
            var billRow = $('<div class="due-bill-row"></div>');
            
            var billInfo = $('<div></div>');
            billInfo.append($('<span class="due-bill-number"></span>').text('Bill #' + bill.bill_number + ': '));
            billInfo.append($('<span></span>').text('PKR ' + parseFloat(bill.bill_amount).toFixed(2) + ' - PKR ' + parseFloat(bill.amount_paid).toFixed(2)));
            
            var dueAmount = $('<span class="due-amount"></span>').text('PKR ' + parseFloat(bill.due_amount).toFixed(2));
            
            billRow.append(billInfo);
            billRow.append(dueAmount);
            body.append(billRow);
        });

        return $card;
    }
    
    function formatNumber(num) {
        if (isNaN(num) || num === null) return '0.00';
        return parseFloat(num).toLocaleString('en-PK', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }
});
</script>

@endsection