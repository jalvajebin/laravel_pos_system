@extends('admin.layout.app')
@section('title')
    {{ 'Refer & Earn Management | Flyoverind' }}
@endsection
@section('css')
    <style>

    </style>
@endsection

@section('content')
    <!-- Start Page-content -->
    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4>Referral Details</h4>

                        <div class="page-title-right">

                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item">
                                    <a href="{{ url('/dashboard') }}">Dashboard</a>
                                </li>

                                <li class="breadcrumb-item"><a href="{{ url('/refer-and-earn') }}">Refer & Earn</a></li>
                                <li class="breadcrumb-item active">Referral Details</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>


            <div class="row">
                <div class="col-xl-4">
                    {{-- <h4 class="refer-hd">Referred By</h4> --}}
                    <div class="card overflow-hidden refer-div" style="padding-bottom: 18px;">
                        <div class="bg-primary bg-soft">
                            <div class="row">
                                <div class="col-7">

                                </div>
                                <div class="col-5 align-self-end">
                                    <img src="{{ asset('assets/images/refer.svg') }}" alt=""
                                        class="img-fluid refer-img">
                                </div>
                            </div>
                        </div>

                        <div class="card-body pt-0">
                            <div class="row">
                                <div class="col-sm-4 prsnl-hd">
                                    <div class="avatar-md profile-user-wid mb-2">
                                        <img src="@if ($image) {{ $image }} @else {{ asset('images/flags/emty.png') }} @endif"
                                            alt="" class="img-thumbnail rounded-circle">
                                    </div>
                                    <h5 class="text-truncate">
                                        {{ $user->name ?? '' }}
                                    </h5>
                                    <p class="text-truncate">
                                        @if ($user->is_admin == 0)
                                            User
                                        @else
                                            Admin
                                        @endif
                                    </p>
                                </div>

                                <div class="col-sm-8 lap-referal">
                                    <div class="pt-4">

                                        <div class="row">
                                            <div class="col-12 d-flex justify-content-end">
                                                <div class="refer-pnt-div">
                                                    <div class="refer-points">
                                                        <h5>
                                                            <span class="earned">
                                                                @if ($user->wallet)
                                                                    {{ $user->wallet->points ?? '' }}
                                                                @endif
                                                            </span>
                                                            <a class="bx bx-edit-alt" href="#"
                                                                onclick="editWalletPoints()" data-bs-toggle="modal"></a>
                                                            <a class="bx bxs-plus-circle" href="#totalModal"
                                                                data-bs-toggle="modal"></a>
                                                        </h5>
                                                        <p>Wallet points</p>
                                                    </div>
                                                    <div class="refer-points">
                                                        <h5>
                                                            <span class="redeemed">

                                                                {{ $user->wallet->redeemed_points ?? '' }}

                                                            </span>
                                                            {{-- <a class="bx bx-edit-alt" href="#pointModal" data-bs-toggle="modal"></a> --}}
                                                        </h5>
                                                        <p>Redeemed points</p>
                                                    </div>
                                                </div>


                                            </div>

                                        </div>

                                    </div>
                                </div>
                                <div class="col-md-12 persnl-info-div">
                                    <h4 class="card-title">Personal Information</h4>

                                    <div class="table-responsive">
                                        <table class="table table-nowrap mb-0">
                                            <tbody>
                                                <tr>
                                                    <th scope="row">Full Name :</th>
                                                    <td>

                                                        {{ $user->name ?? '' }}

                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th scope="row">Mobile :</th>
                                                    <td>

                                                        {{ $user->phone ?? '' }}

                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th scope="row">E-mail :</th>
                                                    <td>

                                                        {{ $user->email ?? '' }}

                                                    </td>
                                                </tr>

                                                <tr>
                                                    <th scope="row">Date of Birth :</th>
                                                    <td>

                                                        {{ date('d-m-Y', strtotime($user->dob ?? '')) }}

                                                    </td>
                                                </tr>

                                                <tr>
                                                    <th scope="row">Country :</th>
                                                    <td>

                                                        {{ $user->country->country_name ?? '' }}

                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-md-12 persnl-info-div border-top pt-4">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4 class="card-title">Bank Details</h4>
                                        </div>
                                        @if (isset($user->getBankAccount))
                                            <div>
                                                @if ($user->getBankAccount->status == 1)
                                                    <button style="padding: 2px 14px;" class="btn btn-primary"
                                                        type="button"
                                                        onclick="verifyBank({{ $user->getBankAccount->id }},{{ $user->getBankAccount->status }},'verify')">Verify</button>
                                                @elseif($user->getBankAccount->status == 2 || $user->getBankAccount->status == 3)
                                                    <button style="padding: 2px 14px;" class="btn btn-primary"
                                                        type="button" disabled>Verified</button>
                                                    <button style="padding: 2px 14px;" class="btn btn-primary"
                                                        type="button" @if ($user->getBankAccount->status == 3) disabled @endif
                                                        onclick="verifyBank({{ $user->getBankAccount->id }},{{ $user->getBankAccount->status }},'edit')">Edit
                                                        Access</button>
                                                @endif
                                            </div>
                                        @endif
                                    </div>

                                    <div class="table-responsive">
                                        <table class="table table-nowrap mb-0">
                                            <tbody>
                                                <tr>
                                                    <th scope="row">Account Holder Name:</th>
                                                    <td>
                                                        @if ($user->getBankAccount)
                                                            {{ ucfirst($user->getBankAccount->name) }}
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th scope="row">Bank Name</th>
                                                    <td>
                                                        @if ($user->getBankAccount)
                                                            {{ $user->getBankAccount->bank_name ?? '' }}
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
                    {{-- <h4 class="refer-hd">Referred For</h4> --}}
                    <div class="card overflow-hidden refer-div-for">
                        <div class="card-header">

                        </div>
                        <div class="card-body mt-3 pt-0">
                            <div class="row">
                                <div class="col-md-12 persnl-info-div">
                                    <h4 class="card-title">Referrer's Details</h4>

                                    <div class="table-responsive">
                                        <table class="table table-nowrap mb-0" id="referres">
                                            <thead>
                                                <th>No</th>
                                                <th>Name</th>
                                                <th>Relationship</th>
                                                <th>Preferred Courses</th>
                                                <th>Mobile</th>
                                                <th>Email Address</th>
                                                {{-- <th>Status</th> --}}
                                            </thead>
                                            <tbody>
                                                @foreach ($refers as $key => $refer)
                                                    <tr>
                                                        <td>{{ $key + 1 }}</td>
                                                        <td>{{ $refer->name }} </td>
                                                        <td>{{ $refer->relationship }}</td>
                                                        <td>{{ $refer->preferred_course }}</td>
                                                        <td>{{ $refer->phone }}</td>
                                                        <td>{{ $refer->email }}</td>
                                                        {{-- <td>{{ $refer->status }}</td> --}}
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body mt-3 pt-0">
                            <div class="row" id="grid1">
                                <div class="col-md-12 persnl-info-div">
                                    <h4 class="card-title">Redeem Request</h4>
                                    <div class="table-responsive">
                                        <table class="table table-nowrap mb-0" id="redeemTable">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Text</th>
                                                    <th>Point</th>
                                                    <th>Created At</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>

                                        </table>
                                    </div>
                                    {{-- <div class="row pagination-div">
                                        <div class="col-12">
                                            <div class="costum-pagination">
                                                {{ $redeem_request->links() }}
                                            </div>
                                        </div>
                                    </div> --}}
                                </div>
                            </div>
                        </div>

                        @if ($logs->count() > 0)
                            <div class="card-body mt-3 pt-0">
                                <div class="row" id="grid1">
                                    <div class="col-md-12 persnl-info-div">
                                        <h4 class="card-title">Points History</h4>
                                        <div class="table-responsive">
                                            <table class="table table-nowrap mb-0" id="earnTable">
                                                <thead>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Transaction Type</th>
                                                        <th>Text</th>
                                                        <th>Point</th>
                                                        <th>Created At</th>
                                                        <th>Created By</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($logs as $key => $log)
                                                        <tr>
                                                            <td>{{ $key + 1 }}</td>
                                                            <td>{{ $log->transaction_type }}</td>
                                                            <td>{{ $log->text }}</td>
                                                            <td>{{ $log->point }}</td>
                                                            <td>{{ $log->updated_at }}</td>
                                                            <td>
                                                                @if ($log->getUpdateUser)
                                                                    {{ ucwords($log->getUpdateUser->name) }}
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>

                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>


            </div>


        </div>
    </div>
    <!-- End Page-content -->

    <div class="modal fade point-mdl" id="pointModal" tabindex="-1" aria-labelledby="pointModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-body px-4 py-4 text-center">
                    <button type="button" class="btn-close position-absolute end-0 top-0 m-3" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                    <div class="modal-head">
                        <h5>Refer & Earn</h5>
                    </div>
                    <form class="redeemSubmit" id="redeemSubmit">
                        @csrf
                        <input name="user_id" id="user_id" type="hidden" value="{{ $user->id }}">
                        <div class="mb-4 form-grp">
                            <label for="redeem_points">Redeemed points</label>
                            <input name="redeem_points" id="redeem_points" type="text" class="form-control"
                                placeholder="Redeemed points">
                            <span class="redeem_points-validation error-validation" style="color:red;"></span>
                        </div>

                        <div class="hstack gap-2 justify-content-center mb-0">
                            <button type="submit" class="btn btn-primary">Add Point</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade point-mdl" id="pointEditModal" tabindex="-1" aria-labelledby="toatalModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-body px-4 py-4 text-center">
                    <button type="button" class="btn-close position-absolute end-0 top-0 m-3" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                    <div class="modal-head">
                        <h5>Edit Wallet Points</h5>
                    </div>
                    <form id="walletEditForm">
                        @csrf
                        <input name="user_id" id="user_id" type="hidden" value="{{ $user->id }}">
                        <div class="mb-4 form-grp">
                            <label for="earn_points">Wallet Points</label>
                            <input name="wallet_point" id="wallet_point" type="text"
                                class="form-control wallet_point" value="" placeholder="Earned Points">
                            <span class="wallet_point_validation error-validation" style="color:red;"></span>
                        </div>

                        <div class="hstack gap-2 justify-content-center mb-0">
                            <button type="submit" class="btn btn-primary">Update Point</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade point-mdl" id="totalModal" tabindex="-1" aria-labelledby="toatalModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-body px-4 py-4 text-center">
                    <button type="button" class="btn-close position-absolute end-0 top-0 m-3" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                    <div class="modal-head">
                        <h5>Add Wallet Points</h5>
                    </div>
                    <form class="pointSubmit" id="pointSubmit">
                        @csrf
                        <input name="user_id" id="user_id" type="hidden" value="{{ $user->id }}">
                        <div class="mb-4 form-grp">
                            <label for="earn_points">Enter Points</label>
                            <input name="earn_points" id="earn_points" type="text" class="form-control"
                                placeholder="Enter Points">
                            <span class="earn_points-validation error-validation" style="color:red;"></span>
                        </div>

                        <div class="hstack gap-2 justify-content-center mb-0">
                            <button type="submit" class="btn btn-primary">Add Points</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="rightbar-overlay"></div>
@endsection


@section('js')
    <script>
        var spinner = $('#loader');
        $(document).ready(function() {
            dataTable2();

        });

        // $(document).on('click', '.page-link', function(e) {
        //     e.preventDefault();
        //     var url = $(this).attr('href');
        //     $('.costum-pagination .pagination .page-item.active').removeClass('active');
        //     $(this).parent('li').addClass('active');
        //     changePage(url);
        // });

        // function changePage(url) {
        //     $.ajax({
        //         url: url,
        //         success: function(data) {

        //             console.log(data);
        //             $('#grid1').html($(data).find('#grid1').html());
        //         }
        //     });
        // }


        function editWalletPoints() {
            $("#pointEditModal").modal('show');
            let wallet_point = $('.earned').text();
            let earn = wallet_point.trim()
            $(".wallet_point").val(earn);
        }
    </script>
    @include('admin.refer.js.datatable')
    @include('admin.refer.js.script')
@endsection
