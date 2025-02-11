<!-- Modal -->
<div class="modal fade bs-example-modal-md" id="bannerModal" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title banner_heading" id="myExtraLargeModalLabel">Add Banner</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="bannerForm">
                    @csrf
                    <input type="hidden" class="id" name="id" id="id">
                    <div class="mb-3">
                        <div class="col-md-12">
                            <div class="d-flex align-items-start">
                                <div class="flex-shrink-0 me-3">
                                    <img src="{{ asset('assets/images/flags/emty.png') }}" alt="" class="avatar-md rounded-circle img-thumbnail">
                                </div>
                                <div class="flex-grow-1 align-self-center">
                                    <div class="mb-3">
                                        <label for="bannerImage" class="form-label">App Banner<span style="color:#ff0000">*</span></label>
                                        <input class="form-control" type="file" id="bannerImage" name="banner">
    
                                    </div>
                                    <span class="logo_validation error-validation" style="color: red;"></span>
                                </div>
    
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Close</button>
                        <button type="submit" id="bannerButton" class="btn btn-primary waves-effect waves-light" onclick="addBanner(event)">Add Banner</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
