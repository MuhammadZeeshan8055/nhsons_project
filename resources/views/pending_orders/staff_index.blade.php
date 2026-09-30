@extends('layouts.master')

@section('top')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/select2/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/dist/css/alt/AdminLTE-select2.min.css') }}">
    <style>
        .staff-orders-page .box-header {
            padding-bottom: 8px;
        }
        .staff-orders-page .add-order-btn {
            display: block;
            width: 100%;
            height: 48px;
            font-size: 16px;
            margin-bottom: 8px;
        }
        .staff-orders-page .help-block {
            margin: 0 0 8px;
            font-size: 13px;
        }
        .staff-orders-page .orders-filter {
            margin-bottom: 12px;
            max-width: 360px;
        }
        .staff-orders-page .orders-filter label {
            display: block;
            margin-bottom: 4px;
            font-size: 13px;
            font-weight: 600;
        }
        .staff-orders-page #orders-date-range {
            cursor: pointer;
            background: #fff;
            height: 40px;
        }
        .staff-orders-page .orders-count {
            margin: 0 0 12px;
            font-size: 13px;
            color: #666;
        }
        /* Hide wide table on phones; show cards instead */
        .staff-orders-page .orders-table-wrap {
            display: none;
        }
        .staff-orders-page .orders-cards {
            display: block;
        }
        .order-card {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 14px;
            margin-bottom: 12px;
            background: #fff;
        }
        /* Compact 2-col header on View Order so more products fit */
        #view-pending-body .view-order-meta {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px 12px;
            margin-bottom: 8px;
        }
        #view-pending-body .view-order-meta .meta-item {
            margin: 0;
            min-width: 0;
        }
        #view-pending-body .view-order-meta .meta-item-full {
            grid-column: 1 / -1;
        }
        #view-pending-body .view-order-meta label {
            display: block;
            margin: 0 0 2px;
            font-size: 12px;
            font-weight: 600;
            color: #555;
        }
        #view-pending-body .view-order-meta .form-control {
            height: 34px;
            padding: 4px 8px;
            font-size: 13px;
        }
        #view-pending-body .view-product-item {
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            padding: 8px 10px;
            margin-bottom: 6px;
        }
        #view-pending-body .view-order-totals {
            margin-top: 12px;
            padding-top: 10px;
            border-top: 1px solid #eee;
        }
        #view-pending-body .view-order-totals .totals-heading {
            display: block;
            font-size: 15px;
            font-weight: 700;
            margin: 0 0 10px;
        }
        #view-pending-body .view-totals-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
        }
        #view-pending-body .view-totals-row label {
            flex: 0 0 130px;
            margin: 0;
            font-size: 13px;
            font-weight: 700;
            text-align: right;
            color: #222;
        }
        #view-pending-body .view-totals-row .form-control {
            flex: 1;
            min-width: 0;
            height: 34px;
            padding: 4px 8px;
            font-size: 13px;
        }
        @media (max-width: 420px) {
            #view-pending-body .view-totals-row {
                flex-direction: column;
                align-items: stretch;
                gap: 4px;
            }
            #view-pending-body .view-totals-row label {
                flex: none;
                text-align: left;
            }
        }
        .order-card-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 8px;
            margin-bottom: 8px;
        }
        .order-card-bill {
            font-size: 16px;
            font-weight: 700;
            color: #222;
            word-break: break-all;
        }
        .order-card-meta {
            font-size: 13px;
            color: #666;
            line-height: 1.5;
            margin-bottom: 10px;
        }
        .order-card-meta strong {
            color: #333;
        }
        .order-card-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .order-card-actions .btn {
            flex: 1;
            min-width: 90px;
            height: 40px;
            font-size: 14px;
        }
        .orders-empty {
            text-align: center;
            padding: 28px 12px;
            color: #888;
            font-size: 14px;
        }
        @media (min-width: 768px) {
            .staff-orders-page .add-order-btn {
                display: inline-block;
                width: auto;
                min-width: 200px;
            }
            .staff-orders-page .orders-table-wrap {
                display: block;
            }
            .staff-orders-page .orders-cards {
                display: none;
            }
        }
        @media (max-width: 767px) {
            .daterangepicker {
                left: 8px !important;
                right: 8px !important;
                width: auto !important;
                max-width: calc(100vw - 16px);
                padding: 8px !important;
            }
            /* One month only — two stacked calendars cover the list */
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
        /* Full-screen view modal on mobile */
        @media (max-width: 767px) {
            #view-pending-form .modal-dialog {
                margin: 0;
                width: 100%;
            }
            #view-pending-form .modal-content {
                border-radius: 0;
                min-height: 100vh;
            }
            #view-pending-form .modal-body {
                font-size: 15px;
            }
            #view-pending-form .form-control {
                font-size: 16px;
                height: 42px;
            }
        }
    </style>
