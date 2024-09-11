@extends('admin.layout.app')
@section('title')
    Customer-details | Flyoverind
@endsection
@section('css')
    <style>

    </style>
@endsection
@section('content')
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Customer Profile</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Setting</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('customer.index') }}">App Customer</a></li>
                                <li class="breadcrumb-item active">Customer Profile</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->
            <div class="row">
                <div class="col-xl-12">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="card mini-stats-wid">
                                <div class="card-body">
                                    <div class="d-flex">
                                        <div class="flex-grow-1">
                                            <p class="text-muted fw-medium mb-2">Course Enquiry</p>
                                            <h4 class="mb-0">{{ $course_enquiry }}</h4>
                                        </div>

                                        <div class="flex-shrink-0 align-self-center">
                                            <div class="mini-stat-icon avatar-sm rounded-circle bg-primary">
                                                <span class="avatar-title">
                                                    <i class="bx bx-pen font-size-24"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card mini-stats-wid">
                                <div class="card-body">
                                    <div class="d-flex">
                                        <div class="flex-grow-1">
                                            <p class="text-muted fw-medium mb-2">University Enquiry</p>
                                            <h4 class="mb-0">{{ $university_enquiry }}</h4>
                                        </div>

                                        <div class="flex-shrink-0 align-self-center">
                                            <div class="avatar-sm mini-stat-icon rounded-circle bg-primary">
                                                <span class="avatar-title">
                                                    <i class="bx bx-building-house font-size-24"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card mini-stats-wid">
                                <div class="card-body">
                                    <div class="d-flex">
                                        <div class="flex-grow-1">
                                            <p class="text-muted fw-medium mb-2">Course Request</p>
                                            <h4 class="mb-0">{{ $course_request }}</h4>
                                        </div>

                                        <div class="flex-shrink-0 align-self-center">
                                            <div class="avatar-sm mini-stat-icon rounded-circle bg-primary">
                                                <span class="avatar-title">
                                                    <i class="bx bx-book font-size-24"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card mini-stats-wid">
                                <div class="card-body">
                                    <div class="d-flex">
                                        <div class="flex-grow-1">
                                            <p class="text-muted fw-medium mb-2">Service Request</p>
                                            <h4 class="mb-0">{{ $service_request }}</h4>
                                        </div>

                                        <div class="flex-shrink-0 align-self-center">
                                            <div class="avatar-sm mini-stat-icon rounded-circle bg-primary">
                                                <span class="avatar-title">
                                                    <i class="bx bx-happy font-size-24"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="col-xl-4">
                    <div class="card overflow-hidden app-custm">
                        <div class="bg-primary bg-soft">
                            <div class="row">
                                <div class="col-7">


                                </div>
                                <div class="col-5 align-self-end">
                                    <img src="{{ asset('assets/images/profile-img.png') }}" alt=""
                                        class="img-fluid">
                                </div>
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <div class="row">
                                <div class="col-sm-4 prsnl-hd">
                                    <div class="avatar-md profile-user-wid mb-4">
                                        <img src="{{ $user->image }}" alt="" class="img-thumbnail rounded-circle">
                                    </div>
                                    <h5 class="font-size-15 text-truncate">{{ $user->name }}</h5>
                                </div>

                                <div class="col-sm-8">
                                    <div class="pt-4">
                                        <div class="row">
                                            <div class="col-6">
                                                <h5 class="font-size-15">{{ $user->wallet->total_referrals ?? 0 }}</h5>
                                                <p class="text-muted mb-0">Total Referrals</p>
                                            </div>
                                            <div class="col-6">
                                                <h5 class="font-size-15">{{ $user->wallet->points ?? 0 }}</h5>
                                                <p class="text-muted mb-0">Points</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12 persnl-info-div">
                                    <h4 class="card-title mt-3">Personal Information</h4>

                                    <div class="table-responsive">
                                        <table class="table table-nowrap mb-0">
                                            <tbody>
                                                <tr>
                                                    <th scope="row">Full Name :</th>
                                                    <td>{{ $user->name }} </td>
                                                </tr>
                                                <tr>
                                                    <th scope="row">Mobile :</th>
                                                    <td>{{ $user->phone }}</td>
                                                </tr>
                                                <tr>
                                                    <th scope="row">E-mail :</th>
                                                    <td>{{ $user->email }}</td>
                                                </tr>
                                                <tr>
                                                    <th scope="row">Country :</th>
                                                    <td>
                                                        @if ($user->country)
                                                            {{ $user->country->country_name ?? '' }}
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th scope="row">State :</th>
                                                    <td>{{ $user->state_id ?? '' }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-md-12 persnl-info-div border-top pt-4">
                                    <h4 class="card-title">Bank Details</h4>

                                    <div class="table-responsive">
                                        <table class="table table-nowrap mb-0">
                                            <tbody>
                                                <tr>
                                                    <th scope="row">Bank Name :</th>
                                                    <td>
                                                        @if ($user->getBankAccount)
                                                            {{ $user->getBankAccount->name }}
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th scope="row">IFSC :</th>
                                                    <td>
                                                        @if ($user->getBankAccount)
                                                            {{ $user->getBankAccount->ifsc_code }}
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th scope="row">Account No :</th>
                                                    <td>
                                                        @if ($user->getBankAccount)
                                                            {{ $user->getBankAccount->account_number }}
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th scope="row">Branch Name :</th>
                                                    <td>
                                                        @if ($user->getBankAccount)
                                                            {{ $user->getBankAccount->branch_name }}
                                                        @endif
                                                    </td>
                                                </tr>


                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-8">

                    <div class="card my-crs-tbl">
                        <div class="card-body">
                            <h4 class="card-title mb-3">My Courses</h4>
                            <div class="table-responsive">
                                <table class="table table-nowrap table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Course</th>
                                            <th scope="col">Start Date</th>
                                            <th scope="col">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $i = 0;
                                        @endphp
                                        @foreach ($course_applications as $application)
                                            <tr>
                                                <td scope="row">{{ $i + 1 }}</td>
                                                <td>{{ $application->course->name ?? '' }}</td>
                                                <td>{{ \Carbon\Carbon::parse($application->created_at)->format('d M Y') }}
                                                </td>
                                                @if ((int) $application->status == 1)
                                                    <td> <span class="badge rounded-1 badge-soft-success">Application
                                                            Processed</span></td>
                                                @elseif((int) $application->status == 2)
                                                    <td> <span class="badge rounded-1 badge-soft-info"> Offer Letter
                                                            Initiated</span>
                                                    </td>
                                                @elseif((int) $application->status == 3)
                                                    <td><span class="badge rounded-1 badge-soft-warning"> Interview
                                                            Conducted</span></td>
                                                @elseif((int) $application->status == 4)
                                                    <td> <span class="badge rounded-1 badge-soft-danger"> University
                                                            Confirmation</span>
                                                    </td>
                                                @elseif((int) $application->status == 5)
                                                    <td> <span class="badge rounded-1 badge-soft-primary"> Visa
                                                            Processed</span></td>
                                                @else
                                                    <td> <span class="badge rounded-1 badge-soft-success"> Successful
                                                            Journey</span></td>
                                                @endif
                                            </tr>
                                            @php
                                                $i++;
                                            @endphp
                                        @endforeach

                                        @if ($course_applications->isEmpty())
                                            <tr>
                                                <td style="text-align: center" colspan="4">No data found!</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <!-- end row -->

        </div> <!-- container-fluid -->
    </div>
@endsection

@section('js')
@endsection
