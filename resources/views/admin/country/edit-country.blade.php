@extends('admin.layout.app')
@section('title')
{{ "Country Management | Flyoverind" }}
@endsection
@section('css')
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
</style>
@endsection
@section('content')
<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Edit Country Details</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{url('country')}}">Country Details</a>
                            </li>
                            <li class="breadcrumb-item active">Edit Country Details</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title">Basic Information</h4>

                        <form class="formSubmit" data-content="country/country-update/{{$country->id}}" id="formSubmit">
                            @csrf
                            <input type="hidden" class="country_id" name="country_id" id="country_id">
                            <div class="row">


                                <div class="col-sm-6">

                                    <div class="d-flex align-items-start">
                                        <div class="flex-shrink-0 me-3">
                                            <img src="@if ($country->FlagImages) {{ $country->FlagImages->getUrl() }} @elseif($country->image_url != null) {{ $country->image_url }} @else {{ asset('assets/images/flags/emty.png') }} @endif" alt="" class="avatar-md rounded-circle img-thumbnail image_class" id="imageThumb">
                                        </div>
                                        <div class="flex-grow-1 align-self-center">
                                            <div class="mb-3">
                                                <label for="formFile" class="form-label">Country
                                                    flag</label>
                                                <input class="form-control" type="file" id="formFile" name="image" class="image">
                                            </div>

                                        </div>

                                    </div>

                                    <div class="mb-3">
                                        <label for="productname">Country Name</label>
                                        <input id="productname" name="country_name" type="text" class="form-control country_name" placeholder="Country Name" value="{{$country->country_name}}">
                                        <span class="country_name-validation error-validation" style="color: red;"></span>

                                    </div>


                                    {{-- <div class="mb-3">
                                        <label for="visa_requirements_description">Visa Requirements Description</label>
                                        <textarea class="form-control visa_requirements_description" name="visa_requirements_description" id="visa_requirements_description" rows="5" placeholder="Visa Requirements Description">{{$country->visa_requirements_description}}</textarea>
                                        <span class="visa_requirements_description-validation error-validation" style="color: red;"></span>

                                    </div> --}}
                                    <div class="mb-3">
                                        <label for="country_description">Country Description</label>
                                        <textarea class="form-control country_description" name="country_description" id="country_description" rows="5" placeholder="Country  Description">{{$country->country_description}}</textarea>
                                        <span class="country_description-validation error-validation" style="color: red;"></span>

                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <label for="manufacturername">Country CODE</label>
                                        <input id="manufacturername" name="country_code" type="text" class="form-control country_code" placeholder="Country CODE" value="{{$country->country_code}}">
                                        <span class="country_code-validation error-validation" style="color: red;"></span>

                                    </div>
                                    <div class="mb-3">
                                        <label for="currency">Currency</label>
                                        <input id="currency" name="currency" type="text" class="form-control currency" placeholder="Country Currency" value="{{$country->currency}}">
                                        <span class="currency-validation error-validation" style="color: red;"></span>

                                    </div>
                                    <div class="mb-3">
                                        <label for="populer">Is Popular</label>
                                        <br>
                                        <input type="checkbox" @if($country->is_popular == 1) checked @endif id="populer" class="populer" data-toggle="switchbutton" data-onlabel="Yes" data-offlabel="No">
                                    </div>
                                   

                                </div>
                            </div>

                            <div class="d-flex flex-wrap left_side gap-2">
                                <button type="submit" class="btn btn-primary waves-effect waves-light btn-x">Save
                                    Changes</button>
                                    <a href="{{url('country')}}"><button type="button" class="btn btn-secondary waves-effect waves-light btn-x">Cancel</button></a>
                            </div>
                        </form>

                    </div>
                </div>





            </div>
        </div>


        <!-- end row -->
        <!-- <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body border-bottom">
                        <div class="d-flex align-items-center">
                            <h5 class="mb-0 card-title flex-grow-1">University Lists</h5>
                            <div class="flex-shrink-0">
                                <a href="add_university.html" class="btn btn-primary">Add New University</a>
                            </div>
                        </div>
                    </div>
                    <form class="needs-validation" novalidate="">

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">

                                    <div class="card-body">

                                        <div class="table-responsive">
                                            <table class="table table-bordered align-middle nowrap">
                                                <thead>
                                                    <tr>
                                                        <th scope="col">No</th>
                                                        <th scope="col">University Name</th>
                                                        <th scope="col">Location</th>
                                                        <th scope="col">Address</th>
                                                        <th scope="col">Stream</th>
                                                        <th scope="col">Type</th>
                                                        <th scope="col">Banner Image</th>

                                                        <th scope="col">Posted Date</th>
                                                        <th scope="col">Status</th>
                                                        <th scope="col">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <th scope="row">1</th>
                                                        <td>McGill University</td>
                                                        <td>California</td>
                                                        <td>2nd California 2581 </td>
                                                        <td>MBA</td>

                                                        <td><span class="badge badge-soft-success">Open</span>
                                                        </td>
                                                        <td><img src="assets/images/small/img-2.jpg" alt="" height="25" class="mb-3"></td>
                                                        <td>02 June 2021</td>

                                                        <td><span class="badge bg-success">Active</span>
                                                        </td>
                                                        <td>
                                                            <ul class="list-unstyled hstack gap-1 mb-0">
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="View">
                                                                    <a href="services_details.html" class="btn btn-sm btn-soft-primary"><i class="mdi mdi-eye-outline"></i></a>
                                                                </li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                                                                    <a href="#" class="btn btn-sm btn-soft-info"><i class="mdi mdi-pencil-outline"></i></a>
                                                                </li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Delete">
                                                                    <a href="#jobDelete" data-bs-toggle="modal" class="btn btn-sm btn-soft-danger"><i class="mdi mdi-delete-outline"></i></a>
                                                                </li>
                                                            </ul>
                                                        </td>
                                                    </tr>
                                                    


                                                    <tr>
                                                        <th scope="row">2</th>
                                                        <td>McGill University</td>
                                                        <td>California</td>
                                                        <td>2nd California 2581 </td>
                                                        <td>MBA</td>

                                                        <td><span class="badge badge-soft-success">Open</span>
                                                        </td>
                                                        <td><img src="assets/images/small/img-2.jpg" alt="" height="25" class="mb-3"></td>
                                                        <td>02 June 2021</td>

                                                        <td><span class="badge bg-success">Active</span>
                                                        </td>
                                                        <td>
                                                            <ul class="list-unstyled hstack gap-1 mb-0">
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="View">
                                                                    <a href="services_details.html" class="btn btn-sm btn-soft-primary"><i class="mdi mdi-eye-outline"></i></a>
                                                                </li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                                                                    <a href="#" class="btn btn-sm btn-soft-info"><i class="mdi mdi-pencil-outline"></i></a>
                                                                </li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Delete">
                                                                    <a href="#jobDelete" data-bs-toggle="modal" class="btn btn-sm btn-soft-danger"><i class="mdi mdi-delete-outline"></i></a>
                                                                </li>
                                                            </ul>
                                                        </td>
                                                    </tr>
                                                  


                                                    <tr>
                                                        <th scope="row">3</th>
                                                        <td>McGill University</td>
                                                        <td>California</td>
                                                        <td>2nd California 2581 </td>
                                                        <td>MBA</td>

                                                        <td><span class="badge badge-soft-success">Open</span>
                                                        </td>
                                                        <td><img src="assets/images/small/img-2.jpg" alt="" height="25" class="mb-3"></td>
                                                        <td>02 June 2021</td>

                                                        <td><span class="badge bg-success">Active</span>
                                                        </td>
                                                        <td>
                                                            <ul class="list-unstyled hstack gap-1 mb-0">
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="View">
                                                                    <a href="services_details.html" class="btn btn-sm btn-soft-primary"><i class="mdi mdi-eye-outline"></i></a>
                                                                </li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                                                                    <a href="#" class="btn btn-sm btn-soft-info"><i class="mdi mdi-pencil-outline"></i></a>
                                                                </li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Delete">
                                                                    <a href="#jobDelete" data-bs-toggle="modal" class="btn btn-sm btn-soft-danger"><i class="mdi mdi-delete-outline"></i></a>
                                                                </li>
                                                            </ul>
                                                        </td>
                                                    </tr>
                                                    


                                                    <tr>
                                                        <th scope="row">4</th>
                                                        <td>McGill University</td>
                                                        <td>California</td>
                                                        <td>2nd California 2581 </td>
                                                        <td>MBA</td>

                                                        <td><span class="badge badge-soft-success">Open</span>
                                                        </td>
                                                        <td><img src="assets/images/small/img-2.jpg" alt="" height="25" class="mb-3"></td>
                                                        <td>02 June 2021</td>

                                                        <td><span class="badge bg-success">Active</span>
                                                        </td>
                                                        <td>
                                                            <ul class="list-unstyled hstack gap-1 mb-0">
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="View">
                                                                    <a href="services_details.html" class="btn btn-sm btn-soft-primary"><i class="mdi mdi-eye-outline"></i></a>
                                                                </li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                                                                    <a href="#" class="btn btn-sm btn-soft-info"><i class="mdi mdi-pencil-outline"></i></a>
                                                                </li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Delete">
                                                                    <a href="#jobDelete" data-bs-toggle="modal" class="btn btn-sm btn-soft-danger"><i class="mdi mdi-delete-outline"></i></a>
                                                                </li>
                                                            </ul>
                                                        </td>
                                                    </tr>
                                                     







                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="row justify-content-between align-items-center">
                                            <div class="col-auto me-auto">
                                                <p class="text-muted mb-0">Showing <b>1</b> to <b>12</b>
                                                    of <b>45</b> entries</p>
                                            </div>
                                            <div class="col-auto">
                                                <div class="card d-inline-block ms-auto mb-0">
                                                    <div class="card-body p-2">
                                                        <nav aria-label="Page navigation example" class="mb-0">
                                                            <ul class="pagination mb-0">
                                                                <li class="page-item">
                                                                    <a class="page-link" href="javascript:void(0);" aria-label="Previous">
                                                                        <span aria-hidden="true">«</span>
                                                                    </a>
                                                                </li>
                                                                <li class="page-item"><a class="page-link" href="javascript:void(0);">1</a>
                                                                </li>
                                                                <li class="page-item active"><a class="page-link" href="javascript:void(0);">2</a>
                                                                </li>
                                                                <li class="page-item"><a class="page-link" href="javascript:void(0);">3</a>
                                                                </li>
                                                                <li class="page-item"><a class="page-link" href="javascript:void(0);">...</a>
                                                                </li>
                                                                <li class="page-item"><a class="page-link" href="javascript:void(0);">12</a>
                                                                </li>
                                                                <li class="page-item">
                                                                    <a class="page-link" href="javascript:void(0);" aria-label="Next">
                                                                        <span aria-hidden="true">»</span>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </nav>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                        </div>
                                      
                                    </div>
                                </div> 
                            </div>
                        </div>

                    </form>


                </div>
                
            </div>  



        </div> -->


        <!-- end row -->
        <!-- <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body border-bottom">
                        <div class="d-flex align-items-center">
                            <h5 class="mb-0 card-title flex-grow-1">Course Lists</h5>
                            <div class="flex-shrink-0">
                                <a href="#!" class="btn btn-primary">Add New Course</a>
                            </div>
                        </div>
                    </div>
                    <form class="needs-validation" novalidate="">

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">

                                    <div class="card-body">

                                        <div class="table-responsive">
                                            <table class="table table-bordered align-middle nowrap">
                                                <thead>
                                                    <tr>
                                                        <th scope="col">No</th>
                                                        <th scope="col">Course Name</th>
                                                        <th scope="col">University Name</th>
                                                        <th scope="col">Location</th>
                                                        <th scope="col">Stream</th>
                                                        <th scope="col">Eligibility Criteria</th>
                                                        <th scope="col">Fee and Funding</th>
                                                        <th scope="col">Type</th>
                                                        <th scope="col">Posted Date</th>
                                                        <th scope="col">Last Date</th>
                                                        <th scope="col">Status</th>
                                                        <th scope="col">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <th scope="row">1</th>
                                                        <td>Magento Developer</td>
                                                        <td>Themesbrand</td>
                                                        <td>California</td>
                                                        <td>0-2 Years</td>
                                                        <td>2</td>
                                                        <td>$369</td>
                                                        <td><span class="badge badge-soft-success">Full
                                                                Time</span></td>
                                                        <td>02 June 2021</td>
                                                        <td>25 June 2021</td>
                                                        <td><span class="badge bg-success">Active</span>
                                                        </td>
                                                        <td>
                                                            <ul class="list-unstyled hstack gap-1 mb-0">
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="View">
                                                                    <a href="services_details.html" class="btn btn-sm btn-soft-primary"><i class="mdi mdi-eye-outline"></i></a>
                                                                </li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                                                                    <a href="#" class="btn btn-sm btn-soft-info"><i class="mdi mdi-pencil-outline"></i></a>
                                                                </li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Delete">
                                                                    <a href="#jobDelete" data-bs-toggle="modal" class="btn btn-sm btn-soft-danger"><i class="mdi mdi-delete-outline"></i></a>
                                                                </li>
                                                            </ul>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">2</th>
                                                        <td>Product Designer</td>
                                                        <td>Web Technology pvt.ltd</td>
                                                        <td>California</td>
                                                        <td>1-2 Years</td>
                                                        <td>3</td>
                                                        <td>$369</td>

                                                        <td><span class="badge badge-soft-danger">Part
                                                                Time</span></td>
                                                        <td>15 June 2021</td>
                                                        <td>28 June 2021</td>
                                                        <td><span class="badge bg-info">New</span></td>
                                                        <td>
                                                            <ul class="list-unstyled hstack gap-1 mb-0">
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="View">
                                                                    <a href="services_details.html" class="btn btn-sm btn-soft-primary"><i class="mdi mdi-eye-outline"></i></a>
                                                                </li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                                                                    <a href="#" class="btn btn-sm btn-soft-info"><i class="mdi mdi-pencil-outline"></i></a>
                                                                </li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Delete">
                                                                    <a href="#jobDelete" data-bs-toggle="modal" class="btn btn-sm btn-soft-danger"><i class="mdi mdi-delete-outline"></i></a>
                                                                </li>
                                                            </ul>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">3</th>
                                                        <td>Marketing Director</td>
                                                        <td>Creative Agency</td>
                                                        <td>Phoenix</td>
                                                        <td>-</td>
                                                        <td>5</td>
                                                        <td>$369</td>

                                                        <td><span class="badge badge-soft-success">Full
                                                                Time</span></td>
                                                        <td>02 June 2021</td>
                                                        <td>25 June 2021</td>
                                                        <td><span class="badge bg-danger">Close</span>
                                                        </td>
                                                        <td>
                                                            <ul class="list-unstyled hstack gap-1 mb-0">
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="View">
                                                                    <a href="services_details.html" class="btn btn-sm btn-soft-primary"><i class="mdi mdi-eye-outline"></i></a>
                                                                </li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                                                                    <a href="#" class="btn btn-sm btn-soft-info"><i class="mdi mdi-pencil-outline"></i></a>
                                                                </li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Delete">
                                                                    <a href="#jobDelete" data-bs-toggle="modal" class="btn btn-sm btn-soft-danger"><i class="mdi mdi-delete-outline"></i></a>
                                                                </li>
                                                            </ul>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">4</th>
                                                        <td>HTML Developer</td>
                                                        <td>Web Technology pvt.ltd</td>
                                                        <td>California</td>
                                                        <td>0-4 Years</td>
                                                        <td>8</td>
                                                        <td>$369</td>

                                                        <td><span class="badge badge-soft-success">Full
                                                                Time</span></td>
                                                        <td>02 June 2021</td>
                                                        <td>25 June 2021</td>
                                                        <td><span class="badge bg-success">Active</span>
                                                        </td>
                                                        <td>
                                                            <ul class="list-unstyled hstack gap-1 mb-0">
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="View">
                                                                    <a href="services_details.html" class="btn btn-sm btn-soft-primary"><i class="mdi mdi-eye-outline"></i></a>
                                                                </li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                                                                    <a href="#" class="btn btn-sm btn-soft-info"><i class="mdi mdi-pencil-outline"></i></a>
                                                                </li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Delete">
                                                                    <a href="#jobDelete" data-bs-toggle="modal" class="btn btn-sm btn-soft-danger"><i class="mdi mdi-delete-outline"></i></a>
                                                                </li>
                                                            </ul>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">5</th>
                                                        <td>Product Sales Specialist</td>
                                                        <td>Skote Technology pvt.Ltd</td>
                                                        <td>Louisiana</td>
                                                        <td>5+ Years</td>
                                                        <td>1</td>
                                                        <td>$369</td>

                                                        <td><span class="badge badge-soft-danger">Part
                                                                Time</span></td>
                                                        <td>02 June 2021</td>
                                                        <td>25 June 2021</td>
                                                        <td><span class="badge bg-info">New</span></td>
                                                        <td>
                                                            <ul class="list-unstyled hstack gap-1 mb-0">
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="View">
                                                                    <a href="services_details.html" class="btn btn-sm btn-soft-primary"><i class="mdi mdi-eye-outline"></i></a>
                                                                </li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                                                                    <a href="#" class="btn btn-sm btn-soft-info"><i class="mdi mdi-pencil-outline"></i></a>
                                                                </li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Delete">
                                                                    <a href="#jobDelete" data-bs-toggle="modal" class="btn btn-sm btn-soft-danger"><i class="mdi mdi-delete-outline"></i></a>
                                                                </li>
                                                            </ul>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">6</th>
                                                        <td>Magento Developer</td>
                                                        <td>New Technology pvt.ltd</td>
                                                        <td>Oakridge Lane Richardson</td>
                                                        <td>0-2 Years</td>
                                                        <td>2</td>
                                                        <td>$369</td>

                                                        <td><span class="badge badge-soft-info">Freelance</span>
                                                        </td>
                                                        <td>02 June 2021</td>
                                                        <td>25 June 2021</td>
                                                        <td><span class="badge text-bg-info">New</span>
                                                        </td>
                                                        <td>
                                                            <ul class="list-unstyled hstack gap-1 mb-0">
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="View">
                                                                    <a href="services_details.html" class="btn btn-sm btn-soft-primary"><i class="mdi mdi-eye-outline"></i></a>
                                                                </li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                                                                    <a href="#" class="btn btn-sm btn-soft-info"><i class="mdi mdi-pencil-outline"></i></a>
                                                                </li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Delete">
                                                                    <a href="#jobDelete" data-bs-toggle="modal" class="btn btn-sm btn-soft-danger"><i class="mdi mdi-delete-outline"></i></a>
                                                                </li>
                                                            </ul>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">7</th>
                                                        <td>Business Associate</td>
                                                        <td>Web Technology pvt.ltd</td>
                                                        <td>California</td>
                                                        <td>0-2 Years</td>
                                                        <td>2</td>
                                                        <td>$369</td>

                                                        <td><span class="badge badge-soft-success">Full
                                                                Time</span></td>
                                                        <td>02 June 2021</td>
                                                        <td>25 June 2021</td>
                                                        <td><span class="badge text-bg-success">Active</span>
                                                        </td>
                                                        <td>
                                                            <ul class="list-unstyled hstack gap-1 mb-0">
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="View">
                                                                    <a href="services_details.html" class="btn btn-sm btn-soft-primary"><i class="mdi mdi-eye-outline"></i></a>
                                                                </li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                                                                    <a href="#" class="btn btn-sm btn-soft-info"><i class="mdi mdi-pencil-outline"></i></a>
                                                                </li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Delete">
                                                                    <a href="#jobDelete" data-bs-toggle="modal" class="btn btn-sm btn-soft-danger"><i class="mdi mdi-delete-outline"></i></a>
                                                                </li>
                                                            </ul>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">8</th>
                                                        <td>Magento Developer</td>
                                                        <td>Adobe Agency</td>
                                                        <td>California</td>
                                                        <td>0-2 Years</td>
                                                        <td>2</td>
                                                        <td>$369</td>

                                                        <td><span class="badge badge-soft-success">Full
                                                                Time</span></td>
                                                        <td>02 June 2021</td>
                                                        <td>25 June 2021</td>
                                                        <td><span class="badge text-bg-danger">Close</span>
                                                        </td>
                                                        <td>
                                                            <ul class="list-unstyled hstack gap-1 mb-0">
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="View">
                                                                    <a href="services_details.html" class="btn btn-sm btn-soft-primary"><i class="mdi mdi-eye-outline"></i></a>
                                                                </li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                                                                    <a href="#" class="btn btn-sm btn-soft-info"><i class="mdi mdi-pencil-outline"></i></a>
                                                                </li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Delete">
                                                                    <a href="#jobDelete" data-bs-toggle="modal" class="btn btn-sm btn-soft-danger"><i class="mdi mdi-delete-outline"></i></a>
                                                                </li>
                                                            </ul>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">9</th>
                                                        <td>HTML Developer</td>
                                                        <td>Web Technology pvt.ltd</td>
                                                        <td>California</td>
                                                        <td>0-2 Years</td>
                                                        <td>2</td>
                                                        <td>$369</td>

                                                        <td><span class="badge badge-soft-danger">Part
                                                                Time</span></td>
                                                        <td>02 June 2021</td>
                                                        <td>25 June 2021</td>
                                                        <td><span class="badge text-bg-info">New</span>
                                                        </td>
                                                        <td>
                                                            <ul class="list-unstyled hstack gap-1 mb-0">
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="View">
                                                                    <a href="services_details.html" class="btn btn-sm btn-soft-primary"><i class="mdi mdi-eye-outline"></i></a>
                                                                </li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                                                                    <a href="#" class="btn btn-sm btn-soft-info"><i class="mdi mdi-pencil-outline"></i></a>
                                                                </li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Delete">
                                                                    <a href="#jobDelete" data-bs-toggle="modal" class="btn btn-sm btn-soft-danger"><i class="mdi mdi-delete-outline"></i></a>
                                                                </li>
                                                            </ul>
                                                        </td>
                                                    </tr>


                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="row justify-content-between align-items-center">
                                            <div class="col-auto me-auto">
                                                <p class="text-muted mb-0">Showing <b>1</b> to <b>12</b>
                                                    of <b>45</b> entries</p>
                                            </div>
                                            <div class="col-auto">
                                                <div class="card d-inline-block ms-auto mb-0">
                                                    <div class="card-body p-2">
                                                        <nav aria-label="Page navigation example" class="mb-0">
                                                            <ul class="pagination mb-0">
                                                                <li class="page-item">
                                                                    <a class="page-link" href="javascript:void(0);" aria-label="Previous">
                                                                        <span aria-hidden="true">«</span>
                                                                    </a>
                                                                </li>
                                                                <li class="page-item"><a class="page-link" href="javascript:void(0);">1</a>
                                                                </li>
                                                                <li class="page-item active"><a class="page-link" href="javascript:void(0);">2</a>
                                                                </li>
                                                                <li class="page-item"><a class="page-link" href="javascript:void(0);">3</a>
                                                                </li>
                                                                <li class="page-item"><a class="page-link" href="javascript:void(0);">...</a>
                                                                </li>
                                                                <li class="page-item"><a class="page-link" href="javascript:void(0);">12</a>
                                                                </li>
                                                                <li class="page-item">
                                                                    <a class="page-link" href="javascript:void(0);" aria-label="Next">
                                                                        <span aria-hidden="true">»</span>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </nav>
                                                    </div>
                                                </div>
                                            </div>
                                             
                                        </div>
                                         
                                    </div>
                                </div> 
                            </div>
                        </div>

                    </form>


                </div>
                
            </div> 



        </div> -->



        <!-- end row -->
        <!-- <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body border-bottom">
                        <div class="d-flex align-items-center">
                            <h5 class="mb-0 card-title flex-grow-1">Service Lists</h5>
                            <div class="flex-shrink-0">
                                <a href="#!" class="btn btn-primary">Add New Service</a>
                            </div>
                        </div>
                    </div>
                    <form class="needs-validation" novalidate="">

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">

                                    <div class="card-body">

                                        <div class="table-responsive">
                                            <table class="table table-bordered align-middle nowrap">
                                                <thead>
                                                    <tr>
                                                        <th scope="col">No</th>
                                                        <th scope="col">Service Name</th>
                                                        <th scope="col">Service Description</th>
                                                        <th scope="col">Address</th>
                                                        <th scope="col">Phone</th>
                                                        <th scope="col">Email</th>
                                                        <th scope="col">Gender Preference</th>
                                                        <th scope="col">Type</th>
                                                        <th scope="col">Service Policy</th>
                                                        <th scope="col">Banner</th>

                                                        <th scope="col">Posted Date</th>
                                                        <th scope="col">Status</th>
                                                        <th scope="col">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <th scope="row">1</th>
                                                        <td>Accommodation</td>
                                                        <td>Description...</td>
                                                        <td>California</td>
                                                        <td>+91 9876543210</td>
                                                        <td>demo@demo.com</td>
                                                        <td>Male</td>

                                                        <td><span class="badge badge-soft-success">Full
                                                                Time</span></td>
                                                        <td>Service Policy</td>
                                                        <td><img src="assets/images/small/img-2.jpg" alt="" height="25" class="mb-3"></td>
                                                        <td>02 June 2021</td>

                                                        <td><span class="badge bg-success">Active</span>
                                                        </td>
                                                        <td>
                                                            <ul class="list-unstyled hstack gap-1 mb-0">
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="View">
                                                                    <a href="services_details.html" class="btn btn-sm btn-soft-primary"><i class="mdi mdi-eye-outline"></i></a>
                                                                </li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                                                                    <a href="#" class="btn btn-sm btn-soft-info"><i class="mdi mdi-pencil-outline"></i></a>
                                                                </li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Delete">
                                                                    <a href="#jobDelete" data-bs-toggle="modal" class="btn btn-sm btn-soft-danger"><i class="mdi mdi-delete-outline"></i></a>
                                                                </li>
                                                            </ul>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <th scope="row">2</th>
                                                        <td>Accommodation</td>
                                                        <td>Description...</td>
                                                        <td>California</td>
                                                        <td>+91 9876543210</td>
                                                        <td>demo@demo.com</td>
                                                        <td>Male</td>

                                                        <td><span class="badge badge-soft-success">Full
                                                                Time</span></td>
                                                        <td>Service Policy</td>
                                                        <td><img src="assets/images/small/img-2.jpg" alt="" height="25" class="mb-3"></td>
                                                        <td>02 June 2021</td>

                                                        <td><span class="badge bg-success">Active</span>
                                                        </td>
                                                        <td>
                                                            <ul class="list-unstyled hstack gap-1 mb-0">
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="View">
                                                                    <a href="services_details.html" class="btn btn-sm btn-soft-primary"><i class="mdi mdi-eye-outline"></i></a>
                                                                </li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                                                                    <a href="#" class="btn btn-sm btn-soft-info"><i class="mdi mdi-pencil-outline"></i></a>
                                                                </li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Delete">
                                                                    <a href="#jobDelete" data-bs-toggle="modal" class="btn btn-sm btn-soft-danger"><i class="mdi mdi-delete-outline"></i></a>
                                                                </li>
                                                            </ul>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <th scope="row">3</th>
                                                        <td>Accommodation</td>
                                                        <td>Description...</td>
                                                        <td>California</td>
                                                        <td>+91 9876543210</td>
                                                        <td>demo@demo.com</td>
                                                        <td>Male</td>

                                                        <td><span class="badge badge-soft-success">Full
                                                                Time</span></td>
                                                        <td>Service Policy</td>
                                                        <td><img src="assets/images/small/img-2.jpg" alt="" height="25" class="mb-3"></td>
                                                        <td>02 June 2021</td>

                                                        <td><span class="badge bg-success">Active</span>
                                                        </td>
                                                        <td>
                                                            <ul class="list-unstyled hstack gap-1 mb-0">
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="View">
                                                                    <a href="services_details.html" class="btn btn-sm btn-soft-primary"><i class="mdi mdi-eye-outline"></i></a>
                                                                </li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                                                                    <a href="#" class="btn btn-sm btn-soft-info"><i class="mdi mdi-pencil-outline"></i></a>
                                                                </li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Delete">
                                                                    <a href="#jobDelete" data-bs-toggle="modal" class="btn btn-sm btn-soft-danger"><i class="mdi mdi-delete-outline"></i></a>
                                                                </li>
                                                            </ul>
                                                        </td>
                                                    </tr>


                                                    <tr>
                                                        <th scope="row">4</th>
                                                        <td>Accommodation</td>
                                                        <td>Description...</td>
                                                        <td>California</td>
                                                        <td>+91 9876543210</td>
                                                        <td>demo@demo.com</td>
                                                        <td>Male</td>

                                                        <td><span class="badge badge-soft-success">Full
                                                                Time</span></td>
                                                        <td>Service Policy</td>
                                                        <td><img src="assets/images/small/img-2.jpg" alt="" height="25" class="mb-3"></td>
                                                        <td>02 June 2021</td>

                                                        <td><span class="badge bg-success">Active</span>
                                                        </td>
                                                        <td>
                                                            <ul class="list-unstyled hstack gap-1 mb-0">
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="View">
                                                                    <a href="services_details.html" class="btn btn-sm btn-soft-primary"><i class="mdi mdi-eye-outline"></i></a>
                                                                </li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                                                                    <a href="#" class="btn btn-sm btn-soft-info"><i class="mdi mdi-pencil-outline"></i></a>
                                                                </li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Delete">
                                                                    <a href="#jobDelete" data-bs-toggle="modal" class="btn btn-sm btn-soft-danger"><i class="mdi mdi-delete-outline"></i></a>
                                                                </li>
                                                            </ul>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <th scope="row">5</th>
                                                        <td>Accommodation</td>
                                                        <td>Description...</td>
                                                        <td>California</td>
                                                        <td>+91 9876543210</td>
                                                        <td>demo@demo.com</td>
                                                        <td>Male</td>

                                                        <td><span class="badge badge-soft-success">Full
                                                                Time</span></td>
                                                        <td>Service Policy</td>
                                                        <td><img src="assets/images/small/img-2.jpg" alt="" height="25" class="mb-3"></td>
                                                        <td>02 June 2021</td>

                                                        <td><span class="badge bg-success">Active</span>
                                                        </td>
                                                        <td>
                                                            <ul class="list-unstyled hstack gap-1 mb-0">
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="View">
                                                                    <a href="services_details.html" class="btn btn-sm btn-soft-primary"><i class="mdi mdi-eye-outline"></i></a>
                                                                </li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                                                                    <a href="#" class="btn btn-sm btn-soft-info"><i class="mdi mdi-pencil-outline"></i></a>
                                                                </li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Delete">
                                                                    <a href="#jobDelete" data-bs-toggle="modal" class="btn btn-sm btn-soft-danger"><i class="mdi mdi-delete-outline"></i></a>
                                                                </li>
                                                            </ul>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="row justify-content-between align-items-center">
                                            <div class="col-auto me-auto">
                                                <p class="text-muted mb-0">Showing <b>1</b> to <b>12</b>
                                                    of <b>45</b> entries</p>
                                            </div>
                                            <div class="col-auto">
                                                <div class="card d-inline-block ms-auto mb-0">
                                                    <div class="card-body p-2">
                                                        <nav aria-label="Page navigation example" class="mb-0">
                                                            <ul class="pagination mb-0">
                                                                <li class="page-item">
                                                                    <a class="page-link" href="javascript:void(0);" aria-label="Previous">
                                                                        <span aria-hidden="true">«</span>
                                                                    </a>
                                                                </li>
                                                                <li class="page-item"><a class="page-link" href="javascript:void(0);">1</a>
                                                                </li>
                                                                <li class="page-item active"><a class="page-link" href="javascript:void(0);">2</a>
                                                                </li>
                                                                <li class="page-item"><a class="page-link" href="javascript:void(0);">3</a>
                                                                </li>
                                                                <li class="page-item"><a class="page-link" href="javascript:void(0);">...</a>
                                                                </li>
                                                                <li class="page-item"><a class="page-link" href="javascript:void(0);">12</a>
                                                                </li>
                                                                <li class="page-item">
                                                                    <a class="page-link" href="javascript:void(0);" aria-label="Next">
                                                                        <span aria-hidden="true">»</span>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </nav>
                                                    </div>
                                                </div>
                                            </div>
                                             
                                        </div>
                                         
                                    </div>
                                </div> 
                            </div>
                        </div>

                    </form>


                </div>
                
            </div>  



        </div> -->





    </div> <!-- container-fluid -->
