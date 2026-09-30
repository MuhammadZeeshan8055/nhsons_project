<div class="modal fade{{ !empty($isSalesperson) ? ' staff-ledger-modal' : '' }}" id="modal-form" tabindex="1" role="dialog" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog{{ empty($isSalesperson) ? ' modal-lg' : '' }}">
        <div class="modal-content">
            <form id="form-item" method="post" class="form-horizontal" data-toggle="validator" enctype="multipart/form-data">
                {{ csrf_field() }} {{ method_field('POST') }}

                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h3 class="modal-title"></h3>
                </div>

                <div class="modal-body">
                    <input type="hidden" id="id" name="id">
                    <input type="hidden" name="entry_type" id="entry_type" value="payment">
                    <input type="hidden" name="bill_amount" id="bill_amount" value="0">
                    <input type="hidden" name="amount_paid" id="amount_paid_hidden" value="0">

                    <div class="box-body">
                        <div class="form-group">
                            <label>Customers</label>
                            <select name="customer_id" class="form-control select" id="ledger_customer_id"
                                    data-placeholder="Search customer name..." required>
                                <option value="">-- Choose Customer --</option>
                                @foreach($customers as $id => $name)
                                    <option value="{{ $id }}" {{ request('customer_id') == $id ? 'selected' : '' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                            <span class="help-block with-errors"></span>
                        </div>

                        <div class="form-group{{ !empty($isSalesperson) ? ' staff-ledger-hidden' : '' }}">
                            <label for="salesman_id">Sales Person</label>
                            @if(!empty($isSalesperson))
                                <input type="hidden" name="salesman_id" id="salesman_id" value="{{ $lockedSalespersonId }}">
                                <select class="form-control" disabled>
                                    @foreach($users as $id => $name)
                                        @if($id == $lockedSalespersonId)
                                            <option value="{{ $id }}" selected>{{ $name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            @else
                                <select name="salesman_id" id="salesman_id" class="form-control select customer-select" required>
                                    <option value="">Select Sales Person</option>
                                    @foreach($users as $id => $name)
                                        <option value="{{ $id }}">{{ $name }}</option>
                                    @endforeach
                                </select>
                            @endif
                        </div>

                        {{-- Payment: due / amount paid / remaining --}}
                        <div id="ledger-payment-fields">
                            <div class="row ledger-amount-row">
                                <div class="col-xs-4 col-md-4">
                                    <div class="form-group">
                                        <label for="current_due">Current Due</label>
                                        <input type="text" class="form-control" id="current_due" readonly>
                                        <span class="help-block text-muted staff-ledger-help">Outstanding balance now</span>
                                    </div>
                                </div>
                                <div class="col-xs-4 col-md-4">
                                    <div class="form-group">
                                        <label for="ledger_amount_paid">Amount Paid</label>
                                        <input type="text" class="form-control ledger-amount-input" id="ledger_amount_paid" inputmode="decimal">
                                        <span class="help-block with-errors"></span>
                                    </div>
                                </div>
                                <div class="col-xs-4 col-md-4">
                                    <div class="form-group">
                                        <label for="ledger_remaining" id="ledger_remaining_label">Remaining</label>
                                        <input type="text" class="form-control" id="ledger_remaining" readonly>
                                        <span class="help-block text-muted staff-ledger-help">Due after this payment</span>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group" id="ledger-payment-section" style="display:none;">
                                <p class="ledger-pay-section-title">Payment received by</p>

                                <div class="ledger-pay-splits-list ledger-pay-split-only" id="ledger-pay-splits-list"></div>
                                <div id="ledger-pay-hidden-inputs"></div>

                                <input type="hidden" id="payment_method" value="">
                                <input type="hidden" id="payment_account" value="">

                                <div class="ledger-pay-method-grid" id="ledger-pay-method-grid">
                                    @foreach(($paymentOptions['methods'] ?? []) as $method)
                                        <button type="button"
                                                class="ledger-pay-method-btn"
                                                data-method="{{ $method['id'] }}"
                                                data-needs-account="{{ !empty($method['needs_account']) ? '1' : '0' }}">
                                            <span class="ledger-pay-icon">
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
                                    <button type="button" class="ledger-pay-method-btn ledger-adjust-btn" id="ledger-adjust-btn">
                                        <span class="ledger-pay-icon">±</span>
                                        <span>Adjust</span>
                                    </button>
                                </div>

                                <div class="ledger-adjust-fields" id="ledger-adjust-fields" style="display:none;">
                                    <label class="ledger-pay-label">Type</label>
                                    <div class="ledger-adjust-type-toggle">
                                        <button type="button" class="ledger-adjust-type-btn is-active" data-type="discount">Discount</button>
                                        <button type="button" class="ledger-adjust-type-btn" data-type="return">Return</button>
                                    </div>
                                    <label class="ledger-pay-label" for="ledger_adjust_amount" id="ledger_adjust_amount_label">Discount amount</label>
                                    <input type="text" class="form-control" id="ledger_adjust_amount" placeholder="e.g. 500" inputmode="decimal">
                                </div>

                                <div class="ledger-pay-account-wrap" id="ledger-pay-account-wrap">
                                    <label class="ledger-pay-label" style="margin-top:4px;">Account</label>
                                    <div class="ledger-pay-account-list" id="ledger-pay-account-list"></div>
                                </div>

                                <div class="ledger-pay-selected-summary" id="ledger-pay-summary"></div>

                                <div class="ledger-pay-amount-wrap ledger-pay-split-only">
                                    <label class="ledger-pay-label" for="ledger_composer_pay_amount">Amount for this method</label>
                                    <input type="number" step="any" id="ledger_composer_pay_amount" class="form-control" placeholder="e.g. 10000" inputmode="decimal">
                                </div>

                                <button type="button" id="ledger-add-pay-row" class="btn btn-success ledger-pay-split-only">
                                    <i class="fa fa-plus"></i> Add this payment
                                </button>

                                <label class="ledger-pay-split-toggle">
                                    <input type="checkbox" id="ledger-pay-split-toggle">
                                    Split payment (Cash + Bank etc.)
                                </label>
                                <p class="ledger-pay-split-hint ledger-pay-split-only">Tap method → account → amount → Add. Repeat for each part.</p>
                            </div>
                        </div>

                        {{-- Charge: amount only --}}
                        <div id="ledger-charge-fields" style="display:none;">
                            <div class="form-group">
                                <label for="ledger_amount_charge">Amount</label>
                                <input type="text" class="form-control ledger-amount-input" id="ledger_amount_charge" inputmode="decimal">
                                <span class="help-block with-errors"></span>
                            </div>
                        </div>

                        <input type="hidden" name="ledger_amount" id="ledger_amount" value="">

                        <div class="form-group">
                            <label for="description">Description <span class="text-muted staff-optional" id="description-optional">(optional)</span></label>
                            <input type="text" class="form-control" id="description" name="description"
                                   >
                            <span class="help-block with-errors"></span>
                        </div>
                        <div class="form-group{{ !empty($isSalesperson) ? ' staff-ledger-hidden' : '' }}">
                            <label>Transaction Date</label>
                            @if(!empty($isSalesperson))
                                <input type="date" class="form-control" id="transaction_date" name="transaction_date"
                                       value="{{ $todayDate }}" min="{{ $todayDate }}" max="{{ $todayDate }}" required>
                            @else
                                <input type="date" class="form-control" id="transaction_date" name="transaction_date">
                                <span class="help-block with-errors"></span>
                            @endif
                        </div>
                        @if(!empty($isSalesperson))
                            <p class="staff-ledger-date-note">Date: <strong>{{ $todayDate }}</strong></p>
                        @endif
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
