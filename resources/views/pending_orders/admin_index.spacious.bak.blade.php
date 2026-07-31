@extends('layouts.master')

@section('top')
    <link rel="stylesheet" href="{{ asset('assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/select2/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/dist/css/alt/AdminLTE-select2.min.css') }}">
@endsection

@section('content')
    <div class="box box-warning">
        <div class="box-header">
            <h3 class="box-title">Salesperson Orders</h3>
            <p class="help-block">Orders submitted by salesperson — approve to post into Sale Orders (product_keluar), or reject.</p>
        </div>
        <div class="box-body">
            <div class="row" style="margin-bottom:15px;">
                <div class="col-md-3">
                    <select id="status-filter" class="form-control">
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                        <option value="">All</option>
                    </select>
                </div>
            </div>
            <div class="table-responsive">
                <table id="pending-orders-table" class="table table-bordered table-hover table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Bill Number</th>
                            <th>Customer</th>
                            <th>Salesperson</th>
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

    @include('pending_orders.form')
@endsection

@section('bot')
    <script src="{{ asset('assets/bower_components/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/select2/select2.full.min.js') }}"></script>

    <script>
        var save_method = 'edit';
        var table;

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

        function viewPending(id) {
            $.get("{{ url('pending-orders') }}/" + id, function (data) {
                var html = `
                    <div class="row">
                        <div class="col-md-4"><label>Date</label><input class="form-control" value="${data.tanggal}" readonly></div>
                        <div class="col-md-4"></div>
                        <div class="col-md-4"><label>Bill Number</label><input class="form-control" value="${data.bill_number}" readonly></div>
                    </div>
                    <div class="row" style="margin-top:10px;">
                        <div class="col-md-6"><label>Customer</label><input class="form-control" value="${data.customer_name || ''}" readonly></div>
                    </div>
                    <div class="row" style="margin-top:10px;">
                        <div class="col-md-6"><label>Sales Person</label><input class="form-control" value="${data.salesperson_name || ''}" readonly></div>
                    </div>
                    <div class="row" style="margin-top:10px;">
                        <div class="col-md-4"><label>Status</label><input class="form-control" value="${data.status}" readonly></div>
                        <div class="col-md-4"><label>Total Paid</label><input class="form-control" value="${data.total_paid}" readonly></div>
                        <div class="col-md-4"><label>Grand Total</label><input class="form-control" value="${data.grand_total}" readonly></div>
                    </div>
                    <div class="row" style="margin-top:10px;">
                        <div class="col-md-12"><label>Payment received by</label><input class="form-control" value="${data.payment_received_label || formatPaymentReceived(data.payment_method, data.payment_account) || '—'}" readonly></div>
                    </div>
                    <hr>
                    <table class="table table-bordered">
                        <thead><tr><th>Category</th><th>Product</th><th>Qty</th><th>Cost</th><th>Price</th><th>Total</th></tr></thead>
                        <tbody>`;
                (data.items || []).forEach(function (item) {
                    html += `<tr>
                        <td>${item.category_name || ''}</td>
                        <td>${item.product_name || ''}</td>
                        <td>${item.qty}</td>
                        <td>${item.cost_price}</td>
                        <td>${item.price}</td>
                        <td>${item.total}</td>
                    </tr>`;
                });
                html += `</tbody></table>`;
                if (data.rejection_reason) {
                    html += `<p><strong>Rejection reason:</strong> ${data.rejection_reason}</p>`;
                }
                $('#view-pending-body').html(html);
                $('#view-pending-footer').html('<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>');
                $('#view-pending-form').modal('show');
            });
        }

        function editPending(id) {
            save_method = 'edit';
            $('input[name=_method]').val('PUT');
            $.get("{{ url('pending-orders') }}/" + id, function (data) {
                if (data.status !== 'pending') {
                    swal('Oops...', 'Only pending orders can be edited.', 'warning');
                    return;
                }
                $('#id').val(data.id);
                $('#tanggal').val(data.tanggal);
                $('#bill_number').val(data.bill_number);
                $('#customer_id').val(data.customer_id);
                $('#user_id').val(data.user_id);
                $('#salesperson_display').val(data.salesperson_name || '');
                $('#total_paid').val(data.total_paid);
                $('#grand-total').text(parseFloat(data.grand_total).toFixed(2));
                setPaymentSelection(data.payment_method, data.payment_account);
                $('#product-wrapper').empty();
                (data.items || []).forEach(function (item) { appendProductRow(item); });
                if (!(data.items || []).length) appendProductRow(null);

                $.get('/ledgers-by-customer/' + data.customer_id, function (resp) {
                    $('#total_due').val(resp.total_due);
                    updateTotalRemaining();
                });

                $('#modal-form').modal('show');
                $('.modal-title').text('Edit Pending Order');
            });
        }

        function approvePending(id) {
            swal({
                title: 'Approve this order?',
                text: 'Stock will be deducted and the bill will be added to Sale Orders.',
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#00a65a',
                confirmButtonText: 'Yes, approve',
                useRejections: false
            }).then(function (result) {
                if (!(result && (result.value === true || result === true))) {
                    return;
                }
                $.ajax({
                    url: "{{ url('pending-orders') }}/" + id + '/approve',
                    type: 'POST',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    data: { _token: '{{ csrf_token() }}' },
                    success: function (data) {
                        table.ajax.reload();
                        if (typeof refreshPendingCount === 'function') refreshPendingCount();
                        swal('Approved!', data.message, 'success');
                    },
                    error: function (xhr) {
                        if (xhr.status === 400 && xhr.responseJSON && xhr.responseJSON.errors) {
                            swal('Stock Error!', xhr.responseJSON.errors.join('\n'), 'error');
                        } else {
                            swal('Error!', (xhr.responseJSON && xhr.responseJSON.message) || 'Approval failed', 'error');
                        }
                    }
                });
            });
        }

        function rejectPending(id) {
            var reason = window.prompt('Reject this order? Enter a reason (optional), or leave blank:', '');
            if (reason === null) {
                return;
            }
            $.ajax({
                url: "{{ url('pending-orders') }}/" + id + '/reject',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    rejection_reason: reason || null
                },
                success: function (data) {
                    table.ajax.reload();
                    if (typeof refreshPendingCount === 'function') refreshPendingCount();
                    swal('Rejected!', data.message, 'success');
                },
                error: function (xhr) {
                    swal('Error!', (xhr.responseJSON && xhr.responseJSON.message) || 'Reject failed', 'error');
                }
            });
        }

        function appendProductRow(item) {
            var categoryOptions = '';
            @foreach($categories as $id => $name)
                categoryOptions += `<option value="{{ $id }}">{{ $name }}</option>`;
            @endforeach
            var productOptions = '';
            @foreach($products as $id => $name)
                productOptions += `<option value="{{ $id }}">{{ $name }}</option>`;
            @endforeach

            var row = `
                <div class="product-card product-row">
                    <div class="product-card-head">
                        <h5 class="product-card-title">Product</h5>
                        <button type="button" class="remove-row" title="Remove product">&times;</button>
                    </div>
                    <div class="so-field">
                        <label class="so-label">Category</label>
                        <select name="category_id[]" class="form-control select category-select" required>
                            <option value="">Choose Category</option>
                            ${categoryOptions}
                        </select>
                    </div>
                    <div class="so-field">
                        <label class="so-label">Product</label>
                        <select name="product_id[]" class="form-control select product-select" required>
                            <option value="">Choose Product</option>
                            ${productOptions}
                        </select>
                    </div>
                    <div class="so-field">
                        <label class="so-label">Cost Price</label>
                        <input type="number" step="any" name="cost_price[]" class="form-control cost-price-input" placeholder="Cost Price">
                    </div>
                    <div class="so-field">
                        <label class="so-label">Qty</label>
                        <input type="number" step="any" name="qty[]" class="form-control" placeholder="Quantity" required>
                    </div>
                    <div class="so-field">
                        <label class="so-label">Price</label>
                        <input type="number" step="any" name="price[]" class="form-control" placeholder="Sale Price" required>
                    </div>
                    <div class="so-field" style="margin-bottom:0;">
                        <label class="so-label">Total</label>
                        <input type="number" step="any" name="total[]" class="form-control" placeholder="Line Total" required>
                    </div>
                </div>`;
            $('#product-wrapper').append(row);
            var $row = $('#product-wrapper .product-row').last();
            if (item) {
                $row.find('.category-select').val(item.category_id);
                $row.find('.product-select').val(item.product_id);
                $row.find('.cost-price-input').val(item.cost_price);
                $row.find('input[name="qty[]"]').val(item.qty);
                $row.find('input[name="price[]"]').val(item.price);
                $row.find('input[name="total[]"]').val(item.total);
            }
            $('#product-wrapper .product-row').each(function (i) {
                $(this).find('.product-card-title').text('Product ' + (i + 1));
            });
        }

        function updateTotalRemaining() {
            var grandTotal = parseFloat($('#grand-total').text().trim()) || 0;
            var totalPaid = parseFloat($('#total_paid').val()) || 0;
            var totalDue = parseFloat($('#total_due').val()) || 0;
            $('#total_remaining').val(((grandTotal - totalPaid) + totalDue).toFixed(2));
        }

        function updateGrandTotal() {
            var grandTotal = 0;
            $('#modal-form input[name="total[]"]').each(function () {
                grandTotal += parseFloat($(this).val()) || 0;
            });
            $('#grand-total').text(grandTotal.toFixed(2));
            updateTotalRemaining();
        }

        $(function () {
            $('#tanggal').datepicker({ autoclose: true });
            bindPaymentPickerEvents();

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

            table = $('#pending-orders-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('api.pendingOrders') }}",
                    data: function (d) {
                        d.status = $('#status-filter').val();
                    }
                },
                order: [[0, 'desc']],
                columns: [
                    { data: 'id', name: 'id' },
                    { data: 'bill_number', name: 'bill_number' },
                    { data: 'customer_name', name: 'customer_name' },
                    { data: 'salesperson_name', name: 'salesperson_name' },
                    { data: 'grand_total', name: 'grand_total' },
                    { data: 'tanggal', name: 'tanggal' },
                    { data: 'status', name: 'status' },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ]
            });

            $('#status-filter').on('change', function () {
                table.ajax.reload();
            });

            $('#customer_id').change(function () {
                var customerId = $(this).val();
                if (!customerId) return;
                $.get('/ledgers-by-customer/' + customerId, function (response) {
                    $('#total_due').val(response.total_due);
                    updateTotalRemaining();
                });
            });

            $('#total_paid').on('input', updateTotalRemaining);

            $('#add-product').click(function () {
                appendProductRow(null);
                var $newRow = $('#product-wrapper .product-row').last();
                initSelect2($newRow.find('select.select'));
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
                productSelect.empty().append('<option value="">-- Choose Product --</option>');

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

                $.get('/products-by-category/' + categoryId, function (data) {
                    $.each(data, function (id, name) {
                        productSelect.append('<option value="' + id + '">' + name + '</option>');
                    });
                    var keep = previousProduct && productSelect.find('option[value="' + previousProduct + '"]').length
                        ? previousProduct
                        : null;
                    finishProductSelect(keep);
                });
            });

            $(document).on('change', '#modal-form .product-select', function () {
                var productId = $(this).val();
                var costPriceInput = $(this).closest('.product-row').find('.cost-price-input');
                if (!productId) {
                    costPriceInput.val('0');
                    return;
                }
                $.get('/product-cost-price/' + productId, function (data) {
                    costPriceInput.val(data.cost_price != null ? data.cost_price : 0);
                }).fail(function () {
                    costPriceInput.val('0');
                });
            });

            $(document).on('input', '#modal-form input[name="qty[]"], #modal-form input[name="price[]"]', function () {
                var row = $(this).closest('.product-row');
                var qty = parseFloat(row.find('input[name="qty[]"]').val()) || 0;
                var price = parseFloat(row.find('input[name="price[]"]').val()) || 0;
                row.find('input[name="total[]"]').val((qty * price).toFixed(2));
                updateGrandTotal();
            });

            $('#modal-form form').on('submit', function (e) {
                e.preventDefault();
                var form = this;
                if (!form.checkValidity()) {
                    form.reportValidity();
                    return false;
                }
                $('#modal-form .cost-price-input').each(function () {
                    if ($(this).val() === '' || $(this).val() == null) {
                        $(this).val('0');
                    }
                });
                if (!validatePaymentSelectionClient()) {
                    return false;
                }
                var $submitBtn = $('#modal-form button[type="submit"]');
                $submitBtn.prop('disabled', true).text('Submitting...');
                var id = $('#id').val();
                $.ajax({
                    url: "{{ url('pending-orders') }}/" + id,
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
                        table.ajax.reload();
                        swal('Success!', data.message, 'success');
                        $submitBtn.prop('disabled', false).text('Submit');
                    },
                    error: function (xhr) {
                        $submitBtn.prop('disabled', false).text('Submit');
                        var payload = xhr.responseJSON || {};
                        if (xhr.status === 400 && payload.errors) {
                            swal('Stock Error!', payload.errors.join('\n'), 'error');
                        } else if (xhr.status === 422 && payload.errors) {
                            var msg = Object.keys(payload.errors).map(function (key) {
                                return payload.errors[key].join('\n');
                            }).join('\n');
                            swal('Validation Error!', msg, 'warning');
                        } else {
                            swal('Error!', payload.message || 'Update failed', 'error');
                        }
                    }
                });
                return false;
            });
        });
    </script>
@endsection
