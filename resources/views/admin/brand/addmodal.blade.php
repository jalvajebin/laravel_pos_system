<!-- Modal -->
<div class="modal fade bs-example-modal-md" id="brandModal" tabindex="-1" role="dialog"
    aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title heading" id="myExtraLargeModalLabel"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="brandForm">
                    @csrf
                    <input type="hidden" class="id" name="id" id="id">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="name">Name<span style="color:#ff0000">*</span></label>
                            <input id="name" name="name" type="text" class="form-control"
                                placeholder="Enter brand name">
                            <span class="name_validation error-validation" style="color: red;"></span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 me-3">
                                <img src="{{ asset('assets/images/flags/emty.png') }}" alt=""
                                    class="avatar-md rounded-circle img-thumbnail1">
                            </div>
                            <div class="flex-grow-1 align-self-center">
                                <div class="mb-3">
                                    <label for="formFile" class="form-label">Brand Icon<span
                                            style="color:#ff0000">*</span> </label>
                                    <input class="form-control" type="file" id="uploadFile1" name="icon">
                                </div>
                                <span class="icon_validation error-validation" style="color: red;"></span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal"
                            onclick="cancel()">Close</button>
                        <button type="submit" id="brandButton" class="btn btn-primary waves-effect waves-light"
                            onclick="addBrand(event)">Add </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
