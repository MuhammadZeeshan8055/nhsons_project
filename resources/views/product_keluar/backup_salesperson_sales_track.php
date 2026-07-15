@extends('layouts.master')
<style>
    .mt-3{
         margin-top: 3%;
    }
    span#grand-total,
    span#view-bill-grand-total,
    span#edit-bill-grand-total{
        margin-right: 15%;
    }
    .date_inputs {
        display: flex;
        gap: 20px;
        align-items: center;
    }
</style>
<?php
    $today_date 		= date('Y-m-d').'/'.date('Y-m-d'); 
    $yesterday_date 	= date('Y-m-d', strtotime(date('Y-m-d')." -1 day")).'/'.date('Y-m-d', strtotime(date('Y-m-d')." -1 day"));
    
    $last7days_date 	= date('Y-m-d', strtotime(date('Y-m-d')." -6 day")).'/'.date('Y-m-d');
    $thismonth_date 	= date('Y-m-d', strtotime(date('Y-m-')."1")).'/'.date('Y-m-t', strtotime(date('Y-m-d')));
    $lastmonth_date 	= date('Y-m-d', strtotime(date('Y-m-')."1 -1 month")).'/'.date('Y-m-t', strtotime(date('Y-m-d')."-1 month"));
    $thisyear_date 		= date('Y-01-01').'/'.date('Y-12-31');
    $lastyear_date 		= date('Y-01-01', strtotime(date('Y-01-01')."-1 year")).'/'.date('Y-12-31', strtotime(date('Y-12-31')."-1 year"));
    $alltime_date 		= '1969-12-31/'.date('Y-12-31');
?>
@section('top')
    <!-- DataTables -->
    <link rel="stylesheet" href="{{ asset('assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css') }}">
    <!-- daterange picker -->
    <link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap-daterangepicker/daterangepicker.css') }}">
    <!-- bootstrap datepicker -->
    <link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css') }}">
    <style>
        @media (max-width: 768px) {
            .btn {
                font-size: 12px;
                padding: 6px 8px;
            }

            .box-title {
                font-size: 16px;
            }

            table thead th,
            table tbody td {
                font-size: 12px;
                white-space: nowrap;
            }
        }
    </style>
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
                                            <option value="">Select Sales Person</option>
                                            @foreach($users as $id => $name)
                                                <option value="{{ $id }}" {{ request('salesperson') == $id ? 'selected' : '' }}>
                                                    {{ $name }}
                                                </option>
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
            <h3 class="box-title">Sale Order List</h3>
        </div>

        @if (auth()->user()->role === 'admin' || auth()->user()->role === 'hafiz')
            <div class="box-header">
                <div class="d-none d-md-block">
                    <!--<a onclick="addForm()" class="btn btn-success"><i class="fa fa-plus"></i> Add New Sale Order</a>-->
        @endif
        @if (auth()->user()->role === 'admin')
                    <a href="{{ route('exportPDF.productKeluarAll') }}" class="btn btn-danger"><i class="fa fa-file-pdf-o"></i> Export PDF</a>
                    <a href="{{ route('exportExcel.productKeluarAll') }}" class="btn btn-primary"><i class="fa fa-file-excel-o"></i> Export Excel</a>
                </div>
            </div>
        @endif

        <div class="box-body">
            <div class="table-responsive">
                <table id="products-out-table" class="table table-bordered table-hover table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Bill Number</th>
                            <!--<th>Products</th>-->
                            <th>Customer</th>
                            <th>Sales Person</th>
                            <!--<th>Qty.</th>-->
                            <!--<th>Price.</th>-->
                            <th>Grand Total</th>
                            <th>Date</th>
                            <th>Actions</th> <!-- New Actions column -->
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

    @include('product_keluar.form')
@endsection

