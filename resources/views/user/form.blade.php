<div class="modal fade" id="modal-form" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="form-item" method="post" data-toggle="validator">
                {{ csrf_field() }} {{ method_field('POST') }}
                <input type="hidden" id="id" name="id">
                <input type="hidden" id="name" name="name">
                <input type="hidden" id="email" name="email">

                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h3 class="modal-title">Bill Series</h3>
                </div>

                <div class="modal-body">
                    <p class="text-muted" id="user-label"></p>
                    <div class="form-group">
                        <label for="bill_series">Starting bill number</label>
                        <input type="text" class="form-control" id="bill_series" name="bill_series"
                               placeholder="US2600" maxlength="50">
                        <span class="help-block">e.g. US2600 — then US2601, US2602… Change this when a new bill book starts.</span>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
