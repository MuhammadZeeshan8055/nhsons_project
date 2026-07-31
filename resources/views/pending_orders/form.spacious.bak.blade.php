<style>
    /* Full-screen form on phone */
    #modal-form .modal-dialog {
        margin: 0;
        width: 100%;
        max-width: 100%;
    }
    #modal-form .modal-content {
        border: 0;
        border-radius: 0;
        min-height: 100vh;
    }
    #modal-form .modal-header {
        position: sticky;
        top: 0;
        z-index: 5;
        background: #fff;
        padding: 14px 16px;
        border-bottom: 1px solid #ddd;
    }
    #modal-form .modal-title {
        font-size: 18px;
        margin: 0;
        font-weight: 700;
    }
    #modal-form .modal-body {
        padding: 16px;
        padding-bottom: 24px;
    }
    #modal-form .modal-footer {
        position: sticky;
        bottom: 0;
        z-index: 5;
        background: #fff;
        border-top: 1px solid #ddd;
        padding: 12px 16px;
        text-align: left;
    }

    #modal-form .so-label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #333;
        margin: 0 0 6px;
    }
    #modal-form .so-field {
        margin-bottom: 14px;
    }
    #modal-form .form-control {
        height: 48px;
        font-size: 16px;
        width: 100%;
    }

    /* Select2 searchable dropdowns (customer / category / product) */
    #modal-form .select2-container {
        width: 100% !important;
        z-index: 1;
    }
    #modal-form .select2-container .select2-selection--single {
        height: 48px;
        border: 1px solid #d2d6de;
        border-radius: 0;
        padding: 8px 12px;
    }
    #modal-form .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 30px;
        padding-left: 0;
        font-size: 16px;
        color: #555;
    }
    #modal-form .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 46px;
    }
    .select2-container--open {
        z-index: 10050 !important;
    }
    .select2-dropdown {
        z-index: 10051 !important;
        font-size: 15px;
    }
    .select2-results__option {
        padding: 10px 12px;
    }
    /* Keep dropdown visible while scrolling product rows */
    #modal-form .modal-body.select2-open {
        overflow: visible !important;
    }

    #modal-form .product-card {
        display: block;
        background: #f5f5f5;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 14px;
        margin-bottom: 14px;
    }
    #modal-form .product-card-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }
    #modal-form .product-card-title {
        margin: 0;
        font-size: 15px;
        font-weight: 700;
    }
    #modal-form .remove-row {
        border: 0;
        background: #fff;
        color: #dd4b39;
        font-size: 22px;
        line-height: 1;
        width: 40px;
        height: 40px;
        border-radius: 4px;
        border: 1px solid #ddd;
    }

    #modal-form #add-product {
        width: 100%;
        height: 48px;
        font-size: 15px;
        margin-bottom: 8px;
    }

    #modal-form .totals-block {
        margin-bottom: 12px;
    }
    #modal-form .grand-total-line {
        display: block;
        font-size: 18px;
        margin-bottom: 12px;
    }
    #modal-form .footer-actions {
        display: flex;
        gap: 10px;
    }
    #modal-form .footer-actions .btn {
        flex: 1;
        height: 48px;
        font-size: 16px;
    }

    /* Payment received-by picker (mobile-first) */
    #modal-form .pay-section {
        margin-top: 4px;
        margin-bottom: 4px;
        padding: 14px;
        background: #f7f8fa;
        border: 1px solid #e4e7ec;
        border-radius: 10px;
    }
    #modal-form .pay-section-title {
        margin: 0 0 4px;
        font-size: 15px;
        font-weight: 700;
        color: #222;
    }
    #modal-form .pay-section-hint {
        margin: 0 0 12px;
        font-size: 12px;
        color: #777;
        line-height: 1.4;
    }
    #modal-form .pay-method-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }
    #modal-form .pay-method-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 72px;
        padding: 12px 8px;
        border: 2px solid #d8dde6;
        border-radius: 10px;
        background: #fff;
        color: #333;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.2;
        text-align: center;
        -webkit-tap-highlight-color: transparent;
        transition: border-color .15s, background .15s, box-shadow .15s;
        cursor: pointer;
        user-select: none;
    }
    #modal-form .pay-method-btn .pay-icon {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 700;
        color: #fff;
    }
    #modal-form .pay-method-btn[data-method="cash"] .pay-icon { background: #5cb85c; }
    #modal-form .pay-method-btn[data-method="easypaisa"] .pay-icon { background: #00a651; }
    #modal-form .pay-method-btn[data-method="jazzcash"] .pay-icon { background: #d32f2f; }
    #modal-form .pay-method-btn[data-method="bank_account"] .pay-icon { background: #3c8dbc; }
    #modal-form .pay-method-btn.is-selected {
        border-color: #00a65a;
        background: #f0fff6;
        box-shadow: 0 0 0 1px rgba(0,166,90,.25);
    }
    #modal-form .pay-account-wrap {
        display: none;
        margin-top: 12px;
    }
    #modal-form .pay-account-wrap.is-visible {
        display: block;
    }
    #modal-form .pay-account-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    #modal-form .pay-account-btn {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
        min-height: 56px;
        padding: 10px 12px;
        border: 2px solid #d8dde6;
        border-radius: 10px;
        background: #fff;
        text-align: left;
        -webkit-tap-highlight-color: transparent;
        cursor: pointer;
        transition: border-color .15s, background .15s;
    }
    #modal-form .pay-account-btn .pay-radio {
        flex: 0 0 20px;
        width: 20px;
        height: 20px;
        border: 2px solid #bbb;
        border-radius: 50%;
        position: relative;
    }
    #modal-form .pay-account-btn.is-selected {
        border-color: #00a65a;
        background: #f0fff6;
    }
    #modal-form .pay-account-btn.is-selected .pay-radio {
        border-color: #00a65a;
    }
    #modal-form .pay-account-btn.is-selected .pay-radio:after {
        content: '';
        position: absolute;
        top: 3px;
        left: 3px;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #00a65a;
    }
    #modal-form .pay-account-btn .pay-account-text {
        flex: 1;
        min-width: 0;
    }
    #modal-form .pay-account-btn .pay-account-label {
        display: block;
        font-size: 14px;
        font-weight: 700;
        color: #222;
    }
    #modal-form .pay-account-btn .pay-account-sub {
        display: block;
        font-size: 12px;
        color: #777;
        margin-top: 2px;
    }
    #modal-form .pay-selected-summary {
        display: none;
        margin-top: 10px;
        padding: 8px 10px;
        background: #fff;
        border: 1px dashed #b5e0c5;
        border-radius: 8px;
        font-size: 13px;
        color: #2e7d4f;
    }
    #modal-form .pay-selected-summary.is-visible {
        display: block;
    }

    #modal-form .desktop-col-labels {
        display: none;
    }

    @media (min-width: 992px) {
        #modal-form .modal-dialog {
            width: 920px;
            max-width: 92%;
            margin: 30px auto;
        }
        #modal-form .modal-content {
            min-height: 0;
            border-radius: 4px;
            border: 1px solid rgba(0,0,0,.2);
        }
        #modal-form .modal-header,
        #modal-form .modal-footer {
            position: static;
        }
        #modal-form .modal-body {
            max-height: 65vh;
            overflow-y: auto;
        }
        #modal-form .product-card {
            background: #fff;
            border: 1px solid #eee;
        }
        #modal-form .so-grid-2 {
            display: flex;
            gap: 16px;
        }
        #modal-form .so-grid-2 > .so-field {
            flex: 1;
        }
        #modal-form .ledger-grid {
            display: flex;
            gap: 16px;
        }
        #modal-form .ledger-grid .so-field {
            flex: 1;
        }
        #modal-form #add-product {
            width: auto;
            min-width: 200px;
        }
        #modal-form .footer-actions {
            justify-content: flex-end;
        }
        #modal-form .footer-actions .btn {
            flex: 0 0 auto;
            min-width: 140px;
        }
        #modal-form .pay-method-grid {
            grid-template-columns: repeat(4, 1fr);
        }
    }