@section('bot')
    <!-- DataTables -->
    <script src="{{ asset('assets/bower_components/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js') }}"></script>
    <!-- InputMask -->
    <script src="{{ asset('assets/plugins/input-mask/jquery.inputmask.js') }}"></script>
    <!-- date-range-picker -->
    <script src="{{ asset('assets/bower_components/moment/min/moment.min.js') }}"></script>
    <script src="{{ asset('assets/bower_components/bootstrap-daterangepicker/daterangepicker.js') }}"></script>
    <!-- bootstrap datepicker -->
    <script src="{{ asset('assets/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js') }}"></script>
    <!-- Validator -->
    <script src="{{ asset('assets/validator/validator.min.js') }}"></script>

    <script>
        
        
       $(function() {
            // Initialize datepicker
            $('#tanggal').datepicker({ autoclose: true });
        
            // Initialize DataTable
            var table = $('#products-out-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('api.apiTrackSales') }}",
                    data: function(d) {
                        var salesperson = $('#salesperson').val();
                        var dateSelect = $('#date-select').val(); // If you still have predefined date ranges
                        var fromDate = $('#from-date').val();
                        var toDate = $('#to-date').val();
        
                        // Add salesperson filter
                        if (salesperson) {
                            d.salesperson = salesperson;
                        }
        
                        // Add date filters
                        if (dateSelect) {
                            d.date = dateSelect;
                        } else if (fromDate && toDate) {
                            d.from_date = fromDate;
                            d.to_date = toDate;
                        }
                    }
                },
                order: [[5, 'desc']], // Assuming column 5 is the 'tanggal' (date) column
                columns: [
                    {
                        data: null,
                        name: 'id',
                        render: function(data, type, row, meta) {
                            return meta.row + 1;
                        }
                    },
                    { data: 'bill_number', name: 'bill_number' },
                    { data: 'customer_name', name: 'customer_name' },
                    { data: 'user_name', name: 'user_name' },
                    { data: 'total', name: 'total' },
                    { data: 'tanggal', name: 'tanggal' },
                    { 
                        data: 'action', 
                        name: 'action',
                        orderable: false,
                        searchable: false 
                    }
                ],
                responsive: true
            });
        
            // Combined filter apply button
            $('#apply-filters').on('click', function() {
                var salesperson = $('#salesperson').val();
                var fromDate = $('#from-date').val();
                var toDate = $('#to-date').val();
        
                // Validate date range if dates are provided
                if ((fromDate && !toDate) || (!fromDate && toDate)) {
                    alert('Please select both From and To dates or leave both empty');
                    return;
                }
        
                // Reload the table with new filters
                table.ajax.reload();
            });
        
            // Individual salesperson change
            $('#salesperson').on('change', function() {
                table.ajax.reload();
            });
        
            // Reset filters
            $('#reset-filters').on('click', function() {
                $('#salesperson').val('');
                $('#from-date').val('');
                $('#to-date').val('');
                table.ajax.reload();
            });
        
            // Optional: Auto-apply filters when date inputs change
            $('#from-date, #to-date').on('change', function() {
                var fromDate = $('#from-date').val();
                var toDate = $('#to-date').val();
                
                if (fromDate && toDate) {
                    table.ajax.reload();
                }
            });
        
            // Form submit handling (existing code remains the same)
            $('#modal-form form').validator().on('submit', function(e) {
                if (!e.isDefaultPrevented()) {
                    
                    // Disable submit button to prevent duplicate submissions
                    const $submitBtn = $('#modal-form button[type="submit"]');
                    $submitBtn.prop('disabled', true).text('Submitting...');
                    
                    var id = $('#id').val();
                    var url = save_method === 'add' 
                        ? "{{ url('productsOut') }}" 
                        : "{{ url('productsOut') }}/" + id;
        
                    $.ajax({
                        url: url,
                        type: "POST",
                        data: new FormData($("#modal-form form")[0]),
                        contentType: false,
                        processData: false,
                        success: function(data) {
                            $('#modal-form').modal('hide');
                            $('#modal-form form')[0].reset();
                            $('#product-wrapper .product-row').not(':first').remove();
                            $('#product-wrapper .product-row:first').find('select, input').val('');
                            $('#grand-total').text('0.00');
        
                            // Clear filters to make sure new data is shown
                            $('#salesperson').val('');
                            $('#from-date').val('');
                            $('#to-date').val('');
        
                            table.ajax.reload();
                            swal('Success!', data.message, 'success');
                            
                            // Re-enable submit button
                            $submitBtn.prop('disabled', false).text('Submit');
                        },
                        error: function(xhr, status, error) {
                            console.log('Error response:', xhr.responseJSON);
                            
                            var errorMessage = 'Something went wrong!';
                            
                            if (xhr.responseJSON) {
                                // Check if it's a stock validation error
                                if (xhr.responseJSON.errors && Array.isArray(xhr.responseJSON.errors)) {
                                    // Join all error messages with line breaks
                                    errorMessage = xhr.responseJSON.errors.join('\n');
                                } else if (xhr.responseJSON.message) {
                                    errorMessage = xhr.responseJSON.message;
                                }
                            }
                            
                            swal('Stock Error!', errorMessage, 'error');
                            
                            // Re-enable submit button on error
                            $submitBtn.prop('disabled', false).text('Submit');
                             
                        }
                    });
                    return false;
                }
            });
        });


        function viewBill(bill_number) {
            save_method = "add";
            $('input[name=_method]').val('POST');
            $('#view-bill-form').modal('show');
            $('#view-bill-form .modal-title').text('View Sale Order');
            
            $.ajax({
                url: "{{ url('/bill-data') }}/" + bill_number,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    // console.log('Bill loaded:', data);
                    
                    // Create HTML content for modal body
                    var html = `
                        <div class="row">
                            <div class="col-md-4">
                                <label class="control-label">Date</label>
                                <input data-date-format='yyyy-mm-dd' type="text" id="view_date" class="form-control" value="${data.date}" name="view_tanggal" autocomplete="off" readonly>
                                <span class="help-block with-errors"></span>
                            </div>
                            <div class="col-md-4">
                                
                            </div>
                            <div class="col-md-4">
                                <label class="control-label">Bill Number</label>
                                <input type="text" class="form-control" id="view_bill_number" value="${bill_number}" name="view_bill_number" autocomplete="off" readonly>
                                <span class="help-block with-errors"></span>
                            </div>
                        </div>
                    
                        <div class="row">
                            <div class="col-md-6">
                                <label class="control-label">Customer</label>
                                <input type="text" class="form-control" id="view_customer_name" value="${data.customer_name}" name="view_customer_name" autocomplete="off" readonly>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-6">
                                <label class="control-label">Sales Person</label>
                                <input type="text" class="form-control" id="view_customer_name" value="${data.user_name}" name="view_user_name" autocomplete="off" readonly>
                            </div>
                        </div>
                        
                        <div class="row mt-3">
                            <div class="col-md-2">
                                <label class="control-label">Category</label>
                            </div>
                            <div class="col-md-3">
                                <label class="control-label">Product</label>
                            </div>
                            <div class="col-md-2">
                                <label class="control-label">Qty</label>
                            </div>
                            <div class="col-md-2">
                                <label class="control-label">Price</label>
                            </div>
                            <div class="col-md-2">
                                <label class="control-label">Total</label>
                            </div>
                            <div class="col-md-1">
                                <!-- Empty for remove button column -->
                            </div>
                        </div>
                    
                        <hr>
                        
                        <div id="view-product-wrapper">`;
                    
                    // Loop through each item in data.items array
                    if (data.items && data.items.length > 0) {
                        for (let i = 0; i < data.items.length; i++) {
                            const item = data.items[i];
                            
                            html += `
                            <div class="row view-product-row">
                                <div class="col-md-2">
                                    <select name="view_category_id[]" class="form-control select" readonly>
                                        <option value="${item.category_name}">${item.category_name}</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select name="view_product_id[]" class="form-control select" readonly>
                                        <option value="${item.product_id}">${item.product.nama}</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <input type="text" name="view_qty[]" value="${item.qty}" placeholder="qty" class="form-control" readonly>
                                </div>
                                <div class="col-md-2">
                                    <input type="text" name="view_price[]" value="${item.price}" placeholder="price" class="form-control" readonly>
                                </div>
                                <div class="col-md-2">
                                    <input type="text" name="view_total[]" value="${item.total}" placeholder="total" class="form-control" readonly>
                                </div>
                            </div>
                            <br>
                            `;
                        }
                    } else {
                        // If no items, display an empty row
                        html += `
                            <div class="row">
                                <div class="col-md-12">
                                    <p>No product items found for this bill.</p>
                                </div>
                            </div>`;
                    }
                    
                    html += `
                        </div>`;
                    
                    // Replace the modal-body content with our new HTML
                    $('#view-bill-body').html(html);
                    
                    // Calculate grand total
                    let grandTotal = 0;
                    if (data.items && data.items.length > 0) {
                        // Sum up all item totals
                        data.items.forEach(item => {
                            grandTotal += parseFloat(item.total);
                        });
                    }
                    
                    // Format grand total to 2 decimal places
                    const formattedGrandTotal = grandTotal.toFixed(2);
                    
                    // Create footer HTML with grand total
                    const footerHtml = `
                        <div>
                            <strong>Grand Total: PKR <span id="view-bill-grand-total">${formattedGrandTotal}</span></strong>
                        </div>
                        <button type="button" class="btn btn-secondary mt-3" data-dismiss="modal">Close</button>
                    `;
                    
                    // Replace the modal-footer content
                    $('#view-bill-footer').html(footerHtml);
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching bill:', status, error);
                    console.error('Response:', xhr.responseText);
                    alert('Could not load bill data.');
                }
            });
        }
        
        
    </script>
