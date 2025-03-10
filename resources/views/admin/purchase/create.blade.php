@extends('admin.layout.app')
@section('title')
    Purchase | POS
@endsection
@section('css')
    <link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap-switch-button@1.1.0/css/bootstrap-switch-button.min.css"
        rel="stylesheet">
    <style>
        .switch.btn.btn-primary {
            width: 65.4688px !important;
        }

        .select2-container .select2-selection--single {
            height: 37px !important;
        }

        .select2-container .select2-selection--multiple {
            min-height: 37px !important;
        }

        .search-ul {
            display: grid;
            padding-left: 0px !important;
            background-color: white;
            box-shadow: 0px 0px 9px rgb(0 0 0 / 15%);
            max-width: 100%;
            min-width: 100%;
            max-height: 350px;
            position: relative;
            z-index: 10;
            overflow-y: scroll;
            list-style: none;
        }

        .search-ul a {
            padding: 10px;
            border-bottom: 1px solid #ebebeb;
        }

        .search-ul a:hover {
            color: #fff !important;
            background-color: #00acc2;
        }

        .search-ul a li {
            align-items: center;
            font-size: 15px;
            color: #333;
            gap: 10px;
        }

        .search-ul li .search-imgdiv img {
            width: 35px;
            height: 35px;
            object-fit: cover;
            border: 1px solid #ebebeb;
            float: left !important;
            margin-right: 10px;
        }

        .search-ul li span {
            color: #be955b !important;
        }

        .product {
            border-left: none !important;
        }

        .products.input-group-text {
            background-color: #fff !important;
        }

        .fa-search {
            font-size: 20px;
        }

        .counter-container {
            display: flex;
            align-items: center;
            border-radius: 8px;
            overflow: hidden;
            width: 120px;
        }

        .counter-container button {
            width: 40px;
            height: 40px;
            background-color: #5a67d8;
            /* Primary color */
            color: white;
            border: none;
            font-size: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border-radius: 0px;
        }

        .counter-container button:focus {
            outline: none;
        }

        .counter-container .qty-input {
            width: 40px;
            height: 40px;
            text-align: center;
            border: none;
            font-size: 15px;
            border: 1px solid #5a67d8;
        }

        .counter-container .qty-input:focus {
            border: none;
        }

        .btn-edit {
            color: #5a67d8;
        }
    </style>
