<script>
    var spinner = $('#loader');
    $(document).ready(function() {

        var tab = 1;

        dataTable();
        $(".select2").select2();
        var toolbar = [
            // [groupName, [list of button]]
            ['style', ['bold', 'italic', 'underline', 'clear']],
            ['font', []],
            // ['fontsize', ['fontsize']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['height', ['height']],
            ['view', ['fullscreen', 'codeview']],
        ]
        CKEDITOR.config.coreStyles_bold = {
            element: 'b',
            overrides: 'strong'
        };
        CKEDITOR.replace('description', {
            format_tags: 'p;h1;h2;h3;h4;h5;h6;pre'

        });
    });

    $(document).on('click', '.page-link', function(e) {
        e.preventDefault();
        spinner.show();
        var url = $(this).attr('href');
        changePage(url);
    });

    function changePage(url) {
        $.ajax({
            url: url,
            success: function(data) {
                spinner.hide();
                $('#grid1').html($(data).find('#grid1').html());
            }
        });
    }

    function tabl1() {
        tab = 1;
        $("#timepicker-input-group1").addClass("d-none");
    }

    function grid1() {
        tab = 2;
        $("#timepicker-input-group1").removeClass("d-none");
    }

    function myFunction() {
        $("#loader").show();
        var txt = $('#searchInput').val();
        searchValue(txt);
    }

    $("#searchInput").on('keyup', function() {
        var txt = $(this).val().toUpperCase();
        searchValue(txt);
    });

    function searchValue(txt) {
        $.ajax({
            url: "{{ route('university.index') }}",
            method: 'GET',
            data: {
                search: txt
            },
            success: function(data) {
                $("#loader").hide();
                $('#grid1').html($(data).find('#grid1').html());
            },
            error: function(xhr, status, error) {
                $("#loader").hide();
                console.error('Error:', error);
            }
        });
    }

    function addUniversityForm(value) {
        $("#loader").show();
        // 1 - add 2- edit 3-cancel
        $(".error-validation").html('');
        $(".add_breadcrumb").remove();
        if (value == 1) {
            $(".viewPdf").addClass('d-none');
            $(".breadcrumb").append(`<li class="breadcrumb-item active add_breadcrumb">Add University Details</li>`);
            $(".un_heading_tab").addClass('d-none');
            $(".un_heading").text("Add University Details")
            $("#facility").val('').trigger('change');
            $('.switch').removeClass('on').addClass('off');
            $('.switch-on').removeClass('active');
            $('#populer').prop('checked', false);
            $("#affiliation_id").val('').trigger('change');
            $("#country_id").prepend('<option value="" selected disabled>Choose Country</option>');
            $('#populer').prop('checked', false);
            $(".university_heading").text("Add University");
            $("#universitySubmitButton").text("Add University");
            $(".img-thumbnail").attr('src', "{{ asset('assets/images/flags/emty.png') }}");
            $(".img-thumbnail1").attr('src', "{{ asset('assets/images/flags/emty.png') }}");
            $("#img-preview").empty();
            $("#universityForm")[0].reset();
            $("#university_id").val("");
            $(".university_list").addClass('d-none');
            $(".university_form").removeClass('d-none');
            CKEDITOR.instances['description'].setData('');
            // $("#img-preview").append(`

            // <div class="row gallery" style="margin-top: 20px;">
            //                                 <span id="selected-images"></span>
            //                             </div>`);
        } else if (value == 2) {
            $(".breadcrumb").append(`<li class="breadcrumb-item active add_breadcrumb">Edit University Details</li>`);
            $(".un_heading_tab").addClass('d-none');
            $(".un_heading").text("Edit University Details")
            $(".university_heading").text("Update University");
            $("#universitySubmitButton").text("Update University");
            $(".university_list").addClass('d-none');
            $(".university_form").removeClass('d-none');
        } else {
            $(".un_heading_tab").removeClass('d-none');
            $("#universityForm")[0].reset();
            $(".university_form").addClass('d-none');
            $(".university_list").removeClass('d-none');
        }

        $("#loader").hide();
    }

    $("#uploadFile").on('change', function() {
        $(".banner_validation").html('');
        let reader = new FileReader();
        reader.onload = (e) => {

            $('.img-thumbnail').attr('src', e.target.result);
        }
        reader.readAsDataURL(this.files[0]);
    });

    $("#uploadFile1").on('change', function() {
        $(".banner_validation").html('');
        let reader = new FileReader();
        reader.onload = (e) => {

            $('.img-thumbnail1').attr('src', e.target.result);
        }
        reader.readAsDataURL(this.files[0]);
    });


    $("#uploadFile").on('change', function() {
        let reader = new FileReader();
        reader.onload = (e) => {

            $('.img-thumbnail0').attr('src', e.target.result);
        }
        reader.readAsDataURL(this.files[0]);
    });


    //add university
    function addUniversity(e) {
        $(".error-validation").html('');
        e.preventDefault();

        let description = CKEDITOR.instances['description'].getData();
        var formData = new FormData($("#universityForm")[0]);
        formData.append('description', description);
        let popular = $('.populer').is(":checked") ? '1' : '0';
        formData.append('popular', popular);
        $.ajax({
            type: 'POST',
            url: '{{ route('university.add') }}',
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            beforeSend: function() {
                $("#loader").show();
            },
            complete: function() {
                $("#loader").hide();
            },
            success: function(data) {
                $("#loader").hide();
                if (data.success == true) {
                    var message = data.message;
                    $('#universityTable').DataTable().ajax.reload();
                    $("#universityForm")[0].reset();
                    $("#loader").hide();
                    alertMessage(message, 'success');
                    addUniversityForm(3);
                    location.reload();
                } else {
                    alertMessage(message, 'warning');
                }
            },
            error: function(data) {
                $("#loader").hide();
                $(".name_validation").html(data.responseJSON.errors.name);
                $(".banner_validation").html(data.responseJSON.errors.image);
                $(".stream_validation").html(data.responseJSON.errors.stream);
                $(".country_validation").html(data.responseJSON.errors.country_id);
                $(".location_validation").html(data.responseJSON.errors.location);
                $(".estd_validation").html(data.responseJSON.errors.est_year);
                $(".email_validation").html(data.responseJSON.errors.email);
                $(".phone_validation").html(data.responseJSON.errors.phone);
                $(".logo_validation").html(data.responseJSON.errors.logo);
                $(".website_validation").html(data.responseJSON.errors.website);
                $(".description_validation").html(data.responseJSON.errors.description);
                $(".brochure_validation").html(data.responseJSON.errors.brochure);

            }
        });
    }

    //facilityvar i = 0;
    var i = 1;
    var rowCount = $('#facilitySection tr').length;
    var fileCount = 1;

    function addFacility() {
        let html = ` <tr>
                    <td>
                        <div class="d-flex align-items-start">
                            <div class="flex-grow-1 align-self-center">
                                <input class="form-control" type="file" name="facility[${i}][image]" id="uploadFile${i}">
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
                        <input type="hidden" id="facility_id" name="facility[${i}][id]">
                        <input id="facility" name="facility[${i}][facility]" type="text"
                            class="form-control" placeholder="Enter facility">
                    </td>
                    
                    <td>
                        <div class="mb-3">
                            <button type="button" class="btn btn-danger waves-effect waves-light"
                                onclick="removeFacility()">Remove</button>

                        </div>
                    </td>
                </tr>`;

        $("#facilitySection tbody").append(html);
        i++;
        fileCount++;
    }

    $(".test").on('change', function() {
        let reader = new FileReader();
        reader.onload = (e) => {
            var sel = $(this).children().children().find('.fecility_thumb')
            console.log(sel);
            sel.attr('src', e.target.result);
        }
        reader.readAsDataURL(this.files[0]);
    });

    function removeFacility() {
        if (rowCount >= 1) {
            $("#facilitySection tr:last").remove()
        }
    }

    function statusChange(id, status) {
        if (status == 1) {
            status = 0;
        } else {
            status = 1;
        }
        $.ajax({
            type: "post",
            data: {
                id: id,
                status: status,
                _token: "{{ csrf_token() }}"
            },
            url: "{{ route('university.status') }}",
            success: function(response) {
                $('#universityTable').DataTable().ajax.reload();
                alertify.set('notifier', 'position', 'top-right');
                alertify.success(response.message, 1);
            },
            error: function() {
                $('#universityTable').DataTable().ajax.reload();
                console.log('error');
            }
        })
    }

    $("#brochure").on('change', function() {
        myfile = $(this).val();
        var ext = myfile.split('.').pop();
        if (ext == "pdf") {} else {
            $(this).val('');
            alertMessage('Brochure only supports pdf', 'warning');
        }
    });

    function editUniverstity(id) {
        let route = "{{ route('university.get', ':id') }}";
        route = route.replace(':id', id);
        $.ajax({
            type: 'GET',
            url: route,
            success: function(data) {
                const facility = JSON.parse(data.facility);
                setTimeout(function() {
                    if (facility.length > 0) {
                        $('#facility').find('option:selected').removeAttr('selected');
                        facility.forEach((entry) => {
                            $('#facility option[value="' + entry + '"]').attr('selected',
                                'selected').trigger("change");
                        });
                    }
                }, 100);

                CKEDITOR.instances['description'].setData(data.description);
                if (data.is_popular == 1) {
                    $('#populer').prop('checked', true);
                } else {
                    $('#populer').prop('checked', false);
                }

                if (data.is_popular == 1) {
                    $('.switch').removeClass('off').addClass('on');
                    $('.switch-on').addClass('active');
                    $('#populer').prop('checked', true);
                } else {
                    $('.switch').removeClass('on').addClass('off');
                    $('.switch-on').removeClass('active');
                    $('#populer').prop('checked', false);
                }

                $("#university_id").val(data.id);
                // $("#affiliation_id").val(data.affiliation_id);
                if(data.image !=undefined)
               	{
                   $(".img-thumbnail").attr('src', data.image.url);
                }

               	if(data.logo !=undefined)
               	{
                    $(".img-thumbnail1").attr('src', data.logo.url);
               	}
                $("#country_id").val(data.country_id).trigger('change');
                $("#affiliation_id").val(data.affiliation_id).trigger('change');
                $("#stream").val(data.stream);
                $("#email").val(data.email);
                $("#website").val(data.website);
                $("#est_year").val(data.estd_year);
                $("#location").val(data.location);
                $("#name").val(data.name);
                $("#phone").val(data.phone);
                if (data.brochure != undefined) {
                    $(".viewPdf").removeClass('d-none');
                    $(".viewPdf").attr('href', data.brochure.url);
                } else {
                    $(".viewPdf").addClass('d-none');
                }
                addUniversityForm(2);

            },
            error: function(data) {}
        });
    }

    function deleteUniversity(id, element = null) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                let route = "{{ route('university.delete', ':id') }}?_token={{ csrf_token() }}"
                route = route.replace(':id', id);
                formData = new FormData();
                formData.append('_token', "{{ csrf_token() }}");
                formData.append('id', id);
                $.ajax({
                    type: 'DELETE',
                    url: route,
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $("#loader").show();
                    },
                    complete: function() {
                        $("#loader").hide();
                    },
                    success: function(data) {
                        $("#loader").hide();
                        Swal.fire(
                            'Deleted!',
                            'Your file has been deleted.',
                            'success'
                        )
                        $('#universityTable').DataTable().ajax.reload();

                        $(element).remove();
                        alertMessage(message, 'success');

                    },
                    error: function(data) {
                        $("#loader").hide();
                    }
                });
            }
        })
    }

    // $(document).ready(function() {

    //     $(document).on('change', '.image-file', function(e) {
    //         var file = e.target.files,
    //             imagefiles = $(".image-file")[0].files;
    //         var i = 0;
    //         $.each(imagefiles, function(index, value) {
    //             var f = file[i];
    //             var fileReader = new FileReader();
    //             fileReader.onload = (function(e) {
    //                 $('<div class="pip col-sm-3 col-4 boxDiv" align="center" style="margin-bottom: 20px;">' +
    //                     '<img style="width: 120px; height: 100px;" src="' + e.target
    //                     .result + '" class="prescriptions">' +
    //                     '<p style="word-break: break-all;">' + value.name + '</p>' +
    //                     '<p class="cross-image remove"  data-index="' + [index] +
    //                     '">Remove</p>' +
    //                     '<input type="hidden" name="blog_multiple_image[]" value="' +
    //                     e.target.result + '">' +
    //                     '<input type="hidden" name="image[]" value="' + value.name +
    //                     '">' +
    //                     '</div>').insertAfter("#selected-images");


    //             });
    //             fileReader.readAsDataURL(f);
    //             console.log(fileReader);
    //             i++;
    //         });
    //     });

    // });

    // $(document).on('click', '.remove', function() {
    //     $(this).parent(".pip").remove();
    //     // ...........................................
    //     var indexesToRemove = $(this).data('index');

    //     var existingFiles = document.getElementById("upload-img").files;
    //     if (indexesToRemove != null) {
    //         var existingArrayList = Array.from(existingFiles);

    //         var removedFilesList = existingArrayList.splice(indexesToRemove, 1);

    //         var input = document.getElementById("upload-img");
    //         var files = input.files;
    //         var updatedFileList = new DataTransfer();
    //         for (var ij = 0; ij < existingArrayList.length; ij++) {

    //             updatedFileList.items.add(existingArrayList[ij]);
    //         }
    //         input.files = updatedFileList.files;
    //         input.dispatchEvent(new Event("change"));

    //     }
    // });
</script>
