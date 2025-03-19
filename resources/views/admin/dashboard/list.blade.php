<div class="row">
    <div class="col-lg-3">
        <div class="card mini-stats-wid"
            style="--bs-bg-opacity: 1; background-color: rgba(var(--bs-primary-rgb), var(--bs-bg-opacity)) !important;">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium">Total Country</p>
                        <h4 class="mb-0">{{ $countries ?? "" }}</h4>
                    </div>

                    <div class="flex-shrink-0 align-self-center">
                        {{-- <div data-colors={{ $countryLine }} dir="ltr" id="eathereum_sparkline_charts"></div> --}}
                        <i class="fas fa-flag text-success" style="font-size: 24px;"></i>

                    </div>
                </div>
            </div>
            <div class="card-body py-3">
                {{-- <p class="mb-0"> <span class="badge badge-soft-success me-1"><i class="bx bx-trending-up align-bottom me-1"></i> 18.89%</span> Increase
                    last month</p> --}}
            </div>
        </div>
    </div><!--end col-->
    <div class="col-lg-3">
        <div class="card mini-stats-wid" style="background: rgb(10 192 116);">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium">Total Sales</p>
                        <h4 class="mb-0">{{ $application_settings->Currency->currency_symbol ?? "" }} {{ $totalSales ?? "" }}</h4>
                    </div>

                    <div class="flex-shrink-0 align-self-center">
                        {{-- <div data-colors={{ $universityLine }} dir="ltr" id="unicharts"></div> --}}
                        <i class="fas fa-cart-plus" style="font-size: 24px; color:#007BFF;"></i>
                    </div>
                </div>
            </div>
            <div class="card-body py-3">
                {{-- <p class="mb-0"> <span class="badge badge-soft-success me-1"><i class="bx bx-trending-up align-bottom me-1"></i> 24.07%</span> Increase
                    last month</p> --}}
            </div>
        </div>
    </div><!--end col-->
    <div class="col-lg-3">
        <div class="card mini-stats-wid" style="background: rgb(0 153 251);">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium">Total Sales Returns</p>
                        <h4 class="mb-0">{{ $application_settings->Currency->currency_symbol ?? "" }} {{ $totalSalesReturn ?? "" }}</h4>
                    </div>
                    <div class="flex-shrink-0 align-self-center">
                        {{-- <div data-colors={{ $courseLine }} dir="ltr" id="total_course_charts"></div> --}}
                        <i class="fas fa-cart-arrow-down" style="font-size: 24px; color:#ff0000b5;"></i>

                    </div>
                </div>
            </div>
            <div class="card-body py-3">
                {{-- <p class="mb-0"> <span class="badge badge-soft-success me-1"><i class="bx bx-trending-up align-bottom me-1"></i> 8.41%</span> Increase
                    last month</p> --}}
            </div>
        </div>
    </div><!--end col-->

    <div class="col-lg-3">
        <div class="card mini-stats-wid" style="background: rgb(255 184 33);">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium">Total Purchase</p>
                        <h4 class="mb-0">{{ $application_settings->Currency->currency_symbol ?? "" }} {{ $totalPurchase ?? "" }}</h4>
                    </div>

                    {{-- <div data-colors={{ $serviceRequestLine }} dir="ltr" id="service_request_charts"></div> --}}
                    <div class="flex-shrink-0 align-self-center">
                        <div>
                            <i class="fas fa-credit-card text-primary" style="font-size: 24px;"></i>

                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body py-3">
                {{-- <p class="mb-0"> <span class="badge badge-soft-success me-1"><i class="bx bx-trending-up align-bottom me-1"></i> 8.41%</span> Increase
                    last month</p> --}}
            </div>
        </div>
    </div><!--end col-->

    <div class="col-lg-3">
        <div class="card mini-stats-wid" style="background: rgb(111 66 193);">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium">Total Purchase Returns</p>
                        <h4 class="mb-0">{{ $application_settings->Currency->currency_symbol ?? "" }} {{ $totalPurchaseReturn ?? "" }}</h4>
                    </div>

                    <div class="flex-shrink-0 align-self-center">
                        <div>
                            <i class="fas fa-undo-alt text-dark" style="font-size: 24px;"></i>

                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body py-3">
                {{-- <p class="mb-0"> <span class="badge badge-soft-success me-1"><i class="bx bx-trending-up align-bottom me-1"></i> 8.41%</span> Increase
                    last month</p> --}}
            </div>
        </div>
    </div><!--end col-->

    <div class="col-lg-3">
        <div class="card mini-stats-wid" style="background: rgb(232 62 140);">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium">Today Total Sales</p>
                        <h4 class="mb-0">{{ $application_settings->Currency->currency_symbol ?? "" }} {{ $todayTotalSale ?? "" }}</h4>
                    </div>

                    <div class="flex-shrink-0 align-self-center">
                        {{-- <div data-colors={{ $courseLine }} dir="ltr" id="total_course_charts"></div> --}}
                        <i class="fas fa-plus" style="font-size: 24px; color:#ff9900;"></i>

                    </div>
                </div>
            </div>
            <div class="card-body py-3">
                {{-- <p class="mb-0"> <span class="badge badge-soft-success me-1"><i class="bx bx-trending-up align-bottom me-1"></i> 8.41%</span> Increase
                    last month</p> --}}
            </div>
        </div>
    </div><!--end col-->
    <div class="col-lg-3">
        <div class="card mini-stats-wid" style="background: rgb(0 198 255);">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium">Today Total Paid Sales</p>
                        <h4 class="mb-0">{{ $application_settings->Currency->currency_symbol ?? "" }} {{ $todayTotalRecievedSale ?? "" }}</h4>
                    </div>

                    <div class="flex-shrink-0 align-self-center">
                        {{-- <div data-colors={{ $courseLine }} dir="ltr" id="total_course_charts"></div> --}}
                        <i class="fas fa-money-bill-wave" style="font-size: 24px; color:#00ff22;"></i>

                    </div>
                   
                    {{-- <div class="flex-shrink-0 align-self-center">
                        <div data-colors={{ $usersLine }} dir="ltr" id="users_charts">
                        </div>
                    </div> --}}
                </div>
            </div>
            <div class="card-body py-3">
                {{-- <p class="mb-0"> <span class="badge badge-soft-success me-1"><i class="bx bx-trending-up align-bottom me-1"></i> 8.41%</span> Increase
                    last month</p> --}}
            </div>
        </div>
    </div><!--end col-->
    <div class="col-lg-3">
        <div class="card mini-stats-wid" style="background: rgb(255 0 0);">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium">Today Total Purchase</p>
                        <h4 class="mb-0">{{ $application_settings->Currency->currency_symbol ?? "" }} {{ $todayTotalPurchase ?? "" }}</h4>
                    </div>
                    <div class="flex-shrink-0 align-self-center">
                        {{-- <div data-colors={{ $courseLine }} dir="ltr" id="total_course_charts"></div> --}}
                        <i class="fas fa-chart-bar" style="font-size: 24px; color:#4e484c;"></i>
                    </div>
                </div>
            </div>
            <div class="card-body py-3">
                {{-- <p class="mb-0"> <span class="badge badge-soft-danger me-1"><i class="bx bx-trending-down align-bottom me-1"></i> 20.63%</span>
                    Decrease last month</p> --}}
            </div>
        </div>
    </div><!--end col-->
</div><!--end row-->
