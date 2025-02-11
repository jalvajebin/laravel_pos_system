<!-- Modal -->
<div class="modal fade bs-example-modal-md" id="barcodeModal" tabindex="-1" role="dialog"
    aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title heading" id="myExtraLargeModalLabel">Print Barcode</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="barcodeContent">
                <form id="barcodeForm">
                    <input type="hidden" id="product_id" name="product_id">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="name">Show Product Name<span style="color:#ff0000">*</span></label>
                                <div class="form-check form-switch">
                                    <input class="form-check-input course-status" type="checkbox" role="switch"
                                        id="showProduct" checked>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="name">Show Price<span style="color:#ff0000">*</span></label>
                                <div class="form-check form-switch">
                                    <input class="form-check-input course-status" type="checkbox" role="switch"
                                        id="showPrice" checked>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 mt-4">
                            <div class="mb-3">
                                <label for="name">Quantity<span style="color:#ff0000">*</span></label>
                                <input type="text" class="form-control" name="quantity" id="quantity"
                                    value="10">
                            </div>
                        </div>
                    </div>
                    <button type="submit" id="barcodeButton" class="btn btn-primary waves-effect waves-light"
                        onclick="generateBarcode(event)">Print <i class="mdi mdi-printer"></i> </button>
                </form>
            </div>
        </div>
    </div>
</div>
