<div class="modal fade" id="modal-form" tabindex="1" role="dialog" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="form-item" method="post" class="form-horizontal" data-toggle="validator">
                {{ csrf_field() }} {{ method_field('POST') }}

                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h3 class="modal-title"></h3>
                </div>

                <div class="modal-body" style="padding: 0 30px">
                    <input type="hidden" id="id" name="id">

                    <div class="form-group">
                        <label for="method">Payment Method</label>
                        <select class="form-control" id="method" name="method" required>
                            <option value="">Choose method</option>
                            <option value="easypaisa">EasyPaisa</option>
                            <option value="jazzcash">JazzCash</option>
                            <option value="bank_account">Bank Account</option>
                        </select>
                        <span class="help-block with-errors"></span>
                    </div>

                    <div class="form-group">
                        <label for="name">Name / Label</label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="e.g. HBL Business / Shop EasyPaisa" required>
                        <span class="help-block with-errors"></span>
                    </div>

                    <div class="form-group">
                        <label for="account_no">Account / Phone No</label>
                        <input type="text" class="form-control" id="account_no" name="account_no" placeholder="e.g. 0300-1111111 or ****1234">
                        <span class="help-block with-errors"></span>
                    </div>

                    <div class="form-group">
                        <label for="sort_order">Sort Order</label>
                        <input type="number" class="form-control" id="sort_order" name="sort_order" value="0" min="0" step="1">
                    </div>

                    <div class="form-group">
                        <label>
                            <input type="checkbox" id="is_active" name="is_active" value="1" checked>
                            Active (show in sale order form)
                        </label>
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
