<div class="row">
    <div class="col-lg-3">
        <div class="card mini-stats-wid" style="background-color: rgb(192 10 116);">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium" style="color: white !important">Total Sales</p>
                        <h4 class="mb-0" style="color: white !important">{{ ($application_settings->Currency)->currency_symbol }} . {{ $totalSales }}</h4>
                    </div>

                    {{-- <div class="flex-shrink-0 align-self-center">
                        <div data-colors={{ $countryLine }} dir="ltr" id="eathereum_sparkline_charts"></div>
                    </div> --}}
                </div>
            </div>
            <div class="card-body border-top py-3">
                {{-- <p class="mb-0"> <span class="badge badge-soft-success me-1"><i class="bx bx-trending-up align-bottom me-1"></i> 18.89%</span> Increase
                    last month</p> --}}
            </div>
        </div>
    </div><!--end col-->
    <div class="col-lg-3">
        <div class="card mini-stats-wid" style="background-color: rgb(10 192 116);">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium" style="color: white !important">Total Sale Returns</p>
                        <h4 class="mb-0" style="color: white !important">{{ ($application_settings->Currency)->currency_symbol }} . {{ $totalSaleReturns }}</h4>
                    </div>

                    {{-- <div class="flex-shrink-0 align-self-center">
                        <div data-colors={{ $universityLine }} dir="ltr" id="unicharts"></div>
                    </div> --}}
                </div>
            </div>
            <div class="card-body border-top py-3">
                {{-- <p class="mb-0"> <span class="badge badge-soft-success me-1"><i class="bx bx-trending-up align-bottom me-1"></i> 24.07%</span> Increase
                    last month</p> --}}
            </div>
        </div>
    </div><!--end col-->
    <div class="col-lg-3">
        <div class="card mini-stats-wid"  style="background-color: rgb(192 116 10);">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium" style="color: white !important">Total Purchase</p>
                        <h4 class="mb-0" style="color: white !important">{{ ($application_settings->Currency)->currency_symbol }} .{{ $totalPurchases }}</h4>
                    </div>

                    {{-- <div class="flex-shrink-0 align-self-center">
                        <div data-colors={{ $courseLine }} dir="ltr" id="total_course_charts"></div>
                    </div> --}}
                </div>
            </div>
            <div class="card-body border-top py-3">
                {{-- <p class="mb-0"> <span class="badge badge-soft-success me-1"><i class="bx bx-trending-up align-bottom me-1"></i> 8.41%</span> Increase
                    last month</p> --}}
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="card mini-stats-wid" style="background-color: rgb(116 10 192);">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium" style="color: white !important">Total Purchase Return</p>
                        <h4 class="mb-0" style="color: white !important">{{ ($application_settings->Currency)->currency_symbol }} . {{ $totalPurchaseReturns }}</h4>
                    </div>

                    {{-- <div class="flex-shrink-0 align-self-center">
                        <div data-colors={{ $courseLine }} dir="ltr" id="total_course_charts"></div>
                    </div> --}}
                </div>
            </div>
            <div class="card-body border-top py-3">
                {{-- <p class="mb-0"> <span class="badge badge-soft-success me-1"><i class="bx bx-trending-up align-bottom me-1"></i> 8.41%</span> Increase
                    last month</p> --}}
            </div>
        </div>
    </div><!--end col-->
</div><!--end row-->