@endsection
@section('content')
    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Create Purchase</h4>

                        <div class="page-title-right">
                            <a href="/purchase">
                                <button type="button" class="btn btn-danger waves-effect waves-light">Back</button>
                            </a>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">

                            <!-- <h4 class="card-title">Basic Information</h4> -->

                            <form class="formSubmit" data-content=" " id="formSubmit">
                                @csrf
                                <div class="row">
                                    <div class="col-sm-4">
                                        <div class="mb-4 p-2">
                                            <label for="date">Date<span style="color:#ff0000">*</span></label>
                                            <div class="input-group">
                                                <input id="date" name="date" autocomplete="off" type="text"
                                                    class="form-control date" placeholder="DD-MM-YYYY">
                                                <div class="input-group-append">
                                                    <span class="input-group-text" style="font-size: 20px;"><i
                                                            class='bx bxs-calendar'></i></span>
                                                </div>
                                            </div>
                                            <span class="date-validation error-validation" style="color:red;"></span>
                                        </div>
                                    </div>

                                    <div class="col-sm-4">
                                        <div class="mb-4 p-2">
                                            <label for="warehouse">Warehouse<span style="color:#ff0000">*</span></label>
                                            <select class="form-select select2 warehouse" name="warehouse" id="warehouse">
                                                <option value="" selected disabled>Select Warehouse</option>
                                                @if ($warehouses)
                                                    @foreach ($warehouses as $key => $warehouse)
                                                        <option value="{{ $warehouse->id }}">
                                                            {{ $warehouse->warehouse_name }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                            <span class="warehouse-validation error-validation" style="color:red;"></span>
                                        </div>
                                    </div>

                                    <div class="col-sm-4">
                                        <div class="mb-4 p-2">
                                            <label for="supplier">supplier<span style="color:#ff0000">*</span></label>
                                            <select class="form-select select2 supplier" name="supplier" id="supplier">
                                                <option value="" selected disabled>Select Supplier</option>
                                                @if ($suppliers)
                                                    @foreach ($suppliers as $key => $supplier)
                                                        <option value="{{ $supplier->id }}">{{ $supplier->supplier_name }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                            <span class="supplier-validation error-validation" style="color:red;"></span>
                                        </div>
                                    </div>

                                    <div class="col-sm-12">
                                        <div class="mb-4 p-2">
                                            <label for="product">Product:</label>
                                            <div class="input-group">
                                                <span class="products input-group-text">
                                                    <i class="fa fa-search"></i>
                                                </span>
                                                <input id="product" name="product" type="text"
                                                    class="form-control product" placeholder="Search Product by Code Name">
                                                <ul id="search_result" class="search-ul">
                                            </div>
                                            <span class="product_validation error-validation" style="color: red;"></span>
                                        </div>
                                    </div>

                                    <div class="row mb-4">
                                        <div class="col-md-12">
                                            <label for="orderItems" class="form-label">Order Items:<span
                                                    class="text-danger">*</span></label>
                                            <table class="table table">
                                                <thead>
                                                    <tr style="background-color: #f8f8fb;">
                                                        <th>PRODUCT</th>
                                                        <th>NET UNIT PRICE</th>
                                                        <th>STOCK</th>
                                                        <th>QTY</th>
                                                        <th>TAX</th>
                                                        <th>SUBTOTAL</th>
                                                        <th>ACTION</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="product_result" class="product_result">
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <div class="row mb-4">
                                        <div class="col-md-4">
                                        </div>
                                        <div class="col-md-4">
                                        </div>
                                        <div class="col-md-4">
                                            <table class="table table-bordered">
                                                <tbody>
                                                    <tr>
                                                        <th class="text-left p-3">Order Tax</th>
                                                        <td class="text-left p-3">$ 0.00 (0.00) %</td>
                                                    </tr>
                                                    <tr>
                                                        <th class="text-left p-3">Discount</th>
                                                        <td class="text-left p-3">$ 0.00</td>
                                                    </tr>
                                                    <tr>
                                                        <th class="text-left p-3">Shipping</th>
                                                        <td class="text-left p-3">$ 0.00</td>
                                                    </tr>
                                                    <tr>
                                                        <th class="text-left p-3">Grand Total</th>
                                                        <td class="text-left grand-total p-3">$ 0.00</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <div class="row mb-4">
                                        <div class="col-md-4">
                                            <label for="orderTax" class="form-label">Order Tax:</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" id="orderTax"
                                                    value="0.00">
                                                <div class="input-group-append">
                                                    <span class="input-group-text" style="font-size: 20px;"><i
                                                            class='fas fa-percent'></i></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="discount" class="form-label">Discount:</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" id="discount"
                                                    value="0.00">
                                                <div class="input-group-append">
                                                    <span class="input-group-text" style="font-size: 20px;"><i
                                                            class='fas fa-dollar-sign'></i></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="shipping" class="form-label">Shipping:</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" id="shipping"
                                                    value="0.00">
                                                <div class="input-group-append">
                                                    <span class="input-group-text" style="font-size: 20px;"><i
                                                            class='fas fa-dollar-sign'></i></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-4">
                                        <div class="col-md-6">
                                            <label for="paymentStatus" class="form-label">Payment Status:<span
                                                    class="text-danger">*</span></label>
                                            <select id="paymentStatus" name="paymentStatus" class="form-select">
                                                <option selected>Unpaid</option>
                                                <!-- Add more payment status options here -->
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="paymentStatus" class="form-label">Payment Status:<span
                                                    class="text-danger">*</span></label>
                                            <select id="paymentStatus" name="paymentStatus" class="form-select">
                                                <option selected>Unpaid</option>
                                                <!-- Add more payment status options here -->
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row mb-4">
                                        <div class="col-md-12">
                                            <label for="note" class="form-label">Note:</label>
                                            <textarea id="note" name="note" class="form-control" placeholder="Enter Note"></textarea>
                                        </div>
                                    </div>

                                    <div class="col-sm-12">
                                        <div class="mb-4 p-2">
                                            <button type="submit" class="btn btn-primary waves-effect waves-light">Save
                                            </button>
                                        </div>
                                    </div>

                                    <!-- <div class="d-flex flex-wrap left_side gap-2">
                                                                <button type="submit" class="btn btn-primary waves-effect waves-light">Save </button>
                                                            </div> -->
                            </form>

                        </div>
                    </div>

                </div>
            </div>
        </div> <!-- container-fluid -->
    </div>
@endsection

@section('js')
    <script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap-switch-button@1.1.0/dist/bootstrap-switch-button.min.js">
    </script>
    <script>
        $(function() {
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
            CKEDITOR.replace('visa_process', {
                format_tags: 'p;h1;h2;h3;h4;h5;h6;pre'

            });
            CKEDITOR.replace('eligibility', {
                format_tags: 'p;h1;h2;h3;h4;h5;h6;pre'

            });
            CKEDITOR.replace('application_process', {
                format_tags: 'p;h1;h2;h3;h4;h5;h6;pre'

            });
            CKEDITOR.replace('description', {
                format_tags: 'p;h1;h2;h3;h4;h5;h6;pre'

            });
            CKEDITOR.replace('requierd_docs', {
                format_tags: 'p;h1;h2;h3;h4;h5;h6;pre'

            });
            CKEDITOR.replace('services', {
                format_tags: 'p;h1;h2;h3;h4;h5;h6;pre'

            });
        });
    </script>
    <!--------------------------------------- Search Filter --------------------------------------->

    <script>
        $('#product').on('keyup', function() {
            $('.error-validation').html('');
            $warehouse = $('.warehouse').val();
            $value = $(this).val();
            if ($warehouse == null) {
                $('.warehouse-validation').html("Please select warehouse");
            } else {
                if ($value != "") {
                    $("#loader").show();
                    $.ajax({
                        type: 'get',
                        url: base_url + 'purchase/search',
                        data: {
                            'search': $value,
                            'warehouse': $warehouse,
                        },
                        success: function(data) {
                            $("#loader").hide();
                            $('#search_result').css('display', 'grid');
                            $('#search_result').html(data);
                        }
                    });
                } else {
                    $("#loader").hide();
                    $('#search_result').css('display', 'none');
                    $('#search_result').html('');
                }
            }
        });

        $(document).on('click', '#productList', function() {
            var id = $(this).data('id');
            if (id !== "") {
                $.ajax({
                    type: 'get',
                    url: base_url + 'purchase/product_fetch',
                    data: {
                        'id': id
                    },
                    success: function(data) {
                        console.log(data);
                        var product = data;
                        // Create the row structure
                        var row = `
                        <tr>
                            <td>
                                ${product.name} &nbsp;
                                <span class="btn-edit edit-row-icon" data-id="${product.id}">
                                    <i class="fas fa-edit"></i>
                                </span>
                            </td>
                            <td>$ ${product.price}</td>
                            <td><span class="badge bg-warning">${product.stock} PE</span></td>
                            <td class="counter-container">
                                <button type="button" class="btn btn-sm btn-primary decrement">-</button>
                                <input type="text" class="qty-input" value="1" readonly>
                                <button type="button" class="btn btn-sm btn-primary increment">+</button>
                            </td>
                            <td>0.00</td>
                            <td class="subtotal">$ ${(product.price * 1)}</td>
                            <td>
                                <button class="btn btn-sm btn-danger delete-row"><i class="fas fa-trash-alt"></i></button>
                            </td>
                        </tr>`;
                        $('.product_result').append(row);
                        $('#product').val('');
                        $('#search_result').hide();
                    },
                    error: function() {
                        $('.product_result').html('<li>Error occurred while fetching data.<li>');
                        $('#product').val('');
                        $('#search_result').hide();
                    }
                });
            } else {

            }
        });

        $(document).on('click', '#productList', function() {
            var id = $(this).data('id');
            alert(id);
        });

        $(document).on('click', '.increment', function() {
            var $row = $(this).closest('tr');
            var $input = $row.find('.qty-input');
            var quantity = parseInt($input.val());
            var newQuantity = quantity + 1;
            $input.val(newQuantity);
            updateSubtotal($row, newQuantity);
        });

        $(document).on('click', '.decrement', function() {
            var $row = $(this).closest('tr');
            var $input = $row.find('.qty-input');
            var quantity = parseInt($input.val());
            if (quantity > 1) {
                var newQuantity = quantity - 1;
                $input.val(newQuantity);
                updateSubtotal($row, newQuantity);
            }
        });

        function updateSubtotal($row, quantity) {
            var unitCost = parseFloat($row.find('td:eq(1)').text().replace('$', ''));
            var subtotal = (unitCost * quantity).toFixed(2);
            $row.find('.subtotal').text(`$ ${subtotal}`);
        }

        $(document).on('click', '.delete-row', function() {
            var $row = $(this).closest('tr');
            $row.remove();
            if ($('.product_result tr').length === 0) {
                $('.text-empty').css('display', 'block');
                $('.product_result').css('display', 'none');
            }
        });


        // $('#productList').on('click', function() {
        //     alert();
        //     var id = $(this).data('id');
        //     alert(id);
        //     // if ($id != "") {
        //     //     $("#loader").show();
        //     //     $.ajax({
        //     //         type: 'get',
        //     //         url: base_url + 'purchase/search',
        //     //         data: {
        //     //             'search': $value,
        //     //             'warehouse': $warehouse,
        //     //         },
        //     //         success: function(data) {
        //     //             $("#loader").hide();
        //     //             $('#search_result').css('display', 'grid');
        //     //             $('#search_result').html(data);
        //     //         }
        //     //     });
        //     // } else {
        //     //     $("#loader").hide();
        //     //     $('#search_result').css('display', 'none');
        //     //     $('#search_result').html('');
        //     // }
        // });
    </script>
    <script type="text/javascript">
        $(document).ready(function(e) {

            $('#date').datetimepicker({
                format: 'DD-MM-YYYY',
            });

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var noImage = 'assets/images/flags/emty.png';
            $('#formSubmit').trigger("reset");
            CKEDITOR.instances['eligibility'].setData('');
            CKEDITOR.instances['visa_process'].setData('');
            CKEDITOR.instances['application_process'].setData('');
            CKEDITOR.instances['description'].setData('');
            CKEDITOR.instances['requierd_docs'].setData('');
            CKEDITOR.instances['services'].setData('');
            $('.image_class').attr('src', '');
            $('.error-validation').html('');
            $('.image_class').attr('src', base_url + noImage);
            $('#formFile').change(function() {
                let reader = new FileReader();
                reader.onload = (e) => {
                    $('.image_class').attr('src', e.target.result);
                }
                reader.readAsDataURL(this.files[0]);
            });


            $('#formSubmit').submit(function(e) {
                e.preventDefault();
                $("#loader").show();
                $('#formSubmit').data('content', 'course/course-store');
                var dataContent = $(this).data('content');
                var eligibility = CKEDITOR.instances['eligibility'].getData();
                var visa_process = CKEDITOR.instances['visa_process'].getData();
                var application_process = CKEDITOR.instances['application_process'].getData();
                var description = CKEDITOR.instances['description'].getData();
                var requierd_docs = CKEDITOR.instances['requierd_docs'].getData();
                var services = CKEDITOR.instances['services'].getData();
                var populer = $('.populer').is(":checked") ? '1' : '0';
                var formData = new FormData(this);
                formData.append('populer', populer);
                formData.append('eligibility', eligibility);
                formData.append('visa_process', visa_process);
                formData.append('application_process', application_process);
                formData.append('description', description);
                formData.append('requierd_docs', requierd_docs);
                formData.append('services', services);

                $('.image-validation').html('');
                $('.course_name-validation').html('');
                $('.country-validation').html('');
                $('.stream-validation').html('');
                $('.duration-validation').html('');
                $('.start_date-validation').html('');
                $('.eligibility-validation').html('');
                $('.university-validation').html('');
                $('.type-validation').html('');
                $('.fees-validation').html('');
                $('.time-validation').html('');
                $('.intake-validation').html('');
                $('.visa_process-validation').html('');
                $('.application_process-validation').html('');
                $('.description-validation').html('');
                $('.requierd_docs-validation').html('');
                $('.services-validation').html('');

                $.ajax({
                    type: 'POST',
                    url: base_url + dataContent,
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,

                    success: function(data) {
                        console.log(data);
                        $("#formSubmit")[0].reset();
                        $('.image_class').attr('src', '');
                        $("#loader").hide();
                        Swal.fire({
                            title: data.title,
                            text: data.message,
                            icon: data.icon,
                            confirmButtonText: "OK"
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = '/course';
                            }
                        });
                    },
                    error: function(data) {
                        $("#loader").hide();
                        console.log(data.responseJSON.errors);
                        var image = data.responseJSON.errors.image;
                        var country = data.responseJSON.errors.country;
                        var course_name = data.responseJSON.errors.course_name;
                        var stream = data.responseJSON.errors.stream;
                        var duration = data.responseJSON.errors.duration;
                        var start_date = data.responseJSON.errors.start_date;
                        var eligibility = data.responseJSON.errors.eligibility;
                        var university = data.responseJSON.errors.university;
                        var type = data.responseJSON.errors.type;
                        var time = data.responseJSON.errors.time;
                        var intake = data.responseJSON.errors.intake;
                        var fees = data.responseJSON.errors.fees;
                        var visa_process = data.responseJSON.errors.visa_process;
                        var description = data.responseJSON.errors.description;
                        var requierd_docs = data.responseJSON.errors.requierd_docs;
                        var currency = data.responseJSON.errors.currency;

                        $('.image-validation').html(image);
                        $('.course_name-validation').html(course_name);
                        $('.country-validation').html(country);
                        $('.stream-validation').html(stream);
                        $('.duration-validation').html(duration);
                        $('.start_date-validation').html(start_date);
                        $('.eligibility-validation').html(eligibility);
                        $('.university-validation').html(university);
                        $('.type-validation').html(type);
                        $('.fees-validation').html(fees);
                        $('.time-validation').html(time);
                        $('.intake-validation').html(intake);
                        $('.visa_process-validation').html(visa_process);
                        $('.description-validation').html(description);
                        $('.requierd_docs-validation').html(requierd_docs);
                        $(".currency-validation").html(currency);
                    }
                });
            });
        });

        $('.country').change(function(e) {
            const coundry_id = $(this).val();
            e.preventDefault();
            $("#loader").show();
            $.ajax({
                type: 'GET',
                url: base_url + 'course/get-university',
                data: {
                    id: coundry_id
                },
                success: function(data) {
                    $("#loader").hide();
                    console.log(data);
                    var universityList = data.university;
                    if (universityList.length == 0) {
                        var sel = $('.university');
                        var selectOption = 'University Not Added Here';
                        sel.html('<option value="" selected disabled>' + selectOption + '</option>');
                    } else {
                        var sel = $('.university');
                        var selectOption = 'Select University';
                        sel.html('<option value="" selected disabled>' + selectOption + '</option>');
                        $.each(universityList, function(key, value) {
                            sel.append('<option value=' + value.id + '>' + value.name +
                                '</option>');
                        });
                    }
                },
                error: function(data) {
                    $("#loader").hide();
                }
            });
        });
    </script>
@endsection
