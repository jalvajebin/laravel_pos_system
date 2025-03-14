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
                <h4 class="card-title mb-4">Top Selling Products</h4>

                <div class="pt-5">
                    <div id="donut-chart"
                        data-colors='["--bs-primary", "--bs-success", "--bs-danger","--bs-warning","--bs-secondary","--bs-info"]'
                        class="apex-charts">
                    </div>
                </div>

                {{-- @php
                    $colorPalette = [
                        '--bs-primary',
                        '--bs-success',
                        '--bs-danger',
                        '--bs-warning',
                        '--bs-secondary',
                        '--bs-info',
                        '--bs-dark',
                        '--bs-light',
                    ];
                    $productColors = [];

                    foreach ($top_selling_products as $index => $product) {
                        $productColors[] = $colorPalette[$index % count($colorPalette)];
                    }

                    $jsonColors = json_encode($productColors);
                @endphp

                <div class="text-center text-muted">
                    <div class="row">
                        @foreach ($top_selling_products as $index => $product)
                            <div class="col-4">
                                <div class="mt-4">
                                    <p class="mb-2">
                                        <i class="mdi mdi-circle" style="color: var({{ $productColors[$index] }});"
                                            title="{{ $product->name }}"></i>
                                        {{ $product->name }}
                                    </p>
                                    <h5>{{ $product->total_quantity }}</h5>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div> --}}
            </div>
        </div>
    </div>
</div>
<div class="row">

    <div class="col-xl-4 mb-3">
        <div class="card h-100 mb-0">
            <div class="card-body">
                <h4 class="card-title mb-4">Top 5 Customers</h4>

                <div class="pt-5">
                    <div id="chart"
                        data-colors='["--bs-primary", "--bs-success", "--bs-danger","--bs-warning","--bs-secondary","--bs-info"]'
                        class="apex-charts">
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="col-lg-8 mb-3">
        <div class="card h-100 mb-0">
            <div class="card-body">
                <div class="d-sm-flex flex-wrap">
                    <h4 class="card-title mb-4">This Week Sales Return & Purchase Return</h4>
                    <div class="ms-auto">
                        <ul class="nav nav-pills">
                            <li class="nav-item">
                                <a class="nav-link chartWeek" href="javascript:void(0);"
                                    onclick="saleChartWeek()">Week</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link chartMonth" href="javascript:void(0);"
                                    onclick="salechartMonth()">Month</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link chartYear" href="javascript:void(0);"
                                    onclick="saleChartYear()">Year</a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="" id="salebarChartSection">
                    <canvas id="salebarChart"></canvas>
                </div>

                <div class="d-none" id="salebarChartMthSection">
                    <canvas id="salebarChartMth">
                    </canvas>
                </div>

                <div class="d-none" id="salebarChartYearSection">
                    <canvas id="salebarChartYear"></canvas>
                </div>

                {{-- <div data-colors='["--bs-primary", "--bs-success", "--bs-warning", "--bs-info"]' dir="ltr"
                    id="chart"></div> --}}
            </div>
        </div>
    </div>

</div>
