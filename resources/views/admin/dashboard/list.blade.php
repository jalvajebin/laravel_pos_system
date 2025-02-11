<div class="row">
    <div class="col-lg-3">
        <div class="card mini-stats-wid">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium">Total Country</p>
                        <h4 class="mb-0">{{ $countries }}</h4>
                    </div>

                    <div class="flex-shrink-0 align-self-center">
                        <div data-colors={{ $countryLine }} dir="ltr" id="eathereum_sparkline_charts"></div>
                    </div>
                </div>
            </div>
            <div class="card-body border-top py-3">
                {{-- <p class="mb-0"> <span class="badge badge-soft-success me-1"><i class="bx bx-trending-up align-bottom me-1"></i> 18.89%</span> Increase
                    last month</p> --}}
            </div>
        </div>
    </div><!--end col-->
    <div class="col-lg-3">
        <div class="card mini-stats-wid">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium">Total University</p>
                        <h4 class="mb-0">{{ $university }}</h4>
                    </div>

                    <div class="flex-shrink-0 align-self-center">
                        <div data-colors={{ $universityLine }} dir="ltr" id="unicharts"></div>
                    </div>
                </div>
            </div>
            <div class="card-body border-top py-3">
                {{-- <p class="mb-0"> <span class="badge badge-soft-success me-1"><i class="bx bx-trending-up align-bottom me-1"></i> 24.07%</span> Increase
                    last month</p> --}}
            </div>
        </div>
    </div><!--end col-->
    <div class="col-lg-3">
        <div class="card mini-stats-wid">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium">Total Course</p>
                        <h4 class="mb-0">{{ $courses }}</h4>
                    </div>

                    <div class="flex-shrink-0 align-self-center">
                        <div data-colors={{ $courseLine }} dir="ltr" id="total_course_charts"></div>
                    </div>
                </div>
            </div>
            <div class="card-body border-top py-3">
                {{-- <p class="mb-0"> <span class="badge badge-soft-success me-1"><i class="bx bx-trending-up align-bottom me-1"></i> 8.41%</span> Increase
                    last month</p> --}}
            </div>
        </div>
    </div><!--end col-->



    <div class="col-lg-3">
        <div class="card mini-stats-wid">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium">Total Service Requests</p>
                        <h4 class="mb-0">{{ $serviceRequest }}</h4>
                    </div>

                    <div class="flex-shrink-0 align-self-center">
                        <div data-colors={{ $serviceRequestLine }} dir="ltr" id="service_request_charts"></div>
                    </div>
                </div>
            </div>
            <div class="card-body border-top py-3">
                {{-- <p class="mb-0"> <span class="badge badge-soft-success me-1"><i class="bx bx-trending-up align-bottom me-1"></i> 8.41%</span> Increase
                    last month</p> --}}
            </div>
        </div>
    </div><!--end col-->

    <div class="col-lg-3">
        <div class="card mini-stats-wid">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium">Total Course Applications</p>
                        <h4 class="mb-0">{{ $courseApplications }}</h4>
                    </div>

                    <div class="flex-shrink-0 align-self-center">
                        <div data-colors={{ $courseAppplicationLine }} dir="ltr" id="course_applications">
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body border-top py-3">
                {{-- <p class="mb-0"> <span class="badge badge-soft-success me-1"><i class="bx bx-trending-up align-bottom me-1"></i> 8.41%</span> Increase
                    last month</p> --}}
            </div>
        </div>
    </div><!--end col-->

    <div class="col-lg-3">
        <div class="card mini-stats-wid">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium">App User</p>
                        <h4 class="mb-0">{{ $appUser }}</h4>
                    </div>

                    <div class="flex-shrink-0 align-self-center">
                        <div data-colors={{ $appUserLine }} dir="ltr" id="app_user_charts">
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body border-top py-3">
                {{-- <p class="mb-0"> <span class="badge badge-soft-success me-1"><i class="bx bx-trending-up align-bottom me-1"></i> 8.41%</span> Increase
                    last month</p> --}}
            </div>
        </div>
    </div><!--end col-->
    <div class="col-lg-3">
        <div class="card mini-stats-wid">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium">Admin Users</p>
                        <h4 class="mb-0">{{ $users }}</h4>
                    </div>

                    <div class="flex-shrink-0 align-self-center">
                        <div data-colors={{ $usersLine }} dir="ltr" id="users_charts">
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body border-top py-3">
                {{-- <p class="mb-0"> <span class="badge badge-soft-success me-1"><i class="bx bx-trending-up align-bottom me-1"></i> 8.41%</span> Increase
                    last month</p> --}}
            </div>
        </div>
    </div><!--end col-->
    <div class="col-lg-3">
        <div class="card mini-stats-wid">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium">Referrel & Earn</p>
                        <h4 class="mb-0">{{ $refer }}</h4>
                    </div>

                    <div class="flex-shrink-0 align-self-center">
                        <div data-colors={{ $referLine }} dir="ltr"
                            id="refer_charts"></div>
                    </div>
                </div>
            </div>
            <div class="card-body border-top py-3">
                {{-- <p class="mb-0"> <span class="badge badge-soft-danger me-1"><i class="bx bx-trending-down align-bottom me-1"></i> 20.63%</span>
                    Decrease last month</p> --}}
            </div>
        </div>
    </div><!--end col-->
</div><!--end row-->