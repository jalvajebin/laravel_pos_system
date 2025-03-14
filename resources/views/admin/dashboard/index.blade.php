@extends('admin.layout.app')
@section('title')
    {{ 'Dashboard | POS' }}
@endsection
@section('css')
    <style>
        .fw-medium {
            font-size: 15px;
            font-weight: 800;
            color: #ffffff !important;
        }

        h4 {
            font-size: 25px;
            font-weight: 800;
            color: #ffffff;
        }
    </style>
@endsection
@section('content')
    <div class="page-content">
        <div class="container-fluid">
            @include('admin.dashboard.list')
            @include('admin.dashboard.purchase-sale-chart')
            {{-- @include('admin.dashboard.most_courses') --}}
            {{-- @include('admin.dashboard.purchased_services') --}}
        </div> <!-- container-fluid -->
    </div>
@endsection
@section('js')
    <script>
        $(document).ready(function() {
            $(".chartWeek").addClass("active");
        });

        const country_graph_data = @json($countryGraph);

        // const university_graph_data = @json($universityGraph);
        // const course_graph_data = @json($courseGraph);
        // const service_request_graph_data = @json($serviceRequestGraph);
        // const app_user_graph = @json($appUserGraph);
        // const course_application = @json($courseApplicationGraph);
        // const users_charts = @json($usersGraph);
        // const referGraph = @json($referGraph);
        // const course_app_graph_data = @json($course_app_graph_data);
    </script>


    <!-- apexcharts -->
    <script src="{{ asset('assets/libs/apexcharts/apexcharts.min.js') }}"></script>
    <!-- Saas dashboard init -->
    <script src="{{ asset('assets/js/pages/saas-dashboard.init.js') }}"></script>
    <!-- dashboard blog init -->
    <script src="{{ asset('assets/js/pages/dashboard-job.init.js') }}"></script>

    <!-- charts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.1.4/Chart.min.js"></script>

    <script>
        var ctx = document.getElementById("barChart").getContext('2d');
        var barChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"],
                datasets: [{
                    label: 'Purchase',
                    data: @json($week_data_purchase),
                    backgroundColor: "rgb(92, 43, 217)"

                }, {
                    label: 'Sales',
                    data: @json($week_data_sales),
                    backgroundColor: "rgb(43, 176, 217)"

                }],
            }
        });

        var ctx = document.getElementById("barChartMth").getContext('2d');
        var barChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ["Jan", "Feb", "Mar", "Apl", "May", "Jun", "Jul", "aug", "sep", "oct", "nov", "dec"],
                datasets: [{
                    label: 'Monthly Purchase',
                    data: @json($month_data_purchase),
                    backgroundColor: "rgb(92, 43, 217)"
                }, {
                    label: 'Monthly Sales',
                    data: @json($month_data_sales),
                    backgroundColor: "rgb(43, 176, 217)"
                }]
            }
        });

        var ctx = document.getElementById("barChartYear").getContext('2d');
        var barChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($year_label),
                datasets: [{
                    label: 'Yearly Purchase',
                    data: @json($purchase_data_yearly),
                    backgroundColor: "rgb(92, 43, 217)"
                }, {
                    label: 'Yearly Sales',
                    data: @json($sale_data_yearly),
                    backgroundColor: "rgb(43, 176, 217)"
                }]
            }
        });

        function chartYear() {
            $(".chartMonth").removeClass("active");
            $(".chartWeek").removeClass("active");
            $(".chartYear").addClass("active");
            $("#barChartMthSection").addClass("d-none");
            $("#barChartSection").addClass("d-none");
            $("#barChartYearSection").removeClass("d-none");
        }

        function chartMonth() {
            $(".chartWeek").removeClass("active");
            $(".chartYear").removeClass("active");
            $(".chartMonth").addClass("active");
            $("#barChartYearSection").addClass("d-none");
            $("#barChartSection").addClass("d-none");
            $("#barChartMthSection").removeClass("d-none");
        }

        function chartWeek() {
            $(".chartMonth").removeClass("active");
            $(".chartYear").removeClass("active");
            $(".chartWeek").addClass("active");
            $("#barChartYearSection").addClass("d-none");
            $("#barChartMthSection").addClass("d-none");
            $("#barChartSection").removeClass("d-none");
        }

        function saleChartYear() {
            $(".chartMonth").removeClass("active");
            $(".chartWeek").removeClass("active");
            $(".chartYear").addClass("active");
            $("#salebarChartMthSection").addClass("d-none");
            $("#salebarChartSection").addClass("d-none");
            $("#salebarChartYearSection").removeClass("d-none");
        }

        function salechartMonth() {
            $(".chartWeek").removeClass("active");
            $(".chartYear").removeClass("active");
            $(".chartMonth").addClass("active");
            $("#salebarChartYearSection").addClass("d-none");
            $("#salebarChartSection").addClass("d-none");
            $("#salebarChartMthSection").removeClass("d-none");
        }

        function  saleChartWeek() {
            $(".chartMonth").removeClass("active");
            $(".chartYear").removeClass("active");
            $(".chartWeek").addClass("active");
            $("#salebarChartYearSection").addClass("d-none");
            $("#salebarChartMthSection").addClass("d-none");
            $("#salebarChartSection").removeClass("d-none");
        }


        var ctx = document.getElementById("salebarChart").getContext('2d');
        var salebarChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"],
                datasets: [{
                    label: 'Purchase Return',
                    data: @json($week_data_purchase_return),
                    backgroundColor: "rgba(11, 0, 28, 0.35)"

                }, {
                    label: 'Sales Return',
                    data: @json($week_data_sales_return),
                    backgroundColor: "rgba(197, 51, 48, 1)"

                }],
            }
        });

        var ctx = document.getElementById("salebarChartMth").getContext('2d');
        var salebarChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ["Jan", "Feb", "Mar", "Apl", "May", "Jun", "Jul", "aug", "sep", "oct", "nov", "dec"],
                datasets: [{
                    label: 'Monthly Purchase Return',
                    data: @json($month_data_purchase_return),
                    backgroundColor: "rgba(11, 0, 28, 0.35)"
                }, {
                    label: 'Monthly Sales Return',
                    data: @json($month_data_sales_return),
                    backgroundColor: "rgba(197, 51, 48, 1)"
                }]
            }
        });

        var ctx = document.getElementById("salebarChartYear").getContext('2d');
        var salebarChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($year_label),
                datasets: [{
                    label: 'Yearly Purchase Return',
                    data: @json($purchase_return_data_yearly),
                    backgroundColor: "rgba(11, 0, 28, 0.35)"
                }, {
                    label: 'Yearly Sales Return',
                    data: @json($sale_return_data_yearly),
                    backgroundColor: "rgba(197, 51, 48, 1)"
                }]
            }
        });

        window.top_selling_products = @json($top_selling_products);
        window.top_customers = @json($top_customers);
        window.application_settings = @json($application_settings);
        console.log(window.application_settings);


        var top_selling_product_quantity = (window.top_selling_products || []).map(product => parseFloat(product.total_quantity));
        var product_labels = (window.top_selling_products || []).map(product => product.name);

        var total_spent_amount = (window.top_customers || []).map(customer => parseFloat(customer.total_spent));
        var customer_labels = (window.top_customers || []).map(customer => customer.customer_name);
        var currency = window.application_settings.currency_symbol;       
 
        var options = {
          series: top_selling_product_quantity,
          chart: {
          type: 'donut',
        },
        labels: product_labels,
        responsive: [{
          breakpoint: 480,
          options: {
            chart: {
              width: 200
            },
            legend: {
              position: 'bottom'
            }
          }
        }]
        };

        var chart = new ApexCharts(document.querySelector("#donut-chart"), options);
        chart.render();
      



        var options = {
          series:  total_spent_amount,
          chart: {
          width: 380,
          type: 'pie',
        },
        labels: customer_labels,
        responsive: [{
          breakpoint: 480,
          options: {
            chart: {
              width: 200
            },
            legend: {
              position: 'bottom'
            }
          }
        }]
        };

        var chart = new ApexCharts(document.querySelector("#chart"), options);
        chart.render();


    </script>
@endsection