@endsection


<!--===========================================================-->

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
    .salesperson-section {
        margin-bottom: 30px;
        border: 1px solid #ddd;
        padding: 20px;
        border-radius: 5px;
        background-color: #f9f9f9;
    }
    .salesperson-header {
        font-size: 20px;
        font-weight: bold;
        color: #333;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #3c8dbc;
    }
    .bill-section {
        margin-bottom: 25px;
        padding: 15px;
        background-color: white;
        border-radius: 5px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    .bill-header {
        font-size: 16px;
        font-weight: bold;
        color: #555;
        margin-bottom: 10px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .item-row {
        padding: 8px 0;
        border-bottom: 1px solid #eee;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .item-row:last-child {
        border-bottom: none;
    }
    .item-name {
        flex: 2;
        font-weight: 500;
    }
    .item-details {
        text-align: right;
        color: #666;
        font-size: 14px;
    }
    .bill-totals {
        margin-top: 15px;
        padding-top: 15px;
        border-top: 2px solid #ddd;
        font-weight: bold;
        text-align: center;
    }
    .profit-positive {
        color: #00a65a;
    }
    .profit-negative {
        color: #dd4b39;
    }
    .salesperson-totals {
        margin-top: 20px;
        padding: 15px;
        background-color: #3c8dbc;
        color: white;
        border-radius: 5px;
        font-size: 16px;
        text-align: center;
    }
    .loading-spinner {
        text-align: center;
        padding: 50px;
        font-size: 18px;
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
        </div>

        

        <div class="box-body">
            <div id="sales-data-container">
                <div class="loading-spinner">
                    <i class="fa fa-spinner fa-spin"></i> Loading sales data...
                </div>
            </div>
        </div>
    </div>
@endsection

@section('bot')
    <script src="{{ asset('assets/bower_components/moment/min/moment.min.js') }}"></script>
    <script src="{{ asset('assets/bower_components/bootstrap-daterangepicker/daterangepicker.js') }}"></script>
    <script src="{{ asset('assets/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js') }}"></script>

    <script>
        $(function() {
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

            // Load sales data function
            function loadSalesData() {
                $('#sales-data-container').html('<div class="loading-spinner"><i class="fa fa-spinner fa-spin"></i> Loading sales data...</div>');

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
                        displaySalesData(response.data);
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                        $('#sales-data-container').html('<div class="alert alert-danger">Error loading sales data. Please try again.</div>');
                    }
                });
            }

            // Display sales data
            function displaySalesData(salesData) {
                var html = '';

                if (!salesData || salesData.length === 0) {
                    html = '<div class="alert alert-info">No sales data found for the selected criteria.</div>';
                } else {
                    salesData.forEach(function(salesperson) {
                        html += '<div class="salesperson-section">';
                        html += '<div class="salesperson-header">Salesperson: ' + salesperson.user_name + '</div>';

                        salesperson.bills.forEach(function(bill) {
                            html += '<div class="bill-section">';
                            html += '<div class="bill-header">';
                            html += '<span>Bill #' + bill.bill_number + ' - ' + bill.customer_name + '</span>';
                            html += '<span style="font-size:12px;color:#999;">' + bill.date + '</span>';
                            html += '</div>';

                            bill.items.forEach(function(item) {
                                var profitClass = item.profit >= 0 ? 'profit-positive' : 'profit-negative';
                                
                                html += '<div class="item-row">';
                                html += '<div class="item-details">';
                                html += '- ' + item.product_name + ' – ' + item.qty + ' x PKR ' + parseFloat(item.price).toFixed(2);
                                html += ' = PKR ' + parseFloat(item.total).toFixed(2);
                                html += ' = <span class="' + profitClass + '">Profit: PKR ' + parseFloat(item.profit).toFixed(2) + '</span>';
                                html += '</div>';
                                html += '</div>';
                            });


                            var billProfitClass = bill.bill_profit >= 0 ? 'profit-positive' : 'profit-negative';
                            html += '<div class="bill-totals">';
                            html += '<div>Bill Total: PKR ' + parseFloat(bill.bill_total).toFixed(2) + '</div>';
                            html += '<div class="' + billProfitClass + '">Bill Profit: PKR ' + parseFloat(bill.bill_profit).toFixed(2) + '</div>';
                            html += '</div>';
                            
                            html += '</div>'; // Close bill-section
                        });

                        var totalProfitClass = salesperson.total_profit >= 0 ? 'profit-positive' : 'profit-negative';
                        html += '<div class="salesperson-totals">';
                        html += '<div>Total Sales: PKR ' + parseFloat(salesperson.total_sales).toFixed(2) + '</div>';
                        html += '<div>Total Profit: PKR ' + parseFloat(salesperson.total_profit).toFixed(2) + '</div>';
                        html += '</div>';

                        html += '</div>'; // Close salesperson-section
                    });
                }

                $('#sales-data-container').html(html);
            }
        });
    </script>
