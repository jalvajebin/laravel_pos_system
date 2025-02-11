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
                                    <label for="formFile" class="form-label">University logo <span
                                            style="color:#ff0000">*</span> </label>
                                    <input class="form-control" type="file" id="uploadFile1" name="logo">

                                </div>
                                <span class="logo_validation error-validation" style="color: red;"></span>
                            </div>

                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 me-3">
                                <img src="{{ asset('assets/images/flags/emty.png') }}" alt=""
                                    class="avatar-md rounded-circle img-thumbnail">
                            </div>
                            <div class="flex-grow-1 align-self-center">
                                <div class="mb-3">
                                    <label for="formFile" class="form-label">University Banner <span
                                            style="color:#ff0000">*</span> </label>
                                    <input class="form-control" type="file" id="uploadFile" name="image">

                                </div>
                                <span class="banner_validation error-validation" style="color: red;"></span>
                            </div>

                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="mb-3">
                            <label for="name">University Name <span style="color:#ff0000">*</span></label>
                            <input id="name" name="name" type="text" class="form-control"
                                placeholder="University Name">
                            <span class="name_validation error-validation" style="color: red;"></span>
                        </div>
                    </div>
                    {{-- <div class="col-sm-4">
                        <div class="mb-3">
                            <label for="stream">Stream <span style="color:#ff0000">*</span></label>
                            <input id="stream" name="stream" type="text" class="form-control"
                                placeholder="Enter stream">
                            <span class="stream_validation error-validation" style="color: red;"></span>
                        </div>
                    </div> --}}

                    <div class="col-sm-4">
                        <div class="mb-3">
                            <label class="form-label">Country Name</label>
                            <select class="form-control select2" name="country_id" id="country_id">
                                @foreach ($countries as $country)
                                    <option value="{{ $country->id }}">{{ $country->country_name }}</option>
                                @endforeach
                            </select>
                            <span class="country_validation error-validation" style="color: red;"></span>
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
                    <div class="col-sm-4">
                        <div class="flex-grow-1 align-self-center">
                            <div class="mb-3">
                                <label for="formFile" class="form-label">Add Brochure</label>
                                <div style="display: flex;gap:5px;">
                                    <input class="form-control" type="file" id="brochure" name="brochure"
                                        accept=".pdf">
                                    <a href="#" class="viewPdf d-none" target="_blank"><span class="btn btn-primary">view</i></span></a>
                                </div>

                            </div>
                            <span class="brochure_validation error-validation" style="color: red;"></span>
                        </div>
                    </div>

                  

                    <div class="col-sm-4">
                        <div class="mb-3">
                            <label for="website">Affiliation</label>
                            <select name="affiliation_id" id="affiliation_id"
                                class="form-control select2 affiliation_id">
                                <option selected disabled value="">Choose Affiliation</option>
                                @if ($affiliations)
                                    @foreach ($affiliations as $affiliation)
                                        <option value="{{ $affiliation->id }}">{{ $affiliation->name }}</option>
                                    @endforeach
                                @endif

                            </select>
                            <span class="error-validation" style="color: red;"></span>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="mb-3">
                            <label for="facility">Facility</label>
                            <select class="select2 form-control facility" multiple="multiple" id="facility"
                                name="facility[]" data-placeholder="Select facility"
                                aria-placeholder="Select facility">
                                @foreach ($facility as $key => $value)
                                    <option value="{{ $value->id }}">{{ $value->title }}</option>
                                @endforeach
                            </select>
                            <span class="facility_validation error-validation" style="color:red;"></span>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="mb-3">
                            <label for="populer">Is Populer</label>
                            <br>
                            <input type="checkbox" id="populer" class="populer" data-toggle="switchbutton"
                                data-onlabel="Yes" data-offlabel="No">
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

                    {{-- <div class="col-md-6">
                        <label for="Choose Images">aaaaaChoose Multiple Images<span style="color:#ff0000">*</span></label><br>
                        <small class="text-red">Size Recommended: 800 x 530 px <br> Maximum File Size Limit is 2MB</small>
                        <div class="form-group mb-1" id="showimage">
                            <div class="file-upload">
                                <div class="file-upload-content" style="display: block;">
                                    <div class="img-thumbs img-thumbs-hidden" id="img-preview">
                                        <div class="row gallery" style="margin-top: 20px;">
                                            <span id="selected-images"></span>
                                        </div>
                                    </div>
                                    <div class="image-upload-wrap" style="display: none;">
                                        <input type="file" class="file-upload-input-test blog_multiple_image image_size  image-file" multiple id="upload-img" name="blog_multiple_image[]">
                                        <span class="blog_multiple_image-validation error-validation" style="color: red;"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="editImage">

                        </div>
                        <button class="file-upload-btn file-upload-main-btn" style="background: #343a40;" type="button" onclick="$('.file-upload-input-test').trigger( 'click' )">Select Image</button>
                    </div> --}}

                    {{-- <div class="col-sm-12"> --}}
                    {{-- <div class="mb-3">
                            <label for="description">Facility</label>
                            <div> --}}
                    <!-- <table class="table table-borderless" id="facilitySection">
                                    <tbody id="facilityBody">
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-start">
                                                    <input type="hidden" id="facility_id" name="facility[0][id]">

                                                    <div class="flex-grow-1 align-self-center">
                                                        <label for="formFile" class="form-label">Facility
                                                            Icon</label>
                                                        <input class="form-control test" type="file" name="facility[0][image]" id="uploadFile0">
                                                    </div>
                                                </div>



                                            </td>
                                            <td>
                                                <div class="d-flex align-items-start">

                                                    <div class="flex-shrink-0 me-3">
                                                        <img src="{{ asset('assets/images/flags/emty.png') }}" alt="" class="avatar-md rounded-circle img-thumbnail1 fecility_thumb">
                                                    </div>


                                                </div>
                                            </td>
                                            <td>
                                                <label for="website">Facility</label>
                                                <input id="facility" name="facility[0][facility]" type="text" class="form-control" placeholder="Enter facility">
                                            </td>
                                            <td>
                                                <div class="mb-3 mt-4">
                                                    <button type="button" class="btn btn-success waves-effect waves-light" onclick="addFacility()">Add</button>

                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table> -->
                    {{-- </div>
                        </div> --}}
                    {{-- </div> --}}
                </div>
                <div class="d-flex flex-wrap left_side gap-2">
                    <button type="submit" id="universitySubmitButton" onclick="addUniversity(event)"
                        class="btn btn-x btn-primary waves-effect waves-light">Add
                    </button>
                    <button type="button" onclick="addUniversityForm(3)"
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
