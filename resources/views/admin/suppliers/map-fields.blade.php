@extends('admin.layout.app')
@section('title')
    {{ 'Supplier Management ' }}
@endsection
@section('css')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .form-switch-md .form-check-input {
            width: 33px;
            height: 17px;
            left: -0.5rem;
            position: relative;
        }

        .costum-pagination .pagination {
            -webkit-box-pack: center !important;
            -ms-flex-pack: center !important;
            justify-content: center !important;
        }

        .costum-pagination .pagination .page-link {
            border-radius: 30px !important;
            margin: 0 3px !important;
            border: none;
            width: 32px;
            height: 32px;
            padding: 0;
            text-align: center;
            line-height: 32px;
        }
    </style>
@endsection
@section('content')
    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4>Supplier Management</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
                                <li class="breadcrumb-item active">Supplier Management</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>


            <div class="row">
 
            </div>

            <div class="tab-content text-muted" id="list">




                <div class="tab-pane active listClass" id="tbl1" role="tabpanel">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">

                                    <form id="formSubmit" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="filePath" value="{{ $filePath }}">
                                        <!-- Retain the file path -->

                                        <table id="Supplier" class="table table-bordered dt-responsive mb-3 nowrap w-100">
                                            <thead>
                                                <tr>
                                                    <!-- Display the Excel headers as the first row -->
                                                    @foreach ($headings as $header)
                                                        <th>{{ $header }}</th>
                                                    @endforeach
                                                </tr>
                                                <tr>
                                                    <!-- Create the select dropdowns under each Excel header for field mapping -->
                                                    @foreach ($headings as $header)
                                                        <th>
                                                            <select name="field_mapping[]" class="form-control">
                                                                <option value="">-- Select a Field --</option>
                                                                <option value="supplier_name">Supplier Name</option>
                                                                <option value="email">Email</option>
                                                                <option value="phone_number">Phone</option>
                                                                <option value="country">Country</option>
                                                                <option value="city">City</option>
                                                                <option value="address">Address</option>
                                                                 <!-- Add more options as needed -->
                                                            </select>
                                                        </th>
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <!-- Loop through each row of Excel data -->
                                                @foreach ($rows as $row)
                                                    <tr>
                                                        @foreach ($row as $cell)
                                                            <td>{{ $cell }}</td> <!-- Display each cell value -->
                                                        @endforeach
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                        <br>
                                        <button type="submit" class="btn btn-primary waves-effect waves-light"
                                            id="btn">Upload</button>
                                    </form>


                                </div>
                            </div>

                        </div>
                    </div>
                </div>


                <div class="tab-pane gridClass" id="grid1" role="tabpanel">
                    <div class="row g-3 cntry-list-div result">

                        {{-- @include('admin.country.country-result') --}}
                    </div>
                </div>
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
            $('#formSubmit').submit(function(e) {
                e.preventDefault();

                $("#loader").show();
                $('#formSubmit').data('content', 'suppliers/excel-import');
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
                        $("#formSubmit")[0].reset();
                        $("#loader").hide();
                        Swal.fire(
                            '',
                            'Successfully Uploaded',
                            'success'
                        );



                    },
                    error: function(data) {
                        $("#loader").hide();
                        console.log(data.responseJSON.errors);

                    }
                });
            });
        });
    </script>
@endsection
