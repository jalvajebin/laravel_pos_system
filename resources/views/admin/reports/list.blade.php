<div class="row">
    <div class="col-lg-3">
        <div class="card mini-stats-wid" style="background-color: rgb(192 10 116);">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium" style="color: white !important">Total Sales</p>
                        <h4 class="mb-0" style="color: white !important">
                            {{ $application_settings->Currency->currency_symbol }}
                            @if ($totalSales >= 1000000)
                                {{ number_format($totalSales / 1000000, 2) }}M
                            @else
                                {{ number_format($totalSales, 2) }}
                            @endif
                        </h4>
                    </div>
                    <div class="flex-shrink-0 align-self-center">
                        <div data-colors={{ $countryLine }} dir="ltr" id="sales_sparkline_charts"></div>
                    </div>
                </div>
            </div>
            <div class="card-body border-top py-3">
                <p class="mb-0" style="color: #ffffff;">
                    @if ($salesGrowth > 0)
                        <span class="badge badge-soft-success me-1"><i class="bx bx-trending-up align-bottom me-1"></i>
                            {{ $salesGrowth }}%</span>
                        Increase last month
                    @else
                        <span class="badge badge-soft-danger me-1"><i class="bx bx-trending-down align-bottom me-1"></i>
                            {{ abs($salesGrowth) }}%</span>
                        Decrease last month
                    @endif
                </p>
            </div>
        </div>
    </div><!--end col-->
    <div class="col-lg-3">
        <div class="card mini-stats-wid" style="background-color: rgb(10 192 116);">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium" style="color: white !important">Total Sale Returns</p>
                        <h4 class="mb-0" style="color: white !important">
                            {{ $application_settings->Currency->currency_symbol }}
                            @if ($totalSaleReturns >= 1000000)
                                {{ number_format($totalSaleReturns / 1000000, 2) }}M
                            @else
                                {{ number_format($totalSaleReturns, 2) }}
                            @endif
                        </h4>
                    </div>
                    <div class="flex-shrink-0 align-self-center">
                        <div data-colors={{ $countryLine }} dir="ltr" id="sale_returns_sparkline_charts"></div>
                    </div>
                </div>
            </div>
            <div class="card-body border-top py-3">
                <p class="mb-0" style="color: #ffffff">
                    @if ($saleReturnsGrowth > 0)
                        <span class="badge badge-soft-success me-1"><i class="bx bx-trending-up align-bottom me-1"></i>
                            {{ $saleReturnsGrowth }}%</span>
                        Increase last month
                    @else
                        <span class="badge badge-soft-danger me-1"><i class="bx bx-trending-down align-bottom me-1"></i>
                            {{ abs($saleReturnsGrowth) }}%</span>
                        Decrease last month
                    @endif
                </p>
            </div>
        </div>
    </div><!--end col-->
    <div class="col-lg-3">
        <div class="card mini-stats-wid" style="background: rgb(0 153 251);">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium" style="color: white !important">Total Purchase</p>
                        <h4 class="mb-0" style="color: white !important">
                            {{ $application_settings->Currency->currency_symbol }}
                            @if ($totalPurchases >= 1000000)
                                {{ number_format($totalPurchases / 1000000, 2) }}M
                            @else
                                {{ number_format($totalPurchases, 2) }}
                            @endif
                        </h4>
                    </div>
                    <div class="flex-shrink-0 align-self-center">
                        <div data-colors={{ $countryLine }} dir="ltr" id="purchase_sparkline_charts"></div>
                    </div>
                </div>
            </div>
            <div class="card-body border-top py-3">
                <p class="mb-0" style="color: #ffffff">
                    @if ($purchaseGrowth > 0)
                        <span class="badge badge-soft-success me-1"><i class="bx bx-trending-up align-bottom me-1"></i>
                            {{ $purchaseGrowth }}%</span>
                        Increase last month
                    @else
                        <span class="badge badge-soft-danger me-1"><i class="bx bx-trending-down align-bottom me-1"></i>
                            {{ abs($purchaseGrowth) }}%</span>
                        Decrease last month
                    @endif
                </p>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="card mini-stats-wid" style="background-color: rgb(116 10 192);">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium" style="color: white !important">Total Purchase Return</p>
                        <h4 class="mb-0" style="color: white !important">
                            {{ $application_settings->Currency->currency_symbol }}
                            @if ($totalPurchaseReturns >= 1000000)
                                {{ number_format($totalPurchaseReturns / 1000000, 2) }}M
                            @else
                                {{ number_format($totalPurchaseReturns, 2) }}
                            @endif
                        </h4>
                    </div>
                    <div class="flex-shrink-0 align-self-center">
                        <div data-colors={{ $countryLine }} dir="ltr" id="purchase_return_sparkline_charts">
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body border-top py-3">
                <p class="mb-0" style="color: #ffffff">
                    @if ($purchaseReturnGrowth > 0)
                        <span class="badge badge-soft-success me-1"><i class="bx bx-trending-up align-bottom me-1"></i>
                            {{ $purchaseReturnGrowth }}%</span>
                        Increase last month
                    @else
                        <span class="badge badge-soft-danger me-1"><i class="bx bx-trending-down align-bottom me-1"></i>
                            {{ abs($purchaseReturnGrowth) }}%</span>
                        Decrease last month
                    @endif
                </p>
            </div>
        </div>
    </div><!--end col-->
</div><!--end row-->
