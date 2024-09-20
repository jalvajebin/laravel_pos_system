<div class="col-12">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title mb-3 university_heading">Add University</h4>
            <form id="universityForm">
                @csrf
                <input type="hidden" name="university_id" id="university_id">
                <div class="row">
                    <div class="col-sm-4">
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 me-3">
                                <img src="{{ asset('assets/images/flags/emty.png') }}" alt=""
                                    class="avatar-md rounded-circle img-thumbnail1">
                            </div>
                            <div class="flex-grow-1 align-self-center">
                                <div class="mb-3">
                                    <label for="formFile" class="form-label">Product Image<span
                                            style="color:#ff0000">*</span> </label>
                                    <input class="form-control" type="file" id="uploadFile1" name="product_image">

                                </div>
                                <span class="logo_validation error-validation" style="color: red;"></span>
                            </div>

                        </div>
                    </div>

                    <div class="col-sm-4">
                        <div class="mb-3">
                            <label for="name">Product Name <span style="color:#ff0000">*</span></label>
                            <input id="name" name="name" type="text" class="form-control"
                                placeholder="Enter Product Name">
                            <span class="name_validation error-validation" style="color: red;"></span>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="mb-3">
                            <label for="location">Location <span style="color:#ff0000">*</span></label>
                            <input id="location" name="location" type="text" class="form-control"
                                placeholder="Location">
                            <input type="hidden" name="latitude" id="latitude">
                            <input type="hidden" name="longitude" id="longitude">
                            <span class="location_validation error-validation" style="color: red;"></span>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="mb-3">
                            <label for="est_year">Established Year <span style="color:#ff0000">*</span></label>
                            <input id="est_year" name="est_year" class="form-control numberValidation" type="text"
                                placeholder="Enter established year" maxlength="4">
                            <span class="estd_validation error-validation" style="color: red;"></span>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="mb-3">
                            <label for="email">Email Address <span style="color:#ff0000">*</span></label>
                            <input id="email" name="email" type="text" class="form-control"
                                placeholder="Enter Email">
                            <span class="email_validation error-validation" style="color: red;"></span>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="mb-3">
                            <label for="phone">Phone Number <span style="color:#ff0000">*</span></label>
                            <input id="phone" name="phone" type="text" class="form-control"
                                placeholder="Enter Phone Number">
                            <span class="phone_validation error-validation" style="color: red;"></span>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="mb-3">
                            <label for="website">Website <span style="color:#ff0000">*</span></label>
                            <input id="website" name="website" type="text" class="form-control"
                                placeholder="Enter Website">
                            <span class="website_validation error-validation" style="color: red;"></span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="description">University Description <span
                                    style="color:#ff0000">*</span></label>
                            <textarea class="form-control" id="description" name="description" rows="2"
                                placeholder="University Description"></textarea>
                            <span class="description_validation error-validation" style="color: red;"></span>
                        </div>
                    </div>
                </div>
                <div class="d-flex flex-wrap left_side gap-2">
                    <button type="submit" id="universitySubmitButton" onclick="addProduct(event)"
                        class="btn btn-x btn-primary waves-effect waves-light">Add
                    </button>
                    <button type="button" onclick="productAddForm(3)"
                        class="btn btn-x btn-secondary waves-effect waves-light">Cancel</button>
                </div>
            </form>

        </div>
    </div>
</div>
<!-- ............................Multiple image ........................................... -->


<!-- image should not be blank or not greater than 5 -->
<!-- <script>
    $('document').ready(function(e) {
        $(document).on('click', '.upload-image', function(e) {
            // $('.upload-image').click(function(e) {
            var imageDiv = $(".boxDiv").length;
            if (imageDiv == '') {
                alert('Please upload image'); // Check here image selected or not
                return false;
            } else
            if (imageDiv > 5) {
                alert(
                    'You can upload only 5 images'); //You can select only 5 images at a time to upload
                return false;
            } else if (imageDiv != '' && imageDiv <
                6) { // image should not be blank or not greater than 5
                $("#upload_image").submit();
            }
        });
    });
</script> -->
