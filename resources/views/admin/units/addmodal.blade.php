<!-- Modal -->
<div class="modal fade bs-example-modal-md" id="unitModal" tabindex="-1" role="dialog"
    aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title heading" id="myExtraLargeModalLabel"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="unitForm">
                    @csrf
                    <input type="hidden" class="id" name="id" id="id">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="name">Name<span style="color:#ff0000">*</span></label>
                            <input id="name" name="name" type="text" class="form-control"
                                placeholder="Enter name">
                            <span class="name_validation error-validation" style="color: red;"></span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="short_name">Short Names<span style="color:#ff0000">*</span></label>
                            <input type="text" name="short_name" id="short_name" class="form-control"
                                placeholder="Enter short names">
                            <span class="short_validation error-validation" style="color: red;"></span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal"
                            onclick="cancel()">Close</button>
                        <button type="submit" id="uniButton" class="btn btn-primary waves-effect waves-light"
                            onclick="createUnit(event)">Add </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