@endsection




second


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
    .salesperson-card {
        margin-bottom: 30px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    .salesperson-header {
        background: #3c8dbc;
        color: white;
        padding: 15px 20px;
        font-size: 18px;
        font-weight: bold;
    }
    .salesperson-body {
        padding: 20px;
    }
    .bill-card {
        margin-bottom: 20px;
        border: 1px solid #e0e0e0;
        border-radius: 5px;
        padding: 15px;
        background: #fafafa;
    }
    .bill-title {
        font-size: 16px;
        font-weight: bold;
        color: #333;
        margin-bottom: 10px;
        padding-bottom: 10px;
        border-bottom: 2px solid #ddd;
    }
    .product-item {
        padding: 8px 10px;
        margin-bottom: 5px;
        background: white;
        border-left: 3px solid #3c8dbc;
        font-size: 14px;
    }
    .product-name {
        font-weight: 500;
        color: #333;
        display: inline-block;
        min-width: 200px;
    }
    .product-calc {
        color: #666;
        display: inline-block;
    }
    .profit {
        font-weight: bold;
        margin-left: 10px;
    }
    .profit-positive {
        color: #00a65a;
    }
    .profit-negative {
        color: #dd4b39;
    }
    .bill-summary {
        margin-top: 15px;
        padding-top: 15px;
        border-top: 2px solid #ddd;
        background: white;
        padding: 10px;
        border-radius: 3px;
    }
    .bill-summary div {
        padding: 5px 0;
    }
    .salesperson-footer {
        background: #00a65a;
        color: white;
        padding: 15px 20px;
        font-size: 16px;
        font-weight: bold;
    }
    .no-data {
        text-align: center;
        padding: 40px;
        color: #999;
        font-size: 16px;
    }

    /* Print Styles */
    @media print {
        .box-header,
        .no-print {
            display: none !important;
        }
        
        .salesperson-card {
            page-break-inside: avoid;
            break-inside: avoid;
            box-shadow: none;
            border: 1px solid #ddd;
            margin-bottom: 20px;
        }
        
        .bill-card {
            page-break-inside: avoid;
            break-inside: avoid;
        }
        
        .salesperson-header {
            background: #3c8dbc !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        
        .salesperson-footer {
            background: #00a65a !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        
        .profit-positive {
            color: #00a65a !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        
        .profit-negative {
            color: #dd4b39 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        
        .product-item {
            border-left: 3px solid #3c8dbc !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        body {
            margin: 0;
            padding: 10px;
        }

        .box {
            box-shadow: none;
            border: none;
        }

        h3 {
            margin-top: 0;
        }
    }

    .print-header {
        display: none;
    }

    @media print {
        .print-header {
            display: block;
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #333;
        }
        
        .print-header h2 {
            margin: 0 0 5px 0;
            font-size: 24px;
        }
        
        .print-header p {
            margin: 5px 0;
            color: #666;
        }
    }
</style>

@section('top')
    <link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap-daterangepicker/daterangepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css') }}">
@endsection

@section('content')
    <div class="box box-success">
        <div class="box-header no-print">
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

        <div class="box-header no-print">
            <h3 class="box-title">Sale Order Tracking</h3>
        </div>

        @if (auth()->user()->role === 'admin')
            <div class="box-header no-print">
                <a href="{{ route('exportPDF.productKeluarAll') }}" class="btn btn-danger"><i class="fa fa-file-pdf-o"></i> Export PDF</a>
                <a href="{{ route('exportExcel.productKeluarAll') }}" class="btn btn-primary"><i class="fa fa-file-excel-o"></i> Export Excel</a>
                <button type="button" id="print-report" class="btn btn-success"><i class="fa fa-print"></i> Print Report</button>
            </div>
        @endif

        <!-- Print Header (Only visible when printing) -->
        <div class="print-header">
            <h2>Sales Order Tracking Report</h2>
            <p id="print-date-range"></p>
            <p id="print-salesperson"></p>
            <p>Generated on: <span id="print-generated-date"></span></p>
        </div>

        <div class="box-body">
            <div id="sales-data-container">
                <div style="text-align:center;padding:50px;">
                    <i class="fa fa-spinner fa-spin fa-3x"></i>
                    <p style="margin-top:20px;font-size:16px;">Loading sales data...</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Template for Salesperson Card (Hidden) -->
    <template id="salesperson-template">
        <div class="salesperson-card">
            <div class="salesperson-header">
                Salesperson: <span class="sp-name"></span>
            </div>
            <div class="salesperson-body">
                <!-- Bills will be inserted here -->
            </div>
            <div class="salesperson-footer">
                <div>Total Sales: PKR <span class="sp-total-sales"></span></div>
                <div>Total Profit: PKR <span class="sp-total-profit"></span></div>
            </div>
        </div>
    </template>

    <!-- Template for Bill Card (Hidden) -->
    <template id="bill-template">
        <div class="bill-card">
            <div class="bill-title">
                Bill #<span class="bill-number"></span> - <span class="bill-customer"></span>
                <span style="float:right;font-size:12px;color:#999;font-weight:normal;" class="bill-date"></span>
            </div>
            <div class="bill-products">
                <!-- Products will be inserted here -->
            </div>
            <div class="bill-summary">
                <div><strong>Bill Total: PKR <span class="bill-total"></span></strong></div>
                <div><strong>Bill Profit: PKR <span class="bill-profit"></span></strong></div>
            </div>
        </div>
    </template>

    <!-- Template for Product Item (Hidden) -->
    <template id="product-template">
        <div class="product-item">
            <span class="product-name"></span>
            <span class="product-calc"></span>
            <span class="profit"></span>
        </div>
    </template>
@endsection

@section('bot')
    <script src="{{ asset('assets/bower_components/moment/min/moment.min.js') }}"></script>
    <script src="{{ asset('assets/bower_components/bootstrap-daterangepicker/daterangepicker.js') }}"></script>
    <script src="{{ asset('assets/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js') }}"></script>

    <script>
        $(function() {
            loadSalesData();

            $('#apply-filters').on('click', function() {
                var fromDate = $('#from-date').val();
                var toDate = $('#to-date').val();

                if ((fromDate && !toDate) || (!fromDate && toDate)) {
                    alert('Please select both From and To dates or leave both empty');
                    return;
                }

                loadSalesData();
            });

            $('#reset-filters').on('click', function() {
                $('#salesperson').val('');
                $('#from-date').val('');
                $('#to-date').val('');
                loadSalesData();
            });

            $('#print-report').on('click', function() {
                updatePrintHeader();
                window.print();
            });

            function updatePrintHeader() {
                var fromDate = $('#from-date').val();
                var toDate = $('#to-date').val();
                var salesperson = $('#salesperson option:selected').text();
                
                // Set date range
                if (fromDate && toDate) {
                    $('#print-date-range').text('Date Range: ' + fromDate + ' to ' + toDate);
                } else {
                    $('#print-date-range').text('Date Range: All Time');
                }
                
                // Set salesperson
                if (salesperson && salesperson !== 'All Sales Persons') {
                    $('#print-salesperson').text('Salesperson: ' + salesperson);
                } else {
                    $('#print-salesperson').text('Salesperson: All Sales Persons');
                }
                
                // Set generated date
                var today = new Date();
                var dateString = today.toLocaleDateString('en-US', { 
                    year: 'numeric', 
                    month: 'long', 
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                });
                $('#print-generated-date').text(dateString);
            }

            function loadSalesData() {
                $('#sales-data-container').html('<div style="text-align:center;padding:50px;"><i class="fa fa-spinner fa-spin fa-3x"></i><p style="margin-top:20px;">Loading...</p></div>');

                var params = {};
                var salesperson = $('#salesperson').val();
                var fromDate = $('#from-date').val();
                var toDate = $('#to-date').val();

                if (salesperson) params.salesperson = salesperson;
                if (fromDate && toDate) {
                    params.from_date = fromDate;
                    params.to_date = toDate;
                }

                $.ajax({
                    url: "{{ route('api.apiTrackSales') }}",
                    type: 'GET',
                    data: params,
                    success: function(response) {
                        displaySalesData(response.data);
                    },
                    error: function() {
                        $('#sales-data-container').html('<div class="alert alert-danger">Error loading data.</div>');
                    }
                });
            }

            function displaySalesData(salesData) {
                var container = $('#sales-data-container');
                container.empty();

                if (!salesData || salesData.length === 0) {
                    container.html('<div class="no-data"><i class="fa fa-info-circle fa-3x"></i><p>No sales data found.</p></div>');
                    return;
                }

                salesData.forEach(function(sp) {
                    var spCard = createSalespersonCard(sp);
                    container.append(spCard);
                });
            }

            function createSalespersonCard(sp) {
                var template = $('#salesperson-template').html();
                var $card = $(template);

                $card.find('.sp-name').text(sp.user_name);
                $card.find('.sp-total-sales').text(parseFloat(sp.total_sales).toFixed(2));
                $card.find('.sp-total-profit').text(parseFloat(sp.total_profit).toFixed(2));
                
                var profitClass = sp.total_profit >= 0 ? 'profit-positive' : 'profit-negative';
                $card.find('.sp-total-profit').addClass(profitClass);

                var billsContainer = $card.find('.salesperson-body');
                
                sp.bills.forEach(function(bill) {
                    var billCard = createBillCard(bill);
                    billsContainer.append(billCard);
                });

                return $card;
            }

            function createBillCard(bill) {
                var template = $('#bill-template').html();
                var $bill = $(template);

                $bill.find('.bill-number').text(bill.bill_number);
                $bill.find('.bill-customer').text(bill.customer_name);
                $bill.find('.bill-date').text(bill.date);
                $bill.find('.bill-total').text(parseFloat(bill.bill_total).toFixed(2));
                $bill.find('.bill-profit').text(parseFloat(bill.bill_profit).toFixed(2));

                var profitClass = bill.bill_profit >= 0 ? 'profit-positive' : 'profit-negative';
                $bill.find('.bill-profit').addClass(profitClass);

                var productsContainer = $bill.find('.bill-products');

                bill.items.forEach(function(item) {
                    var productItem = createProductItem(item);
                    productsContainer.append(productItem);
                });

                return $bill;
            }

            function createProductItem(item) {
                var template = $('#product-template').html();
                var $product = $(template);

                $product.find('.product-name').text('- ' + item.product_name);
                
                var calc = item.qty + ' x PKR ' + parseFloat(item.price).toFixed(2) + 
                          ' = PKR ' + parseFloat(item.total).toFixed(2);
                $product.find('.product-calc').text(calc);

                var profitText = 'Profit: PKR ' + parseFloat(item.profit).toFixed(2);
                var profitClass = item.profit >= 0 ? 'profit-positive' : 'profit-negative';
                $product.find('.profit').text(profitText).addClass(profitClass);

                return $product;
            }
        });
    </script>
@endsection


third with Report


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
    .salesperson-card {
        margin-bottom: 30px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    .salesperson-header {
        background: #3c8dbc;
        color: white;
        padding: 15px 20px;
        font-size: 18px;
        font-weight: bold;
    }
    .salesperson-body {
        padding: 20px;
    }
    .bill-card {
        margin-bottom: 20px;
        border: 1px solid #e0e0e0;
        border-radius: 5px;
        padding: 15px;
        background: #fafafa;
    }
    .bill-title {
        font-size: 16px;
        font-weight: bold;
        color: #333;
        margin-bottom: 10px;
        padding-bottom: 10px;
        border-bottom: 2px solid #ddd;
    }
    .product-item {
        padding: 8px 10px;
        margin-bottom: 5px;
        background: white;
        border-left: 3px solid #3c8dbc;
        font-size: 14px;
    }
    .product-name {
        font-weight: 500;
        color: #333;
        display: inline-block;
        min-width: 200px;
    }
    .product-calc {
        color: #666;
        display: inline-block;
    }
    .profit {
        font-weight: bold;
        margin-left: 10px;
    }
    .profit-positive {
        color: #00a65a;
    }
    .profit-negative {
        color: #dd4b39;
    }
    .bill-summary {
        margin-top: 15px;
        padding-top: 15px;
        border-top: 2px solid #ddd;
        background: white;
        padding: 10px;
        border-radius: 3px;
    }
    .bill-summary div {
        padding: 5px 0;
    }
    .salesperson-footer {
        background: #00a65a;
        color: white;
        padding: 15px 20px;
        font-size: 16px;
        font-weight: bold;
    }
    .no-data {
        text-align: center;
        padding: 40px;
        color: #999;
        font-size: 16px;
    }

    .print-header {
        display: none;
    }

    /* Print Styles */
    @media print {
        .box-header,
        .no-print {
            display: none !important;
        }

        .print-header {
            display: block !important;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 30px;
            margin: -10px -10px 30px -10px;
            text-align: center;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        
        .print-header h1 {
            margin: 0 0 20px 0;
            font-size: 32px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        
        .print-info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            max-width: 600px;
            margin: 20px auto 0;
            text-align: left;
        }
        
        .print-info-item {
            background: rgba(255, 255, 255, 0.15);
            padding: 12px 15px;
            border-radius: 5px;
            backdrop-filter: blur(10px);
        }
        
        .print-info-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: 0.9;
            margin-bottom: 5px;
        }
        
        .print-info-value {
            font-size: 16px;
            font-weight: bold;
        }

        .print-summary-section {
            background: #f8f9fa;
            padding: 20px;
            margin: 30px 0;
            border-radius: 8px;
            border: 2px solid #3c8dbc;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .print-summary-title {
            font-size: 20px;
            font-weight: bold;
            color: #3c8dbc;
            margin-bottom: 15px;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .summary-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-top: 15px;
        }

        .stat-box {
            background: white;
            padding: 15px;
            border-radius: 5px;
            text-align: center;
            border: 1px solid #ddd;
        }

        .stat-label {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 24px;
            font-weight: bold;
            color: #333;
        }

        .stat-value.positive {
            color: #00a65a !important;
        }

        .stat-value.negative {
            color: #dd4b39 !important;
        }
        
        .salesperson-card {
            page-break-inside: avoid;
            break-inside: avoid;
            box-shadow: none;
            border: 1px solid #ddd;
            margin-bottom: 20px;
        }
        
        .bill-card {
            page-break-inside: avoid;
            break-inside: avoid;
        }
        
        .salesperson-header {
            background: #3c8dbc !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        
        .salesperson-footer {
            background: #00a65a !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        
        .profit-positive {
            color: #00a65a !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        
        .profit-negative {
            color: #dd4b39 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        
        .product-item {
            border-left: 3px solid #3c8dbc !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        body {
            margin: 0;
            padding: 10px;
        }

        .box {
            box-shadow: none;
            border: none;
        }

        h3 {
            margin-top: 0;
        }

        .print-divider {
            border: none;
            height: 2px;
            background: linear-gradient(90deg, transparent, #3c8dbc, transparent);
            margin: 30px 0;
        }
    }
</style>

@section('top')
    <link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap-daterangepicker/daterangepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css') }}">
@endsection

@section('content')
    <div class="box box-success">
        <div class="box-header no-print">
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

        <div class="box-header no-print">
            <h3 class="box-title">Sale Order Tracking</h3>
        </div>

        @if (auth()->user()->role === 'admin')
            <div class="box-header no-print">
                <a href="{{ route('exportPDF.productKeluarAll') }}" class="btn btn-danger"><i class="fa fa-file-pdf-o"></i> Export PDF</a>
                <a href="{{ route('exportExcel.productKeluarAll') }}" class="btn btn-primary"><i class="fa fa-file-excel-o"></i> Export Excel</a>
                <button type="button" id="print-report" class="btn btn-success"><i class="fa fa-print"></i> Print Report</button>
            </div>
        @endif

        <!-- Print Header (Only visible when printing) -->
        <div class="print-header">
            <h1>Sales Order Tracking Report</h1>
            <div class="print-info-grid">
                <div class="print-info-item">
                    <div class="print-info-label">Date Range</div>
                    <div class="print-info-value" id="print-date-range"></div>
                </div>
                <div class="print-info-item">
                    <div class="print-info-label">Salesperson</div>
                    <div class="print-info-value" id="print-salesperson"></div>
                </div>
                <div class="print-info-item">
                    <div class="print-info-label">Generated On</div>
                    <div class="print-info-value" id="print-generated-date"></div>
                </div>
                <div class="print-info-item">
                    <div class="print-info-label">Report Type</div>
                    <div class="print-info-value">Complete Sales Analysis</div>
                </div>
            </div>
        </div>

        <!-- Print Summary Section -->
        <div class="print-summary-section">
            <div class="print-summary-title">Executive Summary</div>
            <div class="summary-stats">
                <div class="stat-box">
                    <div class="stat-label">Total Salespersons</div>
                    <div class="stat-value" id="total-salespersons">0</div>
                </div>
                <div class="stat-box">
                    <div class="stat-label">Total Sales (PKR)</div>
                    <div class="stat-value" id="total-sales-amount">0.00</div>
                </div>
                <div class="stat-box">
                    <div class="stat-label">Total Profit (PKR)</div>
                    <div class="stat-value" id="total-profit-amount">0.00</div>
                </div>
            </div>
        </div>

        <hr class="print-divider">

        <div class="box-body">
            <div id="sales-data-container">
                <div style="text-align:center;padding:50px;">
                    <i class="fa fa-spinner fa-spin fa-3x"></i>
                    <p style="margin-top:20px;font-size:16px;">Loading sales data...</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Template for Salesperson Card (Hidden) -->
    <template id="salesperson-template">
        <div class="salesperson-card">
            <div class="salesperson-header">
                Salesperson: <span class="sp-name"></span>
            </div>
            <div class="salesperson-body">
                <!-- Bills will be inserted here -->
            </div>
            <div class="salesperson-footer">
                <div>Total Sales: PKR <span class="sp-total-sales"></span></div>
                <div>Total Profit: PKR <span class="sp-total-profit"></span></div>
            </div>
        </div>
    </template>

    <!-- Template for Bill Card (Hidden) -->
    <template id="bill-template">
        <div class="bill-card">
            <div class="bill-title">
                Bill #<span class="bill-number"></span> - <span class="bill-customer"></span>
                <span style="float:right;font-size:12px;color:#999;font-weight:normal;" class="bill-date"></span>
            </div>
            <div class="bill-products">
                <!-- Products will be inserted here -->
            </div>
            <div class="bill-summary">
                <div><strong>Bill Total: PKR <span class="bill-total"></span></strong></div>
                <div><strong>Bill Profit: PKR <span class="bill-profit"></span></strong></div>
            </div>
        </div>
    </template>

    <!-- Template for Product Item (Hidden) -->
    <template id="product-template">
        <div class="product-item">
            <span class="product-name"></span>
            <span class="product-calc"></span>
            <span class="profit"></span>
        </div>
    </template>
@endsection

@section('bot')
    <script src="{{ asset('assets/bower_components/moment/min/moment.min.js') }}"></script>
    <script src="{{ asset('assets/bower_components/bootstrap-daterangepicker/daterangepicker.js') }}"></script>
    <script src="{{ asset('assets/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js') }}"></script>

    <script>
        $(function() {
            loadSalesData();

            $('#apply-filters').on('click', function() {
                var fromDate = $('#from-date').val();
                var toDate = $('#to-date').val();

                if ((fromDate && !toDate) || (!fromDate && toDate)) {
                    alert('Please select both From and To dates or leave both empty');
                    return;
                }

                loadSalesData();
            });

            $('#reset-filters').on('click', function() {
                $('#salesperson').val('');
                $('#from-date').val('');
                $('#to-date').val('');
                loadSalesData();
            });

            $('#print-report').on('click', function() {
                updatePrintHeader();
                updatePrintSummary();
                window.print();
            });

            function updatePrintHeader() {
                var fromDate = $('#from-date').val();
                var toDate = $('#to-date').val();
                var salesperson = $('#salesperson option:selected').text();
                
                // Set date range
                if (fromDate && toDate) {
                    $('#print-date-range').text(fromDate + ' to ' + toDate);
                } else {
                    $('#print-date-range').text('All Time');
                }
                
                // Set salesperson
                if (salesperson && salesperson !== 'All Sales Persons') {
                    $('#print-salesperson').text(salesperson);
                } else {
                    $('#print-salesperson').text('All Sales Persons');
                }
                
                // Set generated date
                var today = new Date();
                var dateString = today.toLocaleDateString('en-US', { 
                    year: 'numeric', 
                    month: 'short', 
                    day: 'numeric'
                }) + ' at ' + today.toLocaleTimeString('en-US', {
                    hour: '2-digit', 
                    minute: '2-digit'
                });
                $('#print-generated-date').text(dateString);
            }

            function updatePrintSummary() {
                var totalSalespersons = $('.salesperson-card').length;
                var totalSales = 0;
                var totalProfit = 0;

                $('.salesperson-card').each(function() {
                    var sales = parseFloat($(this).find('.sp-total-sales').text()) || 0;
                    var profit = parseFloat($(this).find('.sp-total-profit').text()) || 0;
                    totalSales += sales;
                    totalProfit += profit;
                });

                $('#total-salespersons').text(totalSalespersons);
                $('#total-sales-amount').text(totalSales.toFixed(2));
                $('#total-profit-amount').text(totalProfit.toFixed(2));

                // Add color class based on profit
                if (totalProfit >= 0) {
                    $('#total-profit-amount').removeClass('negative').addClass('positive');
                } else {
                    $('#total-profit-amount').removeClass('positive').addClass('negative');
                }
            }

            function loadSalesData() {
                $('#sales-data-container').html('<div style="text-align:center;padding:50px;"><i class="fa fa-spinner fa-spin fa-3x"></i><p style="margin-top:20px;">Loading...</p></div>');

                var params = {};
                var salesperson = $('#salesperson').val();
                var fromDate = $('#from-date').val();
                var toDate = $('#to-date').val();

                if (salesperson) params.salesperson = salesperson;
                if (fromDate && toDate) {
                    params.from_date = fromDate;
                    params.to_date = toDate;
                }

                $.ajax({
                    url: "{{ route('api.apiTrackSales') }}",
                    type: 'GET',
                    data: params,
                    success: function(response) {
                        displaySalesData(response.data);
                    },
                    error: function() {
                        $('#sales-data-container').html('<div class="alert alert-danger">Error loading data.</div>');
                    }
                });
            }

            function displaySalesData(salesData) {
                var container = $('#sales-data-container');
                container.empty();

                if (!salesData || salesData.length === 0) {
                    container.html('<div class="no-data"><i class="fa fa-info-circle fa-3x"></i><p>No sales data found.</p></div>');
                    return;
                }

                salesData.forEach(function(sp) {
                    var spCard = createSalespersonCard(sp);
                    container.append(spCard);
                });
            }

            function createSalespersonCard(sp) {
                var template = $('#salesperson-template').html();
                var $card = $(template);

                $card.find('.sp-name').text(sp.user_name);
                $card.find('.sp-total-sales').text(parseFloat(sp.total_sales).toFixed(2));
                $card.find('.sp-total-profit').text(parseFloat(sp.total_profit).toFixed(2));
                
                var profitClass = sp.total_profit >= 0 ? 'profit-positive' : 'profit-negative';
                $card.find('.sp-total-profit').addClass(profitClass);

                var billsContainer = $card.find('.salesperson-body');
                
                sp.bills.forEach(function(bill) {
                    var billCard = createBillCard(bill);
                    billsContainer.append(billCard);
                });

                return $card;
            }

            function createBillCard(bill) {
                var template = $('#bill-template').html();
                var $bill = $(template);

                $bill.find('.bill-number').text(bill.bill_number);
                $bill.find('.bill-customer').text(bill.customer_name);
                $bill.find('.bill-date').text(bill.date);
                $bill.find('.bill-total').text(parseFloat(bill.bill_total).toFixed(2));
                $bill.find('.bill-profit').text(parseFloat(bill.bill_profit).toFixed(2));

                var profitClass = bill.bill_profit >= 0 ? 'profit-positive' : 'profit-negative';
                $bill.find('.bill-profit').addClass(profitClass);

                var productsContainer = $bill.find('.bill-products');

                bill.items.forEach(function(item) {
                    var productItem = createProductItem(item);
                    productsContainer.append(productItem);
                });

                return $bill;
            }

            function createProductItem(item) {
                var template = $('#product-template').html();
                var $product = $(template);

                $product.find('.product-name').text('- ' + item.product_name);
                
                var calc = item.qty + ' x PKR ' + parseFloat(item.price).toFixed(2) + 
                          ' = PKR ' + parseFloat(item.total).toFixed(2);
                $product.find('.product-calc').text(calc);

                var profitText = 'Profit: PKR ' + parseFloat(item.profit).toFixed(2);
                var profitClass = item.profit >= 0 ? 'profit-positive' : 'profit-negative';
                $product.find('.profit').text(profitText).addClass(profitClass);

                return $product;
            }
        });
    </script>
@endsection