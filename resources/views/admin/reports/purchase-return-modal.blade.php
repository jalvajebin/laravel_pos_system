<div class="modal fade bs-example-modal-xl" id="purchaseReturnModal" tabindex="-1" role="dialog"
    aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header p-4">
                <h5 class="modal-title heading" id="myExtraLargeModalLabel">
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form class="purchaseReturnForm" id="purchaseReturnForm">
                @csrf
                <input type="hidden" class="id" name="id" id="id">
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="mb-4">
                                <label for="name">Format<span style="color:#ff0000">*</span></label>
                                <select class="form-control" name="export" id="exportPurchaseReturn">
                                    <option value ="Excel"> Excel</option>
                                    <option value ="PDF"> Pdf</option>
                                    <option value ="CSV"> Csv</option>
                                </select>
                                <span class="date-validation error-validation" style="color:red;"></span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-4">
                                <label for="name"> Status <span style="color:#ff0000">*</span></label>
                                <select class="form-control" id="purchaseReturnFilter" class="form-control w-50 me-2">
                                    <option value="">All</option>
                                    <option value="PAID">Paid</option>
                                    <option value="UNPAID">Unpaid</option>
                                </select>
                                <span class="customer-validation error-validation" style="color:red;"></span>
                            </div>
                        </div>                   
                    </div>
                </div>
                <div class="modal-footer p-4">
                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary waves-effect waves-light" onclick="addPurchaseReturn(event)">Export</button>
                </div>
            </form>
        </div>
    </div>
</div>