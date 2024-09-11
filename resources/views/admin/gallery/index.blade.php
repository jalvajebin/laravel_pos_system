@extends('admin.layout.app')
@section('title')
    {{ 'University Management | Flyoverind' }}
@endsection
@section('css')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .image-btn {
            background: #368c93;
            color: #fff;
            border: 1px solid #fff;
            border-radius: 5px;
            width: 100%;
            height: 40px;
            font-size: 14px;
            font-weight: 600;
        }

        .form-switch-md .form-check-input {
            width: 26px;
            height: 13px;
            left: -0.5rem;
            position: relative;
        }
    </style>
@endsection
@section('content')

    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4>Gallery Management</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
                                <li class="breadcrumb-item active">Gallery Management</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>


            <div class="row">

                <div class="col-lg-12">
                    <div class="card top-hd-box-border">
                        <div class="card-body">
                            <div class="top-hd-box">
                                <h5 class="card-title">Gallery List</h5>
                                <div class="top-hd-box-right">
                                    {{-- <p class="text-muted mb-0">Showing <b>1</b> to <b>12</b> of <b>45</b> entries</p> --}}
                                    <div class="top-hd-btns">
                                        <div class="input-group" id="timepicker-input-group1">
                                            <input type="search" class="form-control search-value" id="searchInput"
                                                placeholder="Search for ...">

                                            <a href="#" class="search-gallery-result"> <span
                                                    class="input-group-text"><i class="mdi mdi-magnify"></i></span></a>
                                        </div>

                                        {{-- <div class="dropdown filter-dropdown">
                                <button class="btn btn-soft-primary" type="button" id="dropdownMenuButton13" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bx bx-filter-alt"></i>
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton13">
                                    <li><a class="dropdown-item" href="#">filter 1</a>
                                    </li>
                                    <li><a class="dropdown-item" href="#">filter 2</a>
                                    </li>
                                </ul>
                            </div> --}}
                                        @can('university-management-add')
                                            <a href="#" class="btn btn-primary add-cntry create-modal">Add New Gallery</a>
                                        @endcan
                                        {{-- <ul class="nav nav-tabs nav-tabs-custom nav-justified grid-tab" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link active" data-bs-toggle="tab" href="#tbl1"
                                                role="tab" aria-selected="true">
                                                <span class="bx bx-table"></span>
                                            </a>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link" data-bs-toggle="tab" href="#grid1" role="tab"
                                                aria-selected="false" tabindex="-1">
                                                <span class="bx bxs-grid-alt"></span>
                                            </a>
                                        </li>

                                    </ul> --}}
                                    </div>

                                </div>

                            </div>
                        </div>


                    </div>
                </div>

            </div>

            <div class="row result">

                @include('admin.gallery.gallery-result')

            </div>


        </div>
    </div>
    <div class="modal fade bs-example-modal-xl" id="GalleryModal" tabindex="-1" role="dialog"
        aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="myExtraLargeModalLabel">
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form class="formSubmit-gallery" data-content=" " id="formSubmit-gallery">
                    @csrf
                    <input type="hidden" class="gallery_id" name="gallery_id" id="gallery_id">
                    <div class="modal-body">
                        <table id="new-role" class="table table-bordered table-hover">
                            <tbody>

                                <tr>
                                    <td class="bg-clr" style="width: 25px;"> <label for="title">Choose University<span
                                                style="color:#ff0000">*</span></label></td>
                                    <td>
                                        <select name="university_id" id="university_id" class="form-select university_id">
                                            <option value=" ">Select University</option>
                                            @if ($universities)
                                                @foreach ($universities as $university)
                                                    <option value="{{ $university->id }}">{{ $university->name }} </option>
                                                @endforeach
                                            @endif

                                        </select>
                                        <span class="university_id-validation error-validation" style="color: red;"></span>
                                    </td>
                                </tr>

                                <tr>

                                    <td class="bg-clr" style="width: 25px;"> <label for="title">Image<span
                                                style="color:#ff0000">*</span></label></td>
                                    {{-- <td>
                                        <small class="text-red">Size Recommended: 416x335 px <br> Maximum File Size Limit is
                                            2MB</small>
                                        <div class="form-group mb-1">
                                            <div class="file-upload">

                                                <div class="file-upload-content" style="display: block;">
                                                    <img class="file-upload-image gallery_image1" src=""
                                                        alt="image" id="imageThumb"
                                                        style="width: -webkit-fill-available;height: 94px;width: 94px;object-fit: contain;">
                                                </div>


                                                <div class="image-upload-wrap" style="display: none;">
                                                    <input class="file-upload-input-customer gallery_image" type="file"
                                                        id="gallery_image2" name="gallery_image"
                                                        onchange="readURLdirector(this);" accept="image">

                                                </div>
                                                <span class="gallery_image-validation error-validation"
                                                    style="color: red;"></span>
                                            </div>
                                        </div>
                                        <button class="file-upload-btn" style=" background: #343a40;" type="button"
                                            onclick="$('.file-upload-input-customer').trigger( 'click' )">Select
                                            Image</button>


                                    </td> --}}
                                    <td>
                                        <small class="text-red">Size Recommended: 800 x 530 px <br> Maximum File Size Limit
                                            is 2MB</small>
                                        <div class="form-group mb-1">
                                            <div class="file-upload">
                                                <div class="file-upload-content" style="display: block;">
                                                    <div class="img-thumbs img-thumbs-hidden" id="img-preview">


                                                        <div class="row gallery" style="margin-top: 20px;">
                                                            <span id="selected-images"></span>
                                                        </div>
                                                    </div>
                                                    <div class="image-upload-wrap" style="display: none;">
                                                        <input type="file"
                                                            class="file-upload-input-test gallery_image image_size  image-file"
                                                            multiple id="upload-img" name="gallery_image[]"
                                                            onchange="readURLdirector(this);">

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <button class="file-upload-btn image-btn" type="button"
                                            onclick="$('.file-upload-input-test').trigger( 'click' )">Select
                                            Image</button><br>
                                        <span class="gallery_image-validation error-validation" style="color: red;"></span>
                                    </td>

                                </tr>


                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary waves-effect waves-light upload-image"
                            id="add_gallery_btn">Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script type="text/javascript">
        $(document).ready(function(e) {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var noImage = 'admin/images/no-image.png';
            $('.create-modal').on('click', function() {
                $('#GalleryModal').modal('show');
                $('.modal-title').text('Add New Image');
                $('#add_gallery_btn').text('Add New');
                $('#formSubmit-gallery').trigger("reset");
                $('.gallery_image1').attr('src', '');
                $('#formSubmit-gallery').data('content', 'gallery/gallery-create');
                $('.error-validation').html('');
                $('.gallery_image-validation').html('');
                $('.gallery_image1').attr('src', base_url + noImage);
                $('.pip').remove();
            })
            // $('#gallery_image2').change(function() {
            //     let reader = new FileReader();
            //     reader.onload = (e) => {

            //         $('.gallery_image1').attr('src', e.target.result);
            //     }
            //     reader.readAsDataURL(this.files[0]);
            // });


            $('#formSubmit-gallery').submit(function(e) {
                e.preventDefault();

                $("#loader").show();
                var dataContent = $(this).data('content');
                var formData = new FormData(this);
                var id = $(this).data('id');

                $('.error-validation').html('');

                $.ajax({
                    type: 'POST',
                    url: base_url + dataContent,
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,

                    success: function(data) {

                        galleryResult()
                        $("#formSubmit-gallery")[0].reset();
                        $('.gallery_image1').attr('src', '');
                        $("#GalleryModal").modal('hide');

                        $("#loader").hide();

                        console.log(data.message);
                        var message = data.message;

                        if (data.status == true)

                        {

                            Swal.fire(

                                '',

                                message,

                                'success'

                            );

                        } else if (data.status == false) {

                            Swal.fire(

                                '',

                                message,

                                'error'

                            );

                        }

                    },
                    error: function(data) {
                        $("#loader").hide();
                        console.log(data.responseJSON.errors);
                        var university_id = data.responseJSON.errors.university_id;
                        var gallery_image = data.responseJSON.errors.gallery_image;
                        $('.university_id-validation').html(university_id);
                        $('.gallery_image-validation').html(gallery_image);
                    }
                });
            });
        });
    </script>
    <script>
        var spinner = $('#loader');
        var searchValue = "";
        $(document).on('click', '.search-gallery-result', function(e) {
            e.preventDefault();
            spinner.show();
            searchValue = $('.search-value').val();
            galleryResult()
        });

        $(".search-value").on('keyup', function() {
            // spinner.show();
            searchValue = $('.search-value').val();
            galleryResult(searchValue)
        });

        function galleryResult() {
            $.ajax({

                type: 'get',
                url: base_url + 'gallery',
                data: {
                    searchValue
                },
                success: function(result) {
                    console.log(result);
                    spinner.hide();
                    if (result.count != 0) {
                        $('.result').html(result.html);
                    }else {
                        $('.result').html(`<div class="col-xl-12 col-lg-12 col-12">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <div class="text-center">
                                                            <img src="{{ asset('assets/images/Empty.jpg') }}"
                                                            alt="">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>`);
                    }

                },
                error: function() {
                    spinner.hide();

                }
            });
        }

        $(document).on('click', '.page-link', function(e) {
            e.preventDefault();
            spinner.show();
            var url = $(this).attr('href');
            $('.page-item.active').removeClass('active');
            $(this).parent('li').addClass('active');
            changePage(url);
        });

        function changePage(url) {
            $.ajax({
                url: url,
                data: {
                    searchValue
                },
                success: function(data) {
                    spinner.hide();
                    $('.result').html(data.html);

                }
            });
        }
    </script>
    <script>
        // delete employee ajax request
        $(document).on('click', '.deleteIcon', function(e) {
            var form = $(this).closest("form");
            var name = $(this).data("name");
            var id = $(this).data('id');
            e.preventDefault();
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
                    $.ajax({
                        type: "get",
                        url: base_url + 'gallery/image-delete/' + id,

                        data: {},
                        success: function(response) {
                            console.log(response);
                            galleryResult();
                            Swal.fire(
                                'Deleted!',
                                'Your file has been deleted.',
                                'success'
                            )


                        }
                    });
                }
            })
        });
        //end delete
    </script>

    <script>
        $(document).on('click', '.status', function() {
            // alert("hiiiii");
            var id = $(this).val();

            $.ajax({
                type: "post",
                data: {
                    id: id
                },
                url: base_url + "gallery/status-change",


                success: function(response) {

                    alertify.set('notifier', 'position', 'top-right');
                    alertify.success(response.status,1);

                },
                error: function() {
                    console.log('error');
                }
            })
        })
    </script>
    <!-- ............................Multiple image ........................................... -->
    <script>
        $(document).ready(function() {

            $(document).on('change', '.image-file', function(e) {
                   
                var file = e.target.files,
                    imagefiles = $(".image-file")[0].files;
                    if (imagefiles != null) {
                        $('.pip.col-sm-3.col-4.boxDiv').remove();
                    }
                var i = 0;
                $.each(imagefiles, function(index, value) {
                    var f = file[i];
                    var fileReader = new FileReader();
                    fileReader.onload = (function(e) {

                        $('<div class="pip col-sm-3 col-4 boxDiv" align="center" style="margin-bottom: 20px;">' +
                            '<img style="width: -webkit-fill-available;height: 94px;object-fit: contain;" src="' +
                            e.target
                            .result + '" class="prescriptions">' +
                            //   '<p style="word-break: break-all;">' + value.name + '</p>' +
                            '<p class="cross-image remove"  data-index="' + [index] +
                            '">Remove</p>' +
                            '<input type="hidden" name="gallery_image[]" value="' + e
                            .target.result + '">' +
                            '<input type="hidden" name="imageName[]" value="' + value
                            .name + '">' +
                            '</div>').insertAfter("#selected-images");

                        // $(".remove").click(function() {
                        //   $(this).parent(".pip").remove();
                        // });
                    });
                    fileReader.readAsDataURL(f);
                    i++;
                });
            });

        });

        $(document).on('click', '.remove', function() {
            $(this).parent(".pip").remove();
            // ...........................................
            var indexesToRemove = $(this).data('index');
            // console.log('index',indexesToRemove);
            var existingFiles = document.getElementById("upload-img").files;
            if (indexesToRemove != null) {
                var existingArrayList = Array.from(existingFiles);
                // console.log('existingArrayList', existingArrayList);
                var removedFilesList = existingArrayList.splice(indexesToRemove, 1);
                // console.log('removedFilesList', removedFilesList);
                // console.log('existingArrayList', existingArrayList);
                var input = document.getElementById("upload-img");
                var files = input.files;
                var updatedFileList = new DataTransfer();
                for (var ij = 0; ij < existingArrayList.length; ij++) {
                    // console.log('updatedFileList',updatedFileList.items);
                    updatedFileList.items.add(existingArrayList[ij]);
                }
                input.files = updatedFileList.files;
                input.dispatchEvent(new Event("change"));
                // console.log('newArray',input.files);
                // ...........................................
            }
        });
    </script>

    <!-- image should not be blank or not greater than 5 -->
    <script>
        $('document').ready(function(e) {
            $(document).on('click', '.upload-image', function(e) {
                // $('.upload-image').click(function(e) {
                var imageDiv = $(".boxDiv").length;
                // if (imageDiv == '') {
                //     alert('Please upload image'); // Check here image selected or not
                //     return false;
                // } else
                if (imageDiv > 4) {
                    alert(
                        'You can upload only 4 images'); //You can select only 5 images at a time to upload
                    return false;
                } else if (imageDiv != '' && imageDiv <
                    5) { // image should not be blank or not greater than 5
                    $("#upload_image").submit();
                }
            });
        });
    </script>
@endsection