@endsection

@section('content')
    <div class="staff-orders-page">
        <div class="box box-success">
            <div class="box-header">
                <h3 class="box-title">My Sale Orders</h3>
            </div>
            <div class="box-header">
                <button type="button" onclick="addForm()" class="btn btn-success add-order-btn">
                    <i class="fa fa-plus"></i> Add New Sale Order
                </button>
                <p class="help-block">Orders you submit stay <strong>Pending</strong> until admin approves them.</p>
            </div>
            <div class="box-body">
                <div class="orders-filter">
                    <label for="orders-date-range">Date</label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        <input type="text" id="orders-date-range" class="form-control" readonly
                               value="{{ date('m/d/Y') }} - {{ date('m/d/Y') }}">
                    </div>
                </div>
                <p class="orders-count" id="orders-count">Today</p>
                <div class="orders-cards" id="orders-cards">
                    <div class="orders-empty">Loading orders…</div>
                </div>
                <div class="orders-table-wrap table-responsive">
                    <table id="pending-orders-table" class="table table-bordered table-hover table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Bill Number</th>
                                <th>Customer</th>
                                <th>Grand Total</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @include('pending_orders.form')
@endsection

@section('bot')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <script src="{{ asset('assets/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/select2/select2.full.min.js') }}"></script>

    <script>
        var save_method = 'add';
        var ordersFromDate = '{{ date('Y-m-d') }}';
        var ordersToDate = '{{ date('Y-m-d') }}';
        var categoryOptionsHtml = `@foreach($categories as $id => $name)<option value="{{ $id }}">{{ $name }}</option>@endforeach`;
        var productOptionsHtml = `@foreach($products as $id => $name)<option value="{{ $id }}">{{ $name }}</option>@endforeach`;

        function renumberProductCards() {
            $('#product-wrapper .product-row').each(function () {
                updateProductRowSummary($(this));
            });
            updateProductsCount();
        }

        function initSelect2($elements) {
            var $targets = $elements && $elements.length
                ? $elements
                : $('#modal-form select.select');

            $targets.each(function () {
                var $el = $(this);
                if ($el.hasClass('select2-hidden-accessible')) {
                    $el.off('.select2').select2('destroy');
                }
                $el.select2({
                    width: '100%',
                    allowClear: true,
                    minimumResultsForSearch: 0,
                    placeholder: $el.find('option[value=""]').first().text() || 'Search...',
                    dropdownParent: $('body')
                });
            });
        }

        // Bootstrap modal steals focus from Select2 search box — allow typing
        if ($.fn.modal && $.fn.modal.Constructor) {
            $.fn.modal.Constructor.prototype.enforceFocus = function () {};
        }

        function fillNextBillNumber(userId) {
            $.get("{{ url('api/next-bill-number') }}", { user_id: userId || '{{ auth()->id() }}' }, function (res) {
                if (res && res.bill_number) {
                    $('#bill_number').val(res.bill_number);
                }
            });
        }

        function addForm() {
            save_method = 'add';
            $('input[name=_method]').val('POST');
            $('#modal-form form')[0].reset();
            $('#id').val('');
            $('#user_id').val('{{ auth()->id() }}');
            $('#salesperson_display').val('{{ auth()->user()->name }}');
            $('#salesperson_display_text').text('{{ auth()->user()->name }}');
            $('#product-wrapper').empty();
            appendProductRow(null);
            $('#grand-total').text('0.00');
            syncFooterGrandTotal();
            $('#total_due').val('');
            $('#total_remaining').val('');
            resetPaymentSelection();
            fillNextBillNumber('{{ auth()->id() }}');
            var today = '{{ date('Y-m-d') }}';
            $('#tanggal').val(today).datepicker('update');
            $('#modal-form').modal('show');
            $('.modal-title').text('Add New Sale Order');
        }

        function viewPending(id) {
            $.get("{{ url('pending-orders') }}/" + id, function (data) {
                var paymentLabel = data.payment_received_label
                    || formatPaymentSplitsLabel(data.payment_splits)
                    || formatPaymentReceived(data.payment_method, data.payment_account)
                    || '—';
                var html = `
                    <div class="view-order-meta">
                        <div class="meta-item">
                            <label>Date</label>
                            <input class="form-control" value="${data.tanggal}" readonly>
                        </div>
                        <div class="meta-item">
                            <label>Bill Number</label>
                            <input class="form-control" value="${data.bill_number}" readonly>
                        </div>
                        <div class="meta-item">
                            <label>Customer</label>
                            <input class="form-control" value="${data.customer_name || ''}" readonly>
                        </div>
                        <div class="meta-item">
                            <label>Sales Person</label>
                            <input class="form-control" value="${data.salesperson_name || ''}" readonly>
                        </div>
                    </div>
                    <hr style="margin:10px 0;">
                    <strong>Products</strong>
                    <div style="margin-top:6px;">`;
                (data.items || []).forEach(function (item, idx) {
                    html += `<div class="view-product-item">
                        <div><strong>${idx + 1}. ${item.product_name || ''}</strong></div>
                        <div style="font-size:12px;color:#666;margin-top:2px;">
                            ${item.category_name || ''} · Qty ${item.qty} · Price ${item.price} · Total ${item.total}
                        </div>
                    </div>`;
                });
                html += `</div>`;
                if (data.rejection_reason) {
                    html += `<p style="margin-top:8px;font-size:13px;"><strong>Rejection reason:</strong> ${data.rejection_reason}</p>`;
                }
                html += `
                    <div class="view-order-totals">
                        <strong class="totals-heading">Order Summary</strong>
                        <div class="view-totals-row">
                            <label>Status</label>
                            <input class="form-control" value="${data.status || ''}" readonly>
                        </div>
                        <div class="view-totals-row">
                            <label>Total Paid</label>
                            <input class="form-control" value="${data.total_paid}" readonly>
                        </div>
                        <div class="view-totals-row">
                            <label>Grand Total</label>
                            <input class="form-control" value="${data.grand_total}" readonly>
                        </div>
                        <div class="view-totals-row">
                            <label>Payment received by</label>
                            <input class="form-control" value="${paymentLabel}" readonly>
                        </div>
                    </div>`;
                $('#view-pending-body').html(html);
                $('#view-pending-footer').html(buildViewOrderFooter(data));
                $('#view-pending-form').modal('show');
            });
        }

        function editPending(id) {
            save_method = 'edit';
            $('input[name=_method]').val('PUT');
            $.get("{{ url('pending-orders') }}/" + id, function (data) {
                // Staff: pending only. Approved payment edit is admin-only for now.
                if (data.status !== 'pending') {
                    swal('Oops...', 'Only pending orders can be edited.', 'warning');
                    return;
                }
                $('#id').val(data.id);
                $('#tanggal').val(data.tanggal);
                $('#bill_number').val(data.bill_number);
                $('#customer_id').val(data.customer_id);
                $('#user_id').val(data.user_id);
                $('#salesperson_display').val(data.salesperson_name || '{{ auth()->user()->name }}');
                $('#salesperson_display_text').text(data.salesperson_name || '{{ auth()->user()->name }}');
                $('#total_paid').val(data.total_paid);
                $('#grand-total').text(parseFloat(data.grand_total).toFixed(2));
                syncFooterGrandTotal();
                setPaymentSplits(data.payment_splits || []);
                if (!(data.payment_splits || []).length && data.payment_method) {
                    setPaymentSelection(data.payment_method, data.payment_account, data.total_paid);
                }

                $('#product-wrapper').empty();
                (data.items || []).forEach(function (item) {
                    appendProductRow(item);
                });
                if (!(data.items || []).length) {
                    appendProductRow(null);
                }
                renumberProductCards();
                // Keep list compact: only last product expanded
                collapseAllProductRows();
                $('#product-wrapper .product-row').last().addClass('is-expanded');
                $('#product-wrapper .product-row').each(function () {
                    updateProductRowSummary($(this));
                });

                $.get("{{ url('ledgers-by-customer') }}/" + data.customer_id, function (resp) {
                    $('#total_due').val(resp.total_due);
                    updateTotalRemaining();
                });

                $('#modal-form').modal('show');
                $('.modal-title').text('Edit Sale Order');
            });
        }

        function cancelPending(id) {
            swal({
                title: 'Cancel this order?',
                text: 'This pending sale order will be deleted.',
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dd4b39',
                confirmButtonText: 'Yes, cancel it',
                useRejections: false
            }).then(function (result) {
                if (!(result && (result.value === true || result === true))) {
                    return;
                }
                $.ajax({
                    url: "{{ url('pending-orders') }}/" + id,
                    type: 'POST',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    data: { _method: 'DELETE', _token: '{{ csrf_token() }}' },
                    success: function (data) {
                        reloadOrders();
                        swal('Cancelled!', data.message, 'success');
                    },
                    error: function (xhr) {
                        swal('Error!', (xhr.responseJSON && xhr.responseJSON.message) || 'Failed', 'error');
                    }
                });
            });
        }

        function appendProductRow(item) {
            var row = `
                <div class="product-card product-row is-expanded">
                    <div class="product-card-head">
                        <button type="button" class="product-toggle">
                            <span class="product-card-title">Product</span>
                            <span class="product-card-summary">Tap to edit</span>
                        </button>
                        <button type="button" class="remove-row" title="Remove product">&times;</button>
                    </div>
                    <div class="product-card-body">
                        <div class="so-field">
                            <label class="so-label">Category</label>
                            <select name="category_id[]" class="form-control select category-select" required>
                                <option value="">Choose Category</option>
                                ${categoryOptionsHtml}
                            </select>
                        </div>
                        <div class="so-field">
                            <label class="so-label">Product</label>
                            <select name="product_id[]" class="form-control select product-select" required>
                                <option value="">Choose Product</option>
                                ${productOptionsHtml}
                            </select>
                        </div>
                        <input type="hidden" name="cost_price[]" class="cost-price-input" value="0">
                        <div class="so-row-3">
                            <div class="so-field">
                                <label class="so-label">Qty</label>
                                <input type="number" step="any" name="qty[]" class="form-control" placeholder="Qty" required inputmode="numeric">
                            </div>
                            <div class="so-field">
                                <label class="so-label">Price</label>
                                <input type="number" step="any" name="price[]" class="form-control" placeholder="Price" required inputmode="decimal">
                            </div>
                            <div class="so-field">
                                <label class="so-label">Total</label>
                                <input type="number" step="any" name="total[]" class="form-control" placeholder="Total" required inputmode="decimal">
                            </div>
                        </div>
                        <button type="button" class="btn btn-success confirm-product">
                            <i class="fa fa-check"></i> Confirm product
                        </button>
                    </div>
                </div>`;
            collapseAllProductRows();
            $('#product-wrapper').append(row);
            var $row = $('#product-wrapper .product-row').last();
            if (item) {
                $row.find('.category-select').val(item.category_id);
                $row.find('.product-select').val(item.product_id);
                $row.find('.cost-price-input').val(item.cost_price || 0);
                $row.find('input[name="qty[]"]').val(item.qty);
                $row.find('input[name="price[]"]').val(item.price);
                $row.find('input[name="total[]"]').val(item.total);
                $row.addClass('is-confirmed');
            }
            renumberProductCards();
            updateProductRowSummary($row);
        }

        function updateTotalRemaining() {
            var grandTotal = parseFloat($('#grand-total').text().trim()) || 0;
            var totalPaid = parseFloat($('#total_paid').val()) || 0;
            var adjust = (typeof getSaleAdjustAmount === 'function') ? getSaleAdjustAmount() : 0;
            var totalDue = parseFloat($('#total_due').val()) || 0;
            $('#total_remaining').val(((grandTotal - totalPaid - adjust) + totalDue).toFixed(2));
        }

        function updateGrandTotal() {
            var grandTotal = 0;
            $('#modal-form input[name="total[]"]').each(function () {
                grandTotal += parseFloat($(this).val()) || 0;
            });
            $('#grand-total').text(grandTotal.toFixed(2));
            syncFooterGrandTotal();
            updateTotalRemaining();
        }

        function orderActionButtons(row, extraClass) {
            extraClass = extraClass || '';
            var actions = '<button type="button" class="btn btn-primary ' + extraClass + '" onclick="viewPending(' + row.id + ')"><i class="fa fa-eye"></i> View</button> ';
            if (row.can_edit) {
                actions += '<button type="button" class="btn btn-warning ' + extraClass + '" onclick="editPending(' + row.id + ')"><i class="fa fa-edit"></i> Edit</button> ';
            }
            if (row.can_cancel) {
                actions += '<button type="button" class="btn btn-danger ' + extraClass + '" onclick="cancelPending(' + row.id + ')"><i class="fa fa-trash"></i> Cancel</button>';
            }
            return actions;
        }

        function buildOrderCard(row) {
            var statusHtml = row.status_label || row.status || '';
            return '<div class="order-card">' +
                '<div class="order-card-top">' +
                    '<div class="order-card-bill">#' + (row.bill_number || '') + '</div>' +
                    '<div>' + statusHtml + '</div>' +
                '</div>' +
                '<div class="order-card-meta">' +
                    '<div><strong>Customer:</strong> ' + (row.customer_name || '') + '</div>' +
                    '<div><strong>Total:</strong> PKR ' + (row.grand_total || '0') + '</div>' +
                    '<div><strong>Date:</strong> ' + (row.tanggal || '') + '</div>' +
                '</div>' +
                '<div class="order-card-actions">' + orderActionButtons(row) + '</div>' +
            '</div>';
        }

        function buildOrderRow(row, index) {
            return '<tr>' +
                '<td>' + (index + 1) + '</td>' +
                '<td>' + (row.bill_number || '') + '</td>' +
                '<td>' + (row.customer_name || '') + '</td>' +
                '<td>' + (row.grand_total || '0') + '</td>' +
                '<td>' + (row.tanggal || '') + '</td>' +
                '<td>' + (row.status_label || '') + '</td>' +
                '<td>' + orderActionButtons(row, 'btn-xs') + '</td>' +
            '</tr>';
        }

        function parseYmd(s) {
            var p = (s || '').split('-');
            if (p.length !== 3) return new Date();
            return new Date(parseInt(p[0], 10), parseInt(p[1], 10) - 1, parseInt(p[2], 10));
        }

        function formatShortDate(ymd) {
            var months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            var d = parseYmd(ymd);
            return months[d.getMonth()] + ' ' + d.getDate() + ', ' + d.getFullYear();
        }

        function renderOrders(json) {
            var data = (json && json.data) ? json.data : [];
            var countLabel = data.length + (data.length === 1 ? ' order' : ' orders');
            var today = '{{ date('Y-m-d') }}';
            if (ordersFromDate === ordersToDate) {
                var dayLabel = ordersFromDate === today ? 'Today' : formatShortDate(ordersFromDate);
                $('#orders-count').text(dayLabel + ' · ' + countLabel);
            } else {
                $('#orders-count').text(formatShortDate(ordersFromDate) + ' – ' + formatShortDate(ordersToDate) + ' · ' + countLabel);
            }

            var $wrap = $('#orders-cards');
            var $tbody = $('#pending-orders-table tbody');
            if (!data.length) {
                $wrap.html('<div class="orders-empty">No sale orders for this date.<br>Tap “Add New Sale Order” to create one.</div>');
                $tbody.html('<tr><td colspan="7" class="text-center">No sale orders for this date.</td></tr>');
                return;
            }
            var cards = '';
            var rows = '';
            data.forEach(function (row, i) {
                cards += buildOrderCard(row);
                rows += buildOrderRow(row, i);
            });
            $wrap.html(cards);
            $tbody.html(rows);
        }

        function loadOrders() {
            $('#orders-cards').html('<div class="orders-empty">Loading orders…</div>');
            $.get("{{ route('api.myPendingOrders') }}", {
                from_date: ordersFromDate,
                to_date: ordersToDate
            }, function (json) {
                renderOrders(json);
            }).fail(function () {
                $('#orders-cards').html('<div class="orders-empty">Could not load orders.</div>');
            });
        }

        function reloadOrders() {
            loadOrders();
        }

        function ensureLeftMonthNext($picker) {
            var $last = $picker.find('.drp-calendar.left thead tr').first().children('th').last();
            if ($last.length && !$last.hasClass('next')) {
                $last.addClass('next available');
            }
        }

        $(function () {
            $('#tanggal').datepicker({ autoclose: true });
            bindPaymentPickerEvents();
            bindProductRowEvents();

            // Init Select2 after modal is fully shown (avoids search/focus bugs)
            $('#modal-form').on('shown.bs.modal', function () {
                initSelect2();
            });
            $('#modal-form').on('hidden.bs.modal', function () {
                $('#modal-form select.select').each(function () {
                    if ($(this).hasClass('select2-hidden-accessible')) {
                        $(this).off('.select2').select2('destroy');
                    }
                });
            });

            if (typeof moment !== 'undefined' && $.fn.daterangepicker) {
                $('#orders-date-range').daterangepicker({
                    startDate: moment(ordersFromDate, 'YYYY-MM-DD'),
                    endDate: moment(ordersToDate, 'YYYY-MM-DD'),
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
                }, function (start, end) {
                    ordersFromDate = start.format('YYYY-MM-DD');
                    ordersToDate = end.format('YYYY-MM-DD');
                    loadOrders();
                });

                // Phone view hides the right month, whose "next" arrow is the only
                // forward control when calendars are linked. Keep arrows on the left month.
                $('#orders-date-range').on('show.daterangepicker', function (ev, picker) {
                    ensureLeftMonthNext(picker.container);
                });
                $(document).on('click', '.daterangepicker .prev, .daterangepicker .next', function () {
                    var $picker = $(this).closest('.daterangepicker');
                    setTimeout(function () {
                        ensureLeftMonthNext($picker);
                    }, 0);
                });
            }

            loadOrders();

            $('#customer_id').change(function () {
                var customerId = $(this).val();
                if (!customerId) return;
                $.get("{{ url('ledgers-by-customer') }}/" + customerId, function (response) {
                    $('#total_due').val(response.total_due);
                    updateTotalRemaining();
                });
            });

            $('#total_paid').on('input', updateTotalRemaining);

            $('#add-product').click(function () {
                appendProductRow(null);
                var $newRow = $('#product-wrapper .product-row').last();
                initSelect2($newRow.find('select.select'));
                // Keep new row visible so Select2 opens in a usable place
                var body = $('#modal-form .modal-body')[0];
                if (body) {
                    body.scrollTop = body.scrollHeight;
                }
                setTimeout(updateGrandTotal, 50);
            });

            $(document).on('click', '#modal-form .remove-row', function () {
                if ($('#product-wrapper .product-row').length <= 1) return;
                var $row = $(this).closest('.product-row');
                $row.find('select.select').each(function () {
                    if ($(this).hasClass('select2-hidden-accessible')) {
                        $(this).off('.select2').select2('destroy');
                    }
                });
                $row.remove();
                renumberProductCards();
                updateGrandTotal();
            });

            $(document).on('change', '#modal-form .category-select', function () {
                var $row = $(this).closest('.product-row');
                var categoryId = $(this).val();
                var productSelect = $row.find('.product-select');
                var previousProduct = productSelect.val();

                if (productSelect.hasClass('select2-hidden-accessible')) {
                    productSelect.off('.select2').select2('destroy');
                }
                productSelect.empty().append('<option value="">Choose Product</option>');

                function finishProductSelect(selectedId) {
                    initSelect2(productSelect);
                    if (selectedId) {
                        productSelect.val(String(selectedId)).trigger('change');
                    }
                }

                if (!categoryId) {
                    finishProductSelect(null);
                    return;
                }

                $.get("{{ url('products-by-category') }}/" + categoryId, function (data) {
                    $.each(data, function (key, value) {
                        var id, name;
                        if (value != null && typeof value === 'object') {
                            id = value.id;
                            name = value.nama != null ? value.nama : value.name;
                        } else {
                            id = key;
                            name = value;
                        }
                        if (id == null || name == null || name === '' || typeof name === 'object') {
                            return;
                        }
                        productSelect.append($('<option></option>').val(String(id)).text(String(name)));
                    });
                    // Keep previous product only if it still exists in this category
                    var keep = previousProduct && productSelect.find('option[value="' + previousProduct + '"]').length
                        ? previousProduct
                        : null;
                    finishProductSelect(keep);
                });
            });

            $(document).on('change', '#modal-form .product-select', function () {
                var $row = $(this).closest('.product-row');
                var productId = $(this).val();
                var costPriceInput = $row.find('.cost-price-input');
                $row.removeClass('is-confirmed');
                updateProductRowSummary($row);
                if (!productId) {
                    costPriceInput.val('0');
                    return;
                }
                $.get("{{ url('product-cost-price') }}/" + productId, function (data) {
                    costPriceInput.val(data.cost_price != null ? data.cost_price : 0);
                }).fail(function () {
                    costPriceInput.val('0');
                });
            });

            $(document).on('input', '#modal-form input[name="qty[]"], #modal-form input[name="price[]"], #modal-form input[name="total[]"]', function () {
                var row = $(this).closest('.product-row');
                row.removeClass('is-confirmed');
                if ($(this).attr('name') === 'qty[]' || $(this).attr('name') === 'price[]') {
                    var qty = parseFloat(row.find('input[name="qty[]"]').val()) || 0;
                    var price = parseFloat(row.find('input[name="price[]"]').val()) || 0;
                    row.find('input[name="total[]"]').val((qty * price).toFixed(2));
                }
                updateGrandTotal();
                updateProductRowSummary(row);
            });

            $('#modal-form form').on('submit', function (e) {
                e.preventDefault();

                var form = this;
                if (!form.checkValidity()) {
                    form.reportValidity();
                    return false;
                }

                // Ensure every line has a numeric cost (staff field is hidden)
                $('#modal-form .cost-price-input').each(function () {
                    if ($(this).val() === '' || $(this).val() == null) {
                        $(this).val('0');
                    }
                });

                if (!validatePaymentSelectionClient()) {
                    return false;
                }

                // Paid is derived from payment split lines
                if ($('#total_paid').val() === '' || $('#total_paid').val() == null) {
                    $('#total_paid').val('0');
                }

                var $submitBtn = $('#modal-form button[type="submit"]');
                $submitBtn.prop('disabled', true).text('Submitting...');

                var id = $('#id').val();
                var url = save_method === 'add'
                    ? "{{ url('pending-orders') }}"
                    : "{{ url('pending-orders') }}/" + id;

                $.ajax({
                    url: url,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'Accept': 'application/json'
                    },
                    data: new FormData(form),
                    contentType: false,
                    processData: false,
                    success: function (data) {
                        $('#modal-form').modal('hide');
                        reloadOrders();
                        swal('Success!', data.message || 'Sale order submitted.', 'success');
                        $submitBtn.prop('disabled', false).text('Submit');
                    },
                    error: function (xhr) {
                        $submitBtn.prop('disabled', false).text('Submit');
                        var payload = xhr.responseJSON || {};
                        if (xhr.status === 400 && payload.errors) {
                            swal('Stock Error!', payload.errors.join('\n'), 'error');
                        } else if (xhr.status === 422) {
                            var msg = payload.message || 'Validation error';
                            if (payload.errors) {
                                msg = Object.keys(payload.errors).map(function (key) {
                                    return payload.errors[key].join('\n');
                                }).join('\n');
                            }
                            swal('Validation Error!', msg, 'warning');
                        } else {
                            swal('Error!', payload.message || 'Something went wrong. Please try again.', 'error');
                        }
                    }
                });
                return false;
            });
        });
    </script>
@endsection
