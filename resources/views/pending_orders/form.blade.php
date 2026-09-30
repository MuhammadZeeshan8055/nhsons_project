<style>
    /* Compact mobile-first sale order form */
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
        padding: 10px 12px;
        border-bottom: 1px solid #e5e5e5;
    }
    #modal-form .modal-title {
        font-size: 16px;
        margin: 0;
        font-weight: 700;
    }
    #modal-form .modal-body {
        padding: 10px 12px 16px;
    }
    #modal-form .modal-footer {
        position: sticky;
        bottom: 0;
        z-index: 5;
        background: #fff;
        border-top: 1px solid #e5e5e5;
        padding: 8px 12px;
        text-align: left;
    }

    #modal-form .so-label {
        display: block;
        font-size: 11px;
        font-weight: 600;
        color: #666;
        margin: 0 0 3px;
        text-transform: uppercase;
        letter-spacing: .02em;
    }
    #modal-form .so-field {
        margin-bottom: 8px;
    }
    #modal-form .form-control {
        height: 40px;
        font-size: 15px;
        width: 100%;
        padding: 6px 10px;
    }

    #modal-form .so-grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }
    #modal-form .so-grid-2 > .so-field {
        margin-bottom: 8px;
    }

    #modal-form .salesperson-line {
        margin: -2px 0 8px;
        font-size: 12px;
        color: #777;
    }
    #modal-form .salesperson-line strong {
        color: #444;
    }

    /* Select2 compact */
    #modal-form .select2-container {
        width: 100% !important;
        z-index: 1;
    }
    #modal-form .select2-container .select2-selection--single {
        /* height: 40px; */
        border: 1px solid #d2d6de;
        border-radius: 4px;
        padding: 5px 10px;
    }
    #modal-form .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 28px;
        padding-left: 0;
        font-size: 15px;
        color: #555;
    }
    #modal-form .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 38px;
    }
    .select2-container--open {
        z-index: 10050 !important;
    }
    .select2-dropdown {
        z-index: 10051 !important;
        font-size: 14px;
    }
    .select2-results__option {
        padding: 8px 10px;
    }
    #modal-form .modal-body.select2-open {
        overflow: visible !important;
    }

    /* Accordion product rows */
    #modal-form .products-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin: 4px 0 8px;
    }
    #modal-form .products-head h4 {
        margin: 0;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .03em;
        color: #555;
    }
    #modal-form .products-count {
        font-size: 12px;
        color: #888;
    }

    #modal-form .product-card {
        background: #fff;
        border: 1px solid #ddd;
        border-radius: 8px;
        margin-bottom: 8px;
        overflow: hidden;
    }
    #modal-form .product-card-head {
        display: flex;
        align-items: stretch;
        background: #f7f8fa;
        border-bottom: 1px solid transparent;
    }
    #modal-form .product-card.is-expanded .product-card-head {
        border-bottom-color: #e8e8e8;
    }
    #modal-form .product-toggle {
        flex: 1;
        min-width: 0;
        border: 0;
        background: transparent;
        text-align: left;
        padding: 8px 10px;
        -webkit-tap-highlight-color: transparent;
        cursor: pointer;
    }
    #modal-form .product-card-title {
        display: block;
        margin: 0;
        font-size: 13px;
        font-weight: 700;
        color: #222;
    }
    #modal-form .product-card-summary {
        display: block;
        margin-top: 2px;
        font-size: 12px;
        color: #666;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    #modal-form .product-card.is-expanded .product-card-summary {
        display: none;
    }
    #modal-form .remove-row {
        flex: 0 0 40px;
        width: 40px;
        border: 0;
        border-left: 1px solid #e5e5e5;
        background: #fff;
        color: #dd4b39;
        font-size: 20px;
        line-height: 1;
        -webkit-tap-highlight-color: transparent;
    }
    #modal-form .product-card-body {
        display: none;
        padding: 8px 10px 10px;
    }
    #modal-form .product-card.is-expanded .product-card-body {
        display: block;
    }

    #modal-form .so-row-3 {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 6px;
    }
    #modal-form .so-row-3 .so-field {
        margin-bottom: 0;
    }

    #modal-form #add-product {
        width: 100%;
        height: 40px;
        font-size: 14px;
        margin-bottom: 10px;
    }

    #modal-form .confirm-product {
        width: 100%;
        height: 40px;
        margin-top: 10px;
        font-size: 14px;
        font-weight: 600;
    }
    #modal-form .product-card.is-confirmed {
        border-color: #b5e0c5;
        background: #fafffc;
    }
    #modal-form .product-card.is-confirmed .product-card-head {
        background: #f0fff6;
    }

    /* Mobile snackbar confirmation */
    .so-toast {
        position: fixed;
        left: 12px;
        right: 12px;
        bottom: 72px;
        z-index: 1060;
        max-width: 420px;
        margin: 0 auto;
        background: #1f7a4d;
        color: #fff;
        padding: 12px 14px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        text-align: center;
        line-height: 1.35;
        box-shadow: 0 8px 24px rgba(0,0,0,.18);
        opacity: 0;
        transform: translateY(12px);
        pointer-events: none;
        transition: opacity .2s ease, transform .2s ease;
    }
    .so-toast.is-visible {
        opacity: 1;
        transform: translateY(0);
    }
    .so-toast.so-toast-warn {
        background: #c27a12;
    }

    #modal-form .totals-block {
        margin-bottom: 4px;
    }
    #modal-form .grand-total-line {
        display: block;
        font-size: 15px;
        margin-bottom: 8px;
    }
    #modal-form .ledger-grid {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 6px;
        margin-bottom: 8px;
    }
    #modal-form .ledger-grid .so-field {
        margin-bottom: 0;
    }

    #modal-form .footer-actions {
        display: flex;
        gap: 8px;
        align-items: center;
    }
    #modal-form .footer-gt {
        flex: 1;
        font-size: 13px;
        font-weight: 700;
        color: #222;
        min-width: 0;
    }
    #modal-form .footer-actions .btn {
        flex: 0 0 auto;
        min-width: 88px;
        height: 40px;
        font-size: 14px;
    }

    /* Payment tiles UI (split-capable) */
    #modal-form .pay-section {
        margin-top: 4px;
        padding: 10px;
        background: #f7f8fa;
        border: 1px solid #e4e7ec;
        border-radius: 8px;
    }
    #modal-form .pay-section-title {
        margin: 0 0 6px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .03em;
        color: #555;
    }
    #modal-form .pay-splits-list {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-bottom: 8px;
    }
    #modal-form .pay-splits-list:empty {
        display: none;
    }
    #modal-form .pay-split-chip {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 10px;
        background: #f0fff6;
        border: 1px solid #b5e0c5;
        border-radius: 8px;
        font-size: 13px;
        color: #2e7d4f;
    }
    #modal-form .pay-split-chip-text {
        flex: 1;
        min-width: 0;
        font-weight: 600;
    }
    #modal-form .pay-split-chip-remove {
        flex: 0 0 28px;
        width: 28px;
        height: 28px;
        border: 0;
        background: #fff;
        color: #dd4b39;
        border-radius: 4px;
        border: 1px solid #ddd;
        font-size: 16px;
        line-height: 1;
    }
    #modal-form .pay-composer {
        padding-top: 2px;
    }
    #modal-form .pay-method-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 6px;
    }
    #modal-form .pay-method-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 3px;
        min-height: 52px;
        padding: 6px 4px;
        border: 1.5px solid #d8dde6;
        border-radius: 8px;
        background: #fff;
        color: #333;
        font-size: 10px;
        font-weight: 600;
        line-height: 1.15;
        text-align: center;
        -webkit-tap-highlight-color: transparent;
        cursor: pointer;
        user-select: none;
    }
    #modal-form .pay-method-btn .pay-icon {
        width: 22px;
        height: 22px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        font-weight: 700;
        color: #fff;
    }
    #modal-form .pay-method-btn[data-method="cash"] .pay-icon { background: #5cb85c; }
    #modal-form .pay-method-btn[data-method="easypaisa"] .pay-icon { background: #00a651; }
    #modal-form .pay-method-btn[data-method="jazzcash"] .pay-icon { background: #d32f2f; }
    #modal-form .pay-method-btn[data-method="bank_account"] .pay-icon { background: #3c8dbc; }
    #modal-form .pay-method-btn.so-adjust-btn .pay-icon { background: #f39c12; }
    #modal-form .pay-method-btn.is-selected {
        border-color: #00a65a;
        background: #f0fff6;
    }
    #modal-form .pay-method-btn.so-adjust-btn.is-selected {
        border-color: #f39c12;
        background: #fff8ee;
    }
    #modal-form .pay-account-wrap {
        display: none;
        margin-top: 8px;
    }
    #modal-form .pay-account-wrap.is-visible {
        display: block;
    }
    #modal-form .pay-account-list {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    #modal-form .pay-account-btn {
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
        min-height: 44px;
        padding: 8px 10px;
        border: 1.5px solid #d8dde6;
        border-radius: 8px;
        background: #fff;
        text-align: left;
        -webkit-tap-highlight-color: transparent;
        cursor: pointer;
    }
    #modal-form .pay-account-btn .pay-radio {
        flex: 0 0 16px;
        width: 16px;
        height: 16px;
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
        top: 2px;
        left: 2px;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #00a65a;
    }
    #modal-form .pay-account-btn .pay-account-text { flex: 1; min-width: 0; }
    #modal-form .pay-account-btn .pay-account-label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #222;
    }
    #modal-form .pay-account-btn .pay-account-sub {
        display: block;
        font-size: 11px;
        color: #777;
        margin-top: 1px;
    }
    #modal-form .pay-split-toggle {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 8px 0 0;
        font-size: 13px;
        color: #555;
        font-weight: 600;
    }
    #modal-form .pay-split-toggle input {
        margin: 0;
    }
    #modal-form .pay-split-only {
        display: none;
    }
    #modal-form.pay-split-mode .pay-split-only {
        display: block;
    }
    #modal-form.pay-split-mode #total_paid {
        background: #f5f5f5;
    }
    #modal-form .pay-selected-summary {
        display: none;
        margin-top: 8px;
        padding: 6px 8px;
        background: #fff;
        border: 1px dashed #b5e0c5;
        border-radius: 6px;
        font-size: 12px;
        color: #2e7d4f;
    }
    #modal-form .pay-selected-summary.is-visible {
        display: block;
    }
    #modal-form .pay-amount-wrap {
        margin-top: 8px;
    }
    #modal-form #add-pay-row {
        width: 100%;
        height: 40px;
        margin-top: 8px;
        font-size: 14px;
    }
    #modal-form .pay-split-hint {
        margin: 6px 0 0;
        font-size: 11px;
        color: #888;
    }
    #modal-form .so-adjust-fields {
        margin-top: 8px;
        margin-bottom: 4px;
    }
    #modal-form .so-adjust-type-toggle {
        display: flex;
        gap: 8px;
        margin-bottom: 8px;
    }
    #modal-form .so-adjust-type-btn {
        flex: 1;
        min-height: 36px;
        border: 1.5px solid #d8dde6;
        border-radius: 8px;
        background: #fff;
        font-size: 13px;
        font-weight: 600;
        color: #555;
        cursor: pointer;
    }
    #modal-form .so-adjust-type-btn.is-active {
        border-color: #f39c12;
        background: #fff8ee;
        color: #c87f0a;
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
        #modal-form #add-product {
            width: auto;
            min-width: 180px;
        }
        #modal-form .footer-actions {
            justify-content: flex-end;
        }
        #modal-form .footer-gt {
            text-align: right;
            margin-right: 8px;
        }
        #modal-form #add-pay-row {
            width: auto;
            min-width: 180px;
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
                            <label class="so-label" for="bill_number">Bill #</label>
                            <input type="text" class="form-control" id="bill_number" name="bill_number" autocomplete="off" required>
                        </div>
                    </div>

                    <div class="so-field">
                        <label class="so-label" for="customer_id">Customer</label>
                        {!! Form::select('customer_id', $customers, null, ['class' => 'form-control select', 'placeholder' => 'Choose Customer', 'id' => 'customer_id', 'required']) !!}
                    </div>

                    <div class="salesperson-line">
                        Sales: <strong id="salesperson_display_text">{{ auth()->user()->name }}</strong>
                    </div>
                    <input type="hidden" id="salesperson_display" value="{{ auth()->user()->name }}">

                    <div class="products-head">
                        <h4>Products</h4>
                        <span class="products-count" id="products-count">1 item</span>
                    </div>

                    <div id="product-wrapper">
                        <div class="product-card product-row is-expanded">
                            <div class="product-card-head">
                                <button type="button" class="product-toggle">
                                    <span class="product-card-title">Product 1</span>
                                    <span class="product-card-summary">Tap to edit</span>
                                </button>
                                <button type="button" class="remove-row" title="Remove product">&times;</button>
                            </div>
                            <div class="product-card-body">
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
                                    <label class="so-label">Cost</label>
                                    <input type="number" step="any" name="cost_price[]" class="form-control cost-price-input" placeholder="Cost" inputmode="decimal">
                                </div>
                                @else
                                <input type="hidden" name="cost_price[]" class="cost-price-input" value="0">
                                @endif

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
                        </div>
                    </div>

                    <button type="button" id="add-product" class="btn btn-default">
                        <i class="fa fa-plus"></i> Add product
                    </button>

                    <div class="totals-block">
                        <strong class="grand-total-line">Grand Total: PKR <span id="grand-total">0.00</span></strong>

                        <div class="ledger-grid">
                            <div class="so-field">
                                <label class="so-label" for="total_due">Due</label>
                                <input type="text" class="form-control" name="total_due" id="total_due" readonly>
                            </div>
                            <div class="so-field">
                                <label class="so-label" for="total_paid">Paid</label>
                                <input type="text" class="form-control" name="total_paid" id="total_paid" required inputmode="decimal">
                            </div>
                            <div class="so-field">
                                <label class="so-label" for="total_remaining">Remain</label>
                                <input type="text" class="form-control" name="total_remaining" id="total_remaining" readonly>
                            </div>
                        </div>

                        <div class="pay-section" id="payment-received-section">
                            <p class="pay-section-title">Payment received by</p>

                            <div class="pay-splits-list pay-split-only" id="pay-splits-list"></div>
                            <div id="pay-hidden-inputs"></div>

                            <input type="hidden" id="payment_method" value="">
                            <input type="hidden" id="payment_account" value="">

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
                                <button type="button" class="pay-method-btn so-adjust-btn" id="so-adjust-btn">
                                    <span class="pay-icon">±</span>
                                    <span>Adjust</span>
                                </button>
                            </div>

                            <div class="so-adjust-fields" id="so-adjust-fields" style="display:none;">
                                <label class="so-label">Type</label>
                                <div class="so-adjust-type-toggle">
                                    <button type="button" class="so-adjust-type-btn is-active" data-type="discount">Discount</button>
                                    <button type="button" class="so-adjust-type-btn" data-type="return">Return</button>
                                </div>
                                <label class="so-label" for="so_adjust_amount" id="so_adjust_amount_label">Discount amount</label>
                                <input type="text" class="form-control" id="so_adjust_amount" placeholder="e.g. 500" inputmode="decimal">
                            </div>

                            <div class="pay-account-wrap" id="pay-account-wrap">
                                <label class="so-label" style="margin-top:4px;">Account</label>
                                <div class="pay-account-list" id="pay-account-list"></div>
                            </div>

                            <div class="pay-selected-summary" id="pay-selected-summary"></div>

                            <div class="pay-amount-wrap so-field pay-split-only">
                                <label class="so-label" for="composer_pay_amount">Amount for this method</label>
                                <input type="number" step="any" id="composer_pay_amount" class="form-control" placeholder="e.g. 10000" inputmode="decimal">
                            </div>

                            <button type="button" id="add-pay-row" class="btn btn-success pay-split-only">
                                <i class="fa fa-plus"></i> Add this payment
                            </button>

                            <label class="pay-split-toggle">
                                <input type="checkbox" id="pay-split-toggle">
                                Split payment (Cash + Bank etc.)
                            </label>
                            <p class="pay-split-hint pay-split-only">Tap method → account → amount → Add. Repeat for each part.</p>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <div class="footer-actions">
                        <div class="footer-gt">PKR <span id="footer-grand-total">0.00</span></div>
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

