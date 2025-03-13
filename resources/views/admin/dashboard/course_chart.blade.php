<div class="row">
    <div class="col-lg-8 mb-3">
        <div class="card h-100 mb-0">
            <div class="card-body">
                <div class="d-sm-flex flex-wrap">
                    <h4 class="card-title mb-4">This Week Sales & Purchases</h4>
                    <div class="ms-auto">
                        <ul class="nav nav-pills">
                            <li class="nav-item">
                                <a class="nav-link chartWeek" href="javascript:void(0);" onclick="chartWeek()">Week</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link chartMonth" href="javascript:void(0);"
                                    onclick="chartMonth()">Month</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link chartYear" href="javascript:void(0);" onclick="chartYear()">Year</a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="" id="barChartSection">
                    <canvas id="barChart"></canvas>
                </div>

                <div class="d-none" id="barChartMthSection">
                    <canvas id="barChartMth">
                    </canvas>
                </div>

                <div class="d-none" id="barChartYearSection">
                    <canvas id="barChartYear"></canvas>
                </div>

                {{-- <div data-colors='["--bs-primary", "--bs-success", "--bs-warning", "--bs-info"]' dir="ltr"
                    id="chart"></div> --}}
            </div>
        </div>
    </div><!--end col-->
    <div class="col-xl-4 mb-3">
        <div class="card h-100 mb-0">
            <div class="card-body">
                <h4 class="card-title mb-4">Course Application Analytics</h4>

                <div class="pt-5">
                    <div id="donut-chart"
                        data-colors='["--bs-primary", "--bs-success", "--bs-danger","--bs-warning","--bs-secondary","--bs-info"]'
                        class="apex-charts">
                    </div>
                </div>

                <div class="text-center text-muted">
                    <div class="row">
                        <div class="col-4">
                            <div class="mt-4">
                                <p class="mb-2"><i class="mdi mdi-circle text-primary me-1"
                                        title="Application Processed"></i>Application Processed
                                </p>
                                <h5>{{ $course_application_data['application'] }}</h5>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="mt-4">
                                <p class="mb-2 "><i class="mdi mdi-circle text-success me-1"></i>Offer
                                    Letter Initiated
                                </p>
                                <h5>{{ $course_application_data['offer_letter'] }}</h5>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="mt-4">
                                <p class="mb-2 "><i class="mdi mdi-circle text-danger me-1"></i> Interview
                                    Conducted
                                </p>
                                <h5>{{ $course_application_data['interview'] }}</h5>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="mt-4">
                                <p class="mb-2 "><i class="mdi mdi-circle text-warning me-1"></i> University
                                    Confirmation
                                </p>
                                <h5>{{ $course_application_data['university'] }}</h5>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="mt-4">
                                <p class="mb-2 "><i class="mdi mdi-circle text-secondary me-1"></i> Visa
                                    Processed
                                </p>
                                <h5>{{ $course_application_data['visa'] }}</h5>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="mt-4">
                                <p class="mb-2 "><i class="mdi mdi-circle text-info me-1"></i> Successful
                                    Journey
                                </p>
                                <h5>{{ $course_application_data['successful'] }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div><!--end row-->
