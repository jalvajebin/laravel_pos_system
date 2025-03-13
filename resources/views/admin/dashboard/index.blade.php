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
            @include('admin.dashboard.most_courses')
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

                },{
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
                    backgroundColor: "rgb(217, 174, 43)"
                },{
                    label: 'Monthly Sales',
                    data: @json($month_data_sales),
                    backgroundColor: "rgb(217, 43, 72)"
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
                    backgroundColor: "rgb(110,187,11)"
                },{
                    label: 'Yearly Sales',
                    data: @json($sale_data_yearly),
                    backgroundColor: "rgb(43, 87, 217)"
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
    </script>
@endsection