<style>
    #view-pending-footer .view-order-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        justify-content: flex-end;
        width: 100%;
    }
    #view-pending-footer .view-order-actions .btn {
        min-width: 100px;
    }
</style>

<script>
    window.PAYMENT_OPTIONS = @json($paymentOptions ?? ['methods' => [], 'accounts' => []]);

    function isSaleAdjustMethod(methodId) {
        return methodId === 'discount' || methodId === 'return';
    }

    function paymentMethodLabel(methodId) {
        if (methodId === 'discount') return 'Discount';
        if (methodId === 'return') return 'Return';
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

    function formatPaymentSplitsLabel(splits) {
        if (!splits || !splits.length) return '';
        return splits.map(function (s) {
            var label = s.label || formatPaymentReceived(s.payment_method, s.payment_account);
            var amount = parseFloat(s.amount) || 0;
            return label + ' (PKR ' + amount.toFixed(2) + ')';
        }).join(' + ');
    }

    // Print / Share / Download buttons for View Order modal
    function buildViewOrderFooter(data) {
        window._lastOrderView = data;
        return '' +
            '<div class="view-order-actions">' +
                '<button type="button" class="btn btn-primary" onclick="printOrderReceipt()">' +
                    '<i class="fa fa-print"></i> Print' +
                '</button>' +
                '<button type="button" class="btn btn-warning" onclick="downloadOrderReceipt()">' +
                    '<i class="fa fa-download"></i> Download' +
                '</button>' +
                '<button type="button" class="btn btn-success" onclick="shareOrderReceipt()">' +
                    '<i class="fa fa-share-alt"></i> Share' +
                '</button>' +
                '<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>' +
            '</div>';
    }

    function printOrderReceipt() {
        var data = window._lastOrderView;
        if (!data) return;
        var url = data.receipt_url || ("{{ url('pending-orders') }}/" + data.id + '/receipt');
        window.open(url, '_blank');
    }

    function downloadOrderReceipt() {
        var data = window._lastOrderView;
        if (!data) return;
        var url = data.download_url || ("{{ url('pending-orders') }}/" + data.id + '/receipt/download');
        window.location.href = url;
    }

    function shareOrderReceipt() {
        var data = window._lastOrderView;
        if (!data) return;
        if (data.whatsapp_url) {
            window.open(data.whatsapp_url, '_blank');
            return;
        }
        window.open((data.receipt_url || ("{{ url('pending-orders') }}/" + data.id + '/receipt')), '_blank');
    }

    function methodNeedsAccount(methodId) {
        var methods = (window.PAYMENT_OPTIONS && window.PAYMENT_OPTIONS.methods) || [];
        for (var i = 0; i < methods.length; i++) {
            if (methods[i].id === methodId) return !!methods[i].needs_account;
        }
        return methodId === 'easypaisa' || methodId === 'jazzcash' || methodId === 'bank_account';
    }

    function getSaleAdjustType() {
        var $active = $('#so-adjust-fields .so-adjust-type-btn.is-active');
        return ($active.data('type') || 'discount');
    }

    function updateSaleAdjustLabel() {
        var type = getSaleAdjustType();
        $('#so_adjust_amount_label').text(type === 'return' ? 'Return amount' : 'Discount amount');
    }

    function getSaleAdjustAmount() {
        if (!$('#so-adjust-btn').hasClass('is-selected')) {
            return 0;
        }
        return parseFloat($('#so_adjust_amount').val()) || 0;
    }

    function setSaleAdjust(on, type, amount) {
        $('#so-adjust-btn').toggleClass('is-selected', !!on);
        $('#so-adjust-fields').toggle(!!on);
        if (!on) {
            $('#so_adjust_amount').val('');
        } else {
            if (type) {
                $('#so-adjust-fields .so-adjust-type-btn').removeClass('is-active');
                $('#so-adjust-fields .so-adjust-type-btn[data-type="' + type + '"]').addClass('is-active');
                updateSaleAdjustLabel();
            }
            if (amount != null && amount !== '') {
                $('#so_adjust_amount').val(parseFloat(amount) || amount);
            }
        }
        if (typeof updateTotalRemaining === 'function') {
            updateTotalRemaining();
        }
        rebuildPayHiddenInputs();
    }

    function resetSaleAdjust() {
        setSaleAdjust(false, 'discount', '');
    }

    function appendSaleAdjustHidden($hidden) {
        var amount = getSaleAdjustAmount();
        var type = getSaleAdjustType();
        if (amount > 0) {
            $hidden.append(
                '<input type="hidden" name="pay_method[]" value="' + type + '">' +
                '<input type="hidden" name="pay_account[]" value="">' +
                '<input type="hidden" name="pay_amount[]" value="' + amount + '">'
            );
        }
    }

    window.PAY_SPLITS = [];
    window.PAY_SPLIT_MODE = false;

    function isPaySplitMode() {
        return !!window.PAY_SPLIT_MODE;
    }

    function setPaySplitMode(on) {
        window.PAY_SPLIT_MODE = !!on;
        $('#pay-split-toggle').prop('checked', window.PAY_SPLIT_MODE);
        $('#modal-form').toggleClass('pay-split-mode', window.PAY_SPLIT_MODE);
        $('#total_paid').prop('readonly', window.PAY_SPLIT_MODE);

        if (window.PAY_SPLIT_MODE) {
            var method = $('#payment_method').val();
            var account = $('#payment_account').val();
            var paid = parseFloat($('#total_paid').val()) || 0;
            if (!window.PAY_SPLITS.length && method && !isSaleAdjustMethod(method) && paid > 0) {
                window.PAY_SPLITS.push({
                    payment_method: method,
                    payment_account: method === 'cash' ? null : account,
                    amount: paid
                });
            }
            syncPaidFromSplits();
            updateSimplePaySummary();
        } else {
            if (window.PAY_SPLITS.length) {
                var first = window.PAY_SPLITS[0];
                var sum = 0;
                window.PAY_SPLITS.forEach(function (s) { sum += parseFloat(s.amount) || 0; });
                setSimplePaymentSelection(first.payment_method, first.payment_account);
                $('#total_paid').val(sum ? sum.toFixed(2) : '0');
                window.PAY_SPLITS = [];
                renderPaySplitsList();
            }
            $('#composer_pay_amount').val('');
            updateSimplePaySummary();
            if (typeof updateTotalRemaining === 'function') {
                updateTotalRemaining();
            }
            rebuildPayHiddenInputs();
        }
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
            var selected = selectedAccountId && String(selectedAccountId) === String(acc.id) ? ' is-selected' : '';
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

    function updateSimplePaySummary() {
        var $summary = $('#pay-selected-summary');
        if (isPaySplitMode()) {
            $summary.removeClass('is-visible').text('');
            return;
        }
        var method = $('#payment_method').val();
        var account = $('#payment_account').val();
        if (!method) {
            $summary.removeClass('is-visible').text('');
            return;
        }
        $summary.addClass('is-visible').text('Selected: ' + formatPaymentReceived(method, account));
    }

    function setSimplePaymentSelection(methodId, accountId) {
        methodId = methodId || '';
        accountId = accountId || '';
        if (isSaleAdjustMethod(methodId)) {
            methodId = '';
            accountId = '';
        }
        $('#payment_method').val(methodId);
        $('#payment_account').val(methodId === 'cash' ? '' : accountId);
        $('#pay-method-grid .pay-method-btn:not(.so-adjust-btn)').removeClass('is-selected');
        if (methodId) {
            $('#pay-method-grid .pay-method-btn[data-method="' + methodId + '"]').addClass('is-selected');
        }
        if (methodId && methodNeedsAccount(methodId)) {
            renderPayAccounts(methodId, accountId);
        } else {
            $('#pay-account-wrap').removeClass('is-visible');
            $('#pay-account-list').empty();
        }
        updateSimplePaySummary();
        if (!isPaySplitMode()) {
            rebuildPayHiddenInputs();
        }
    }

    function rebuildPayHiddenInputs() {
        var $hidden = $('#pay-hidden-inputs');
        $hidden.empty();

        if (isPaySplitMode()) {
            (window.PAY_SPLITS || []).forEach(function (split) {
                if (isSaleAdjustMethod(split.payment_method || '')) {
                    return;
                }
                var amount = parseFloat(split.amount) || 0;
                $hidden.append(
                    '<input type="hidden" name="pay_method[]" value="' + (split.payment_method || '') + '">' +
                    '<input type="hidden" name="pay_account[]" value="' + (split.payment_account || '') + '">' +
                    '<input type="hidden" name="pay_amount[]" value="' + amount + '">'
                );
            });
            appendSaleAdjustHidden($hidden);
            return;
        }

        var method = $('#payment_method').val();
        var account = $('#payment_account').val();
        var paid = parseFloat($('#total_paid').val()) || 0;
        if (method && !isSaleAdjustMethod(method) && paid > 0) {
            $hidden.append(
                '<input type="hidden" name="pay_method[]" value="' + method + '">' +
                '<input type="hidden" name="pay_account[]" value="' + (method === 'cash' ? '' : (account || '')) + '">' +
                '<input type="hidden" name="pay_amount[]" value="' + paid + '">'
            );
        }
        appendSaleAdjustHidden($hidden);
    }

    function syncPaidFromSplits() {
        if (!isPaySplitMode()) {
            return;
        }
        var total = 0;
        (window.PAY_SPLITS || []).forEach(function (s) {
            if (isSaleAdjustMethod(s.payment_method || '')) {
                return;
            }
            total += parseFloat(s.amount) || 0;
        });
        $('#total_paid').val(total ? total.toFixed(2) : '0');
        if (typeof updateTotalRemaining === 'function') {
            updateTotalRemaining();
        }
        renderPaySplitsList();
    }

    function renderPaySplitsList() {
        var $list = $('#pay-splits-list');
        $list.empty();

        (window.PAY_SPLITS || []).forEach(function (split, index) {
            if (isSaleAdjustMethod(split.payment_method || '')) {
                return;
            }
            var label = formatPaymentReceived(split.payment_method, split.payment_account);
            var amount = parseFloat(split.amount) || 0;
            $list.append(
                '<div class="pay-split-chip" data-index="' + index + '">' +
                    '<div class="pay-split-chip-text">' + label + ' · PKR ' + amount.toFixed(2) + '</div>' +
                    '<button type="button" class="pay-split-chip-remove" title="Remove">&times;</button>' +
                '</div>'
            );
        });
        rebuildPayHiddenInputs();
    }

    function addComposerPayment() {
        var method = $('#payment_method').val();
        var account = $('#payment_account').val();
        var amount = parseFloat($('#composer_pay_amount').val()) || 0;

        if (!method || isSaleAdjustMethod(method)) {
            swal('Payment method', 'Please select how payment was received.', 'warning');
            return;
        }
        if (amount <= 0) {
            swal('Amount', 'Please enter the payment amount.', 'warning');
            return;
        }
        if (methodNeedsAccount(method) && !account) {
            swal('Payment account', 'Please select the account that received the payment.', 'warning');
            return;
        }

        window.PAY_SPLITS.push({
            payment_method: method,
            payment_account: method === 'cash' ? null : account,
            amount: amount
        });
        syncPaidFromSplits();
        setSimplePaymentSelection('', '');
        $('#composer_pay_amount').val('');
    }

    function resetPaymentSelection() {
        window.PAY_SPLITS = [];
        setPaySplitMode(false);
        setSimplePaymentSelection('', '');
        $('#composer_pay_amount').val('');
        $('#total_paid').val('');
        resetSaleAdjust();
        renderPaySplitsList();
        rebuildPayHiddenInputs();
        if (typeof updateTotalRemaining === 'function') {
            updateTotalRemaining();
        }
    }

    function setPaymentSelection(methodId, accountId, amount) {
        setPaySplitMode(false);
        window.PAY_SPLITS = [];
        renderPaySplitsList();
        setSimplePaymentSelection(methodId, accountId);
        if (amount != null && amount !== '') {
            $('#total_paid').val(amount);
        }
        rebuildPayHiddenInputs();
        if (typeof updateTotalRemaining === 'function') {
            updateTotalRemaining();
        }
    }

    function setPaymentSplits(splits) {
        var moneySplits = [];
        var adjustAmount = 0;
        var adjustType = 'discount';
        (splits || []).forEach(function (split) {
            var m = split.payment_method || '';
            if (isSaleAdjustMethod(m)) {
                adjustAmount += parseFloat(split.amount) || 0;
                adjustType = m;
            } else {
                moneySplits.push(split);
            }
        });

        setSaleAdjust(adjustAmount > 0, adjustType, adjustAmount > 0 ? adjustAmount : '');

        window.PAY_SPLITS = [];
        if (moneySplits.length > 1) {
            setPaySplitMode(true);
            moneySplits.forEach(function (split) {
                window.PAY_SPLITS.push({
                    payment_method: split.payment_method,
                    payment_account: split.payment_account,
                    amount: parseFloat(split.amount) || 0
                });
            });
            syncPaidFromSplits();
            setSimplePaymentSelection('', '');
            return;
        }

        setPaySplitMode(false);
        if (moneySplits.length === 1) {
            setSimplePaymentSelection(moneySplits[0].payment_method, moneySplits[0].payment_account);
            $('#total_paid').val(moneySplits[0].amount != null ? moneySplits[0].amount : '');
        } else {
            setSimplePaymentSelection('', '');
            $('#total_paid').val(adjustAmount > 0 ? '0' : '');
        }
        rebuildPayHiddenInputs();
        if (typeof updateTotalRemaining === 'function') {
            updateTotalRemaining();
        }
    }

    function validatePaymentSelectionClient() {
        var totalPaid = parseFloat($('#total_paid').val()) || 0;
        var adjust = getSaleAdjustAmount();

        if ($('#so-adjust-btn').hasClass('is-selected') && adjust <= 0) {
            swal('Adjust', 'Enter amount, or turn off Adjust.', 'warning');
            return false;
        }

        if (isPaySplitMode()) {
            if (totalPaid > 0) {
                if ($('#payment_method').val() || (parseFloat($('#composer_pay_amount').val()) || 0) > 0) {
                    swal('Add payment', 'Tap “Add this payment” first, or clear the selection.', 'warning');
                    return false;
                }
                if (!(window.PAY_SPLITS || []).length) {
                    swal('Split payment', 'Add at least one payment, or turn off Split payment.', 'warning');
                    return false;
                }
                for (var i = 0; i < (window.PAY_SPLITS || []).length; i++) {
                    var s = window.PAY_SPLITS[i];
                    if (!s.payment_method || isSaleAdjustMethod(s.payment_method) || !(parseFloat(s.amount) > 0)) {
                        swal('Payment split', 'Each payment must have a method and amount.', 'warning');
                        return false;
                    }
                    if (methodNeedsAccount(s.payment_method) && !s.payment_account) {
                        swal('Payment account', 'Please select the account for each non-cash payment.', 'warning');
                        return false;
                    }
                }
            }
            rebuildPayHiddenInputs();
            return true;
        }

        if (totalPaid <= 0) {
            rebuildPayHiddenInputs();
            return true;
        }
        var method = $('#payment_method').val();
        if (!method || isSaleAdjustMethod(method)) {
            swal('Payment method', 'Please select how payment was received.', 'warning');
            return false;
        }
        if (methodNeedsAccount(method) && !$('#payment_account').val()) {
            swal('Payment account', 'Please select the account that received the payment.', 'warning');
            return false;
        }
        rebuildPayHiddenInputs();
        return true;
    }

    function bindPaymentPickerEvents() {
        $(document).off('change.paySplitToggle').on('change.paySplitToggle', '#pay-split-toggle', function () {
            setPaySplitMode($(this).is(':checked'));
        });

        $(document).off('click.soAdjustBtn').on('click.soAdjustBtn', '#so-adjust-btn', function (e) {
            e.preventDefault();
            e.stopPropagation();
            var turnOn = !$(this).hasClass('is-selected');
            setSaleAdjust(turnOn, getSaleAdjustType(), turnOn ? $('#so_adjust_amount').val() : '');
            if (turnOn) {
                $('#so_adjust_amount').focus();
            }
        });

        $(document).off('click.soAdjustType').on('click.soAdjustType', '#so-adjust-fields .so-adjust-type-btn', function (e) {
            e.preventDefault();
            $('#so-adjust-fields .so-adjust-type-btn').removeClass('is-active');
            $(this).addClass('is-active');
            updateSaleAdjustLabel();
            rebuildPayHiddenInputs();
        });

        $(document).off('input.soAdjustAmount').on('input.soAdjustAmount', '#so_adjust_amount', function () {
            if (typeof updateTotalRemaining === 'function') {
                updateTotalRemaining();
            }
            rebuildPayHiddenInputs();
        });

        $(document).off('click.payMethod').on('click.payMethod', '#pay-method-grid .pay-method-btn:not(.so-adjust-btn)', function () {
            var method = $(this).data('method');
            var previous = $('#payment_method').val();
            setSimplePaymentSelection(method, method === previous ? $('#payment_account').val() : '');
        });

        $(document).off('click.payAccount').on('click.payAccount', '#pay-account-list .pay-account-btn', function () {
            var accountId = $(this).data('account');
            $('#payment_account').val(accountId);
            $('#pay-account-list .pay-account-btn').removeClass('is-selected');
            $(this).addClass('is-selected');
            updateSimplePaySummary();
            if (!isPaySplitMode()) {
                rebuildPayHiddenInputs();
            }
        });

        $(document).off('click.addPayRow').on('click.addPayRow', '#add-pay-row', function () {
            addComposerPayment();
        });

        $(document).off('click.removePaySplit').on('click.removePaySplit', '#pay-splits-list .pay-split-chip-remove', function () {
            var index = $(this).closest('.pay-split-chip').data('index');
            window.PAY_SPLITS.splice(index, 1);
            syncPaidFromSplits();
        });

        $(document).off('input.totalPaidSimple').on('input.totalPaidSimple', '#total_paid', function () {
            if (!isPaySplitMode()) {
                rebuildPayHiddenInputs();
            }
        });
    }

    function showSaleOrderToast(message, type) {
        var $toast = $('#so-toast');
        if (!$toast.length) {
            $toast = $('<div id="so-toast" class="so-toast" role="status" aria-live="polite"></div>');
            $('body').append($toast);
        }
        clearTimeout(window._soToastTimer);
        $toast
            .toggleClass('so-toast-warn', type === 'warn')
            .text(message)
            .addClass('is-visible');
        window._soToastTimer = setTimeout(function () {
            $toast.removeClass('is-visible');
        }, 2200);
    }

    function getProductRowName($row) {
        var productName = $row.find('.product-select option:selected').text() || '';
        if (!productName || productName.indexOf('Choose') === 0 || !$row.find('.product-select').val()) {
            return '';
        }
        return $.trim(productName);
    }

    function updateProductRowSummary($row) {
        var index = $row.index() + 1;
        var productName = getProductRowName($row);
        var qty = $row.find('input[name="qty[]"]').val() || '';
        var total = $row.find('input[name="total[]"]').val() || '';

        $row.find('.product-card-title').text(productName || ('Product ' + index));

        var parts = [];
        if ($row.hasClass('is-confirmed') && productName) {
            parts.push('Added');
        }
        if (qty) parts.push('Qty ' + qty);
        if (total) parts.push('PKR ' + total);
        $row.find('.product-card-summary').text(parts.length ? parts.join(' · ') : 'Tap to edit');
    }

    function expandProductRow($row) {
        $('#product-wrapper .product-row').removeClass('is-expanded');
        $row.addClass('is-expanded');
    }

    function collapseAllProductRows() {
        $('#product-wrapper .product-row').removeClass('is-expanded');
    }

    function confirmProductRow($row) {
        var productId = $row.find('.product-select').val();
        var productName = getProductRowName($row);
        var qty = parseFloat($row.find('input[name="qty[]"]').val());
        var price = parseFloat($row.find('input[name="price[]"]').val());

        if (!productId) {
            showSaleOrderToast('Select a product first', 'warn');
            return false;
        }
        if (!qty || qty <= 0) {
            showSaleOrderToast('Enter quantity for ' + productName, 'warn');
            return false;
        }
        if (isNaN(price) || price < 0) {
            showSaleOrderToast('Enter price for ' + productName, 'warn');
            return false;
        }

        $row.addClass('is-confirmed').removeClass('is-expanded');
        updateProductRowSummary($row);
        if (typeof updateGrandTotal === 'function') {
            updateGrandTotal();
        }
        showSaleOrderToast('Product added · ' + productName);
        return true;
    }

    function updateProductsCount() {
        var n = $('#product-wrapper .product-row').length;
        $('#products-count').text(n + (n === 1 ? ' item' : ' items'));
    }

    function syncFooterGrandTotal() {
        $('#footer-grand-total').text($('#grand-total').text());
    }

    function bindProductRowEvents() {
        $(document).off('click.productToggle').on('click.productToggle', '#modal-form .product-toggle', function () {
            var $row = $(this).closest('.product-row');
            if ($row.hasClass('is-expanded')) {
                $row.removeClass('is-expanded');
                updateProductRowSummary($row);
            } else {
                expandProductRow($row);
            }
        });

        $(document).off('click.confirmProduct').on('click.confirmProduct', '#modal-form .confirm-product', function () {
            confirmProductRow($(this).closest('.product-row'));
        });
    }
</script>
