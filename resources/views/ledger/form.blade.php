<div class="modal fade" id="modal-form" tabindex="1" role="dialog" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-lg">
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
                    <input type="hidden" name="bill_amount" id="bill_amount" value="0">

                    <div class="box-body">
                        <div class="form-group">
                            <label>Customers</label>
                            <select name="customer_id" class="form-control select" id="ledger_customer_id" required>
                                <option value="">-- Choose Customer --</option>
                                @foreach($customers as $id => $name)
                                    <option value="{{ $id }}" {{ request('customer_id') == $id ? 'selected' : '' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                            <span class="help-block with-errors"></span>
                        </div>

                        <div class="form-group">
                            <label for="salesman_id">Sales Person</label>
                            <select name="salesman_id" id="salesman_id" class="form-control select customer-select" required>
                                <option value="">Select Sales Person</option>
                                @foreach($users as $id => $name)
                                    <option value="{{ $id }}">{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="current_due">Current Due</label>
                                    <input type="text" class="form-control" id="current_due" readonly>
                                    <span class="help-block text-muted">Outstanding balance now</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="amount_paid">Amount Paid</label>
                                    <input type="text" class="form-control" id="amount_paid" name="amount_paid">
                                    <span class="help-block with-errors"></span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="ledger_remaining">Remaining</label>
                                    <input type="text" class="form-control" id="ledger_remaining" readonly>
                                    <span class="help-block text-muted">Due after this payment</span>
                                </div>
                            </div>
                        </div>

                        <div class="form-group" id="ledger-payment-section" style="display:none;">
                            <label>Payment received by</label>
                            <input type="hidden" name="payment_method" id="payment_method" value="">
                            <input type="hidden" name="payment_account" id="payment_account" value="">

                            <div class="btn-group btn-group-justified" style="margin-bottom:8px;" id="ledger-pay-methods">
                                @foreach(($paymentOptions['methods'] ?? []) as $method)
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-default ledger-pay-method" data-method="{{ $method['id'] }}">
                                            {{ $method['label'] }}
                                        </button>
                                    </div>
                                @endforeach
                            </div>

                            <select class="form-control" id="ledger-pay-account" style="display:none;">
                                <option value="">-- Select account --</option>
                            </select>
                            <p class="help-block" id="ledger-pay-summary" style="margin-top:6px;"></p>
                        </div>

                        <div class="form-group">
                            <label>Description</label>
                            <input type="text" class="form-control" id="description" name="description">
                            <span class="help-block with-errors"></span>
                        </div>
                        <div class="form-group">
                            <label>Transaction Date</label>
                            <input type="date" class="form-control" id="transaction_date" name="transaction_date">
                            <span class="help-block with-errors"></span>
                        </div>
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