</style>

<div class="modal fade" id="modal-form" tabindex="1" role="dialog" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="form-item" method="post" enctype="multipart/form-data" novalidate>
                {{ csrf_field() }}
                <input type="hidden" name="_method" value="POST">
                <input type="hidden" id="id" name="id">
                <input type="hidden" id="user_id" name="user_id" value="{{ auth()->id() }}">

                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h3 class="modal-title"></h3>
                </div>

                <div class="modal-body">
                    <div class="so-grid-2">
                        <div class="so-field">
                            <label class="so-label" for="tanggal">Date</label>
                            <input data-date-format="yyyy-mm-dd" type="text" class="form-control" id="tanggal" name="tanggal" autocomplete="off" required>
                        </div>
                        <div class="so-field">
                            <label class="so-label" for="bill_number">Bill Number</label>
                            <input type="text" class="form-control" id="bill_number" name="bill_number" autocomplete="off" required>
                        </div>
                    </div>

                    <div class="so-field">
                        <label class="so-label" for="customer_id">Customer</label>
                        {!! Form::select('customer_id', $customers, null, ['class' => 'form-control select', 'placeholder' => 'Choose Customer', 'id' => 'customer_id', 'required']) !!}
                    </div>

                    <div class="so-field">
                        <label class="so-label">Sales Person</label>
                        <input type="text" class="form-control" id="salesperson_display" value="{{ auth()->user()->name }}" readonly>
                    </div>

                    <hr>
                    <h4 style="margin-top:0;margin-bottom:12px;font-size:16px;font-weight:700;">Products</h4>

                    <div id="product-wrapper">
                        <div class="product-card product-row">
                            <div class="product-card-head">
                                <h5 class="product-card-title">Product 1</h5>
                                <button type="button" class="remove-row" title="Remove product">&times;</button>
                            </div>

                            <div class="so-field">
                                <label class="so-label">Category</label>
                                <select name="category_id[]" class="form-control select category-select" required>
                                    <option value="">Choose Category</option>
                                    @foreach($categories as $cid => $cname)
                                        <option value="{{ $cid }}">{{ $cname }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="so-field">
                                <label class="so-label">Product</label>
                                <select name="product_id[]" class="form-control select product-select" required>
                                    <option value="">Choose Product</option>
                                    @foreach($products as $pid => $pname)
                                        <option value="{{ $pid }}">{{ $pname }}</option>
                                    @endforeach
                                </select>
                            </div>

                            @if(auth()->user()->role === 'admin')
                            <div class="so-field cost-price-field">
                                <label class="so-label">Cost Price</label>
                                <input type="number" step="any" name="cost_price[]" class="form-control cost-price-input" placeholder="Cost Price" inputmode="decimal">
                            </div>
                            @else
                            <input type="hidden" name="cost_price[]" class="cost-price-input" value="0">
                            @endif

                            <div class="so-field">
                                <label class="so-label">Qty</label>
                                <input type="number" step="any" name="qty[]" class="form-control" placeholder="Quantity" required inputmode="numeric">
                            </div>

                            <div class="so-field">
                                <label class="so-label">Price</label>
                                <input type="number" step="any" name="price[]" class="form-control" placeholder="Sale Price" required inputmode="decimal">
                            </div>

                            <div class="so-field" style="margin-bottom:0;">
                                <label class="so-label">Total</label>
                                <input type="number" step="any" name="total[]" class="form-control" placeholder="Line Total" required inputmode="decimal">
                            </div>
                        </div>
                    </div>

                    <button type="button" id="add-product" class="btn btn-default">
                        <i class="fa fa-plus"></i> Add another product
                    </button>

                    <hr>

                    <div class="totals-block">
                        <strong class="grand-total-line">Grand Total: PKR <span id="grand-total">0.00</span></strong>

                        <div class="ledger-grid">
                            <div class="so-field">
                                <label class="so-label" for="total_due">Total Due</label>
                                <input type="text" class="form-control" name="total_due" id="total_due" readonly>
                            </div>
                            <div class="so-field">
                                <label class="so-label" for="total_paid">Total Paid</label>
                                <input type="text" class="form-control" name="total_paid" id="total_paid" required inputmode="decimal">
                            </div>
                            <div class="so-field" style="margin-bottom:0;">
                                <label class="so-label" for="total_remaining">Total Remaining</label>
                                <input type="text" class="form-control" name="total_remaining" id="total_remaining" readonly>
                            </div>
                        </div>

                        <div class="pay-section" id="payment-received-section">
                            <p class="pay-section-title">Payment received by</p>
                            <p class="pay-section-hint">Tap how you received the payment. Required when Total Paid is greater than 0.</p>

                            <input type="hidden" name="payment_method" id="payment_method" value="">
                            <input type="hidden" name="payment_account" id="payment_account" value="">

                            <div class="pay-method-grid" id="pay-method-grid">
                                @foreach(($paymentOptions['methods'] ?? []) as $method)
                                    <button type="button"
                                            class="pay-method-btn"
                                            data-method="{{ $method['id'] }}"
                                            data-needs-account="{{ !empty($method['needs_account']) ? '1' : '0' }}">
                                        <span class="pay-icon">
                                            @if($method['id'] === 'cash')
                                                ₨
                                            @elseif($method['id'] === 'easypaisa')
                                                EP
                                            @elseif($method['id'] === 'jazzcash')
                                                JC
                                            @else
                                                BA
                                            @endif
                                        </span>
                                        <span>{{ $method['label'] }}</span>
                                    </button>
                                @endforeach
                            </div>

                            <div class="pay-account-wrap" id="pay-account-wrap">
                                <label class="so-label" style="margin-top:4px;">Received in account</label>
                                <div class="pay-account-list" id="pay-account-list"></div>
                            </div>

                            <div class="pay-selected-summary" id="pay-selected-summary"></div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <div class="footer-actions">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="view-pending-form" tabindex="1" role="dialog" data-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h3 class="modal-title">View Order</h3>
            </div>
            <div class="modal-body" id="view-pending-body"></div>
            <div class="modal-footer" id="view-pending-footer"></div>
        </div>
    </div>
</div>

<script>
    window.PAYMENT_OPTIONS = @json($paymentOptions ?? ['methods' => [], 'accounts' => []]);

    function paymentMethodLabel(methodId) {
        var methods = (window.PAYMENT_OPTIONS && window.PAYMENT_OPTIONS.methods) || [];
        for (var i = 0; i < methods.length; i++) {
            if (methods[i].id === methodId) return methods[i].label;
        }
        return methodId || '';
    }

    function paymentAccountLabel(methodId, accountId) {
        var accounts = ((window.PAYMENT_OPTIONS && window.PAYMENT_OPTIONS.accounts) || {})[methodId] || [];
        for (var i = 0; i < accounts.length; i++) {
            if (accounts[i].id === accountId) {
                return accounts[i].label + (accounts[i].sub ? ' · ' + accounts[i].sub : '');
            }
        }
        return accountId || '';
    }

    function formatPaymentReceived(methodId, accountId) {
        if (!methodId) return '';
        var label = paymentMethodLabel(methodId);
        if (methodId === 'cash' || !accountId) return label;
        return label + ' → ' + paymentAccountLabel(methodId, accountId);
    }

    function updatePaySummary() {
        var method = $('#payment_method').val();
        var account = $('#payment_account').val();
        var $summary = $('#pay-selected-summary');
        if (!method) {
            $summary.removeClass('is-visible').text('');
            return;
        }
        $summary.addClass('is-visible').text('Selected: ' + formatPaymentReceived(method, account));
    }

    function renderPayAccounts(methodId, selectedAccountId) {
        var $wrap = $('#pay-account-wrap');
        var $list = $('#pay-account-list');
        var accounts = ((window.PAYMENT_OPTIONS && window.PAYMENT_OPTIONS.accounts) || {})[methodId] || [];
        $list.empty();

        if (!accounts.length) {
            $wrap.removeClass('is-visible');
            return;
        }

        accounts.forEach(function (acc) {
            var selected = selectedAccountId && selectedAccountId === acc.id ? ' is-selected' : '';
            $list.append(
                '<button type="button" class="pay-account-btn' + selected + '" data-account="' + acc.id + '">' +
                    '<span class="pay-radio"></span>' +
                    '<span class="pay-account-text">' +
                        '<span class="pay-account-label">' + acc.label + '</span>' +
                        (acc.sub ? '<span class="pay-account-sub">' + acc.sub + '</span>' : '') +
                    '</span>' +
                '</button>'
            );
        });
        $wrap.addClass('is-visible');
    }

    function setPaymentSelection(methodId, accountId) {
        methodId = methodId || '';
        accountId = accountId || '';

        $('#payment_method').val(methodId);
        $('#payment_account').val(methodId === 'cash' ? '' : accountId);

        $('#pay-method-grid .pay-method-btn').removeClass('is-selected');
        if (methodId) {
            $('#pay-method-grid .pay-method-btn[data-method="' + methodId + '"]').addClass('is-selected');
        }

        var $btn = $('#pay-method-grid .pay-method-btn[data-method="' + methodId + '"]');
        var needsAccount = $btn.data('needs-account') == 1 || $btn.attr('data-needs-account') === '1';

        if (methodId && needsAccount) {
            renderPayAccounts(methodId, accountId);
        } else {
            $('#pay-account-wrap').removeClass('is-visible');
            $('#pay-account-list').empty();
            if (methodId === 'cash') {
                $('#payment_account').val('');
            }
        }

        updatePaySummary();
    }

    function resetPaymentSelection() {
        setPaymentSelection('', '');
    }

    function validatePaymentSelectionClient() {
        var totalPaid = parseFloat($('#total_paid').val()) || 0;
        if (totalPaid <= 0) {
            return true;
        }
        var method = $('#payment_method').val();
        if (!method) {
            swal('Payment method', 'Please select how payment was received.', 'warning');
            return false;
        }
        var $btn = $('#pay-method-grid .pay-method-btn[data-method="' + method + '"]');
        var needsAccount = $btn.data('needs-account') == 1 || $btn.attr('data-needs-account') === '1';
        if (needsAccount && !$('#payment_account').val()) {
            swal('Payment account', 'Please select the account that received the payment.', 'warning');
            return false;
        }
        return true;
    }

    function bindPaymentPickerEvents() {
        $(document).off('click.payMethod').on('click.payMethod', '#pay-method-grid .pay-method-btn', function () {
            var method = $(this).data('method');
            var previous = $('#payment_method').val();
            setPaymentSelection(method, method === previous ? $('#payment_account').val() : '');
        });

        $(document).off('click.payAccount').on('click.payAccount', '#pay-account-list .pay-account-btn', function () {
            var accountId = $(this).data('account');
            $('#payment_account').val(accountId);
            $('#pay-account-list .pay-account-btn').removeClass('is-selected');
            $(this).addClass('is-selected');
            updatePaySummary();
        });
    }
</script>