</div>
@endsection
@section('js')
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
        CKEDITOR.replace('country_description', {
            format_tags: 'p;h1;h2;h3;h4;h5;h6;pre'

        });
        // CKEDITOR.replace('visa_requirements_description', {
        //     format_tags: 'p;h1;h2;h3;h4;h5;h6;pre'

        // });
        // CKEDITOR.replace('description_one_en', {
        //   format_tags: 'p;h1;h2;h3;h4;h5;h6;pre'

        // });
        // CKEDITOR.replace('description_two_en', {
        //   format_tags: 'p;h1;h2;h3;h4;h5;h6;pre'

        // });


    });
</script>
<script type="text/javascript">
    $(document).ready(function(e) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var noImage = 'assets/images/flags/emty.png';
        $('#formSubmit').trigger("reset");
        // $('.image_class').attr('src', '');
        $('.error-validation').html('');
        // $('.image_class').attr('src', base_url + noImage);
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
            // $('#formSubmit').data('content', 'country/country-create');
            var dataContent = $(this).data('content');
            var country_description = CKEDITOR.instances['country_description'].getData();
            // var visa_requirements_description = CKEDITOR.instances['visa_requirements_description'].getData();
            var populer = $('.populer').is(":checked") ? '1' : '0';
            var formData = new FormData(this);
            formData.append('populer', populer);
            formData.append('country_description', country_description);
            // formData.append('visa_requirements_description', visa_requirements_description);

            var id = $(this).data('id');

            $('.error-validation').html('');
            // CKEDITOR.instances['country_description'].setData('');

            $.ajax({
                type: 'POST',
                url: base_url + dataContent,
                data: formData,
                cache: false,
                contentType: false,
                processData: false,

                success: function(data) {

                    // $("#formSubmit")[0].reset();
                    // $('.image_class').attr('src', base_url + noImage);
                    // CKEDITOR.instances['country_description'].setData('');
                    // CKEDITOR.instances['visa_requirements_description'].setData('');


                    $("#loader").hide();

                    // console.log(data.message);
                    Swal.fire(
                        'Updated!',
                        'Updated Successfully!',
                        'success'
                    );
                    $('.error-validation').html('');
                    var url = data.redirect_location;
                    console.log(url);

                    setTimeout(function() {
                        window.location.href = url;
                    }, 1900);

                },
                error: function(data) {
                    $("#loader").hide();
                    console.log(data.responseJSON.errors);
                    var image = data.responseJSON.errors.image;
                    var country_name = data.responseJSON.errors.country_name;
                    var visa_requirements_description = data.responseJSON.errors.visa_requirements_description;
                    var country_code = data.responseJSON.errors.country_code;
                    var country_description = data.responseJSON.errors.country_description;
                    var currency = data.responseJSON.errors.currency;
                    $('.image-validation').html(image);
                    $('.visa_requirements_description-validation').html(visa_requirements_description);
                    $('.country_name-validation').html(country_name);
                    $('.country_code-validation').html(country_code);
                    $('.country_description-validation').html(country_description);
                    $('.currency-validation').html(currency);



                }
            });
        });
    });
</script>
@endsection