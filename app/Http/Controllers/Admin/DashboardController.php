<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdmissionRequest;
use App\Models\Country;
use App\Models\Course;
use App\Models\Purchase;
use App\Models\PurchaseReturn;
use App\Models\ReferEarn;
use App\Models\Sale;
use App\Models\SaleReturn;
use App\Models\ServiceRequest;
use App\Models\University;
use App\Models\ApplicationSettings;
use App\Models\User;
use Carbon\Carbon;
use DateInterval;
use DatePeriod;
use DateTime;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Http\Request;


class DashboardController extends Controller
{
    public function __construct()
    {
        // $this->middleware('permission:dashboard-read', ['only' => ['index']]);
        if (Auth::check()) {
            return Redirect::to('dashboard')->send();
        }
    }

    public function index()
    {
        $previous_dates = $this->previousMonthDates();
        $country_graph = $this->countryGraphData($previous_dates);
        $country_last_value = end($country_graph); // Get the last element of the array
        $country_second_last_value = prev($country_graph);


        $university_graph =  $this->totalUniversity($previous_dates);
        $university_last_value = end($university_graph);
        $university_second_last_value = prev($university_graph);

        $course_graph = $this->courseGraphData($previous_dates);
        $course_last_value = end($course_graph);
        $course_second_last_value = prev($course_graph);

        $service_request_graph = $this->serviceRequestGraph($previous_dates);
        $service_last_value = end($service_request_graph);
        $service_second_last_value = prev($service_request_graph);

        $app_user_graph = $this->appUserGraph($previous_dates);
        $app_last_value = end($app_user_graph);
        $app_second_last_value = prev($app_user_graph);

        $course_application_graph = $this->courseApplicationGraph($previous_dates);
        $course_application_last_value = end($course_application_graph);
        $course_application_second_last_value = prev($course_application_graph);

        $users_graph = $this->usersGraph($previous_dates);
        $users_last_value = end($users_graph);
        $users_second_last_value = prev($users_graph);

        $refer = $this->referGraph($previous_dates);
        $refer_last_value = end($refer);
        $refer_second_last_value = prev($refer);

        $year_array = $this->yearArray();
        $course_application_yearly = $this->courseApplicationYearly($year_array);
        $purchase_data_yearly = $this->purchaseDataYearly($year_array);
        $sale_data_yearly = $this->saleDataYearly($year_array);
        // $start_date = date("Y-m-d", strtotime("sunday -1 week"));
        // $end_date = date("Y-m-d", strtotime('-6 days', strtotime($start_date)));
        $start_date = date("Y-m-d", strtotime("sunday 0 week"));
        $end_date = date("Y-m-d", strtotime('-6 days', strtotime($start_date)));
        $weekDays = $this->getDatesFromRange($end_date, $start_date);
        $week_data_course = $this->weekDataCourse($weekDays);
        $monthly_date = $this->upcomingMonthDates();
        $week_data_purchase = $this->weekDataPurchase($weekDays);
        $week_data_sales = $this->weekDataSales($weekDays);
        $month_data_purchase = $this->monthDataPurchase($monthly_date);
        $month_data_sales = $this->monthDataSales($monthly_date);

        $week_data_purchase_return = $this->weekDataPurchaseReturn($weekDays);
        $week_data_sales_return = $this->weekDataSalesReturn($weekDays);
        $month_data_purchase_return = $this->monthDataPurchaseReturn($monthly_date);
        $month_data_sales_return = $this->monthDataSalesReturn($monthly_date);
        $purchase_return_data_yearly = $this->purchaseReturnDataYearly($year_array);
        $sale_return_data_yearly = $this->saleReturnDataYearly($year_array);

        $month_data_course = $this->monthDataCourse($monthly_date);
        $course_application_data = $this->courseApplicationData();
        $course_app_graph_data = $this->courseAppGraphData();
        $top_selling_products = $this->topSellingProduct();

        $top_customers = $this->topCustomers();

        $application_settings = ApplicationSettings::with('Currency')->first();
  


        $mostCommon = $this->mostCommon();
        $totalSales = 0;
        $totalSaleReturns = 0;
        $totalPurchases = 0;
        $totalPurchaseReturns = 0;
        $todayTotalSales = 0;
        $todayTotalRecievedSale = 0;
        $todayTotalPurchases = 0;


        $sales = Sale::where('payment_status', "PAID")->get();
        foreach ($sales as $sale) {
            $subtotal =  $sale->subtotal;
            $shipping =  $sale->shipping;
            $grandTotal = $subtotal + $shipping;

            $totalSales += $grandTotal;
        }

        $saleReturns = SaleReturn::where('payment_status', "PAID")->get();
        foreach ($saleReturns as $saleReturn) {
            $refund =  $saleReturn->refund;
            $shipping =  $saleReturn->shipping;
            $grandTotal = $refund + $shipping;

            $totalSaleReturns += $grandTotal;
        }

        $purchases = Purchase::where('payment_status', "PAID")->get();
        foreach ($purchases as $purchase) {
            $subtotal =  $purchase->subtotal;
            $shipping =  $purchase->shipping;
            $grandTotal = $subtotal + $shipping;

            $totalPurchases += $grandTotal;
        }

        $purchaseReturns = PurchaseReturn::where('payment_status', "PAID")->get();
        foreach ($purchaseReturns as $purchaseReturn) {
            $refund =  $purchaseReturn->refund;
            $shipping =  $purchaseReturn->shipping;
            $grandTotal = $refund + $shipping;

            $totalPurchaseReturns += $grandTotal;
        }

        $todaySales = Sale::whereDate('created_at', Carbon::today())->get();
        foreach ($todaySales as $todaySale) {
            $subtotal =  $todaySale->subtotal;
            $shipping =  $todaySale->shipping;
            $grandTotal = $subtotal + $shipping;

            $todayTotalSales += $grandTotal;
        }

        $todayRecievedSales = Sale::where('payment_status', "PAID")
            ->whereDate('created_at', Carbon::today())->get();

        foreach ($todayRecievedSales as $todayRecievedSale) {
            $subtotal =  $todayRecievedSale->subtotal;
            $shipping =  $todayRecievedSale->shipping;
            $grandTotal = $subtotal + $shipping;
            $todayTotalRecievedSale += $grandTotal;
        }

        $todayPurchases = Purchase::where('payment_status', "PAID")
            ->whereDate('created_at', Carbon::today())->get();

        foreach ($todayPurchases  as $todayPurchase) {
            $subtotal =  $todayPurchase->subtotal;
            $shipping =  $todayPurchase->shipping;
            $grandTotal = $subtotal + $shipping;
            $todayTotalPurchases += $grandTotal;
        }

        return view('admin.dashboard.index', [
            'countries' => $this->country()->count(),
            'countryGraph' => $country_graph,
            // 'saleGraph' => $sale_graph,
            'countryLine' => ($country_last_value < $country_second_last_value) ? '["--bs-white","--bs-transparent"]' : '["--bs-white","--bs-transparent"]',
            'university' => $this->university()->count(),
            'universityGraph' => $university_graph,
            'universityLine' => ($university_last_value < $university_second_last_value) ? '["--bs-white","--bs-transparent"]' : '["--bs-white","--bs-transparent"]',
            'courses' => $this->courses()->count(),
            'courseGraph' => $course_graph,
            'courseLine' => ($course_last_value < $course_second_last_value) ? '["--bs-white","--bs-transparent"]' : '["--bs-white","--bs-transparent"]',
            'serviceRequest' => $this->serviceRequest()->count(),
            'serviceRequestGraph' => $service_request_graph,
            'serviceRequestLine' => ($service_last_value < $service_second_last_value) ? '["--bs-white","--bs-transparent"]' : '["--bs-white","--bs-transparent"]',
            'appUser' => $this->appUser()->count(),
            'appUserGraph' => $app_user_graph,
            'appUserLine' => ($app_last_value < $app_second_last_value) ? '["--bs-white","--bs-transparent"]' : '["--bs-white","--bs-transparent"]',
            'courseApplications' => $this->courseApplication()->count(),
            'courseApplicationGraph' => $course_application_graph,
            'courseAppplicationLine' => ($course_application_last_value < $course_application_second_last_value) ? '["--bs-white","--bs-transparent"]' : '["--bs-white","--bs-transparent"]',
            'users' => $this->users()->count(),
            'usersGraph' => $users_graph,
            'usersLine' => ($users_last_value < $users_second_last_value) ? '["--bs-white","--bs-transparent"]' : '["--bs-white","--bs-transparent"]',
            'refer' => $this->refer()->count(),
            'referGraph' => $refer,
            'referLine' => ($refer_last_value < $refer_second_last_value) ? '["--bs-white","--bs-transparent"]' : '["--bs-white","--bs-transparent"]',
            'year_label' => $year_array,
            'purchase_data_yearly' => $purchase_data_yearly,
            'sale_data_yearly' => $sale_data_yearly,
            'week_data_course' => $week_data_course,
            'week_data_purchase' => $week_data_purchase,
            'week_data_sales' => $week_data_sales,
            'month_data_purchase' => $month_data_purchase,
            'month_data_sales' => $month_data_sales,

            'week_data_purchase_return' =>  $week_data_purchase_return,
            'week_data_sales_return' =>  $week_data_sales_return,
            'month_data_purchase_return' =>  $month_data_purchase_return,
            'month_data_sales_return' =>  $month_data_sales_return,
            'purchase_return_data_yearly' => $purchase_return_data_yearly,
            'sale_return_data_yearly' =>  $sale_return_data_yearly,
    

            'month_data_course' => $month_data_course,

            'course_application_data' => $course_application_data,
            'course_app_graph_data' => $course_app_graph_data,
            'top_selling_products' => $top_selling_products,
            'top_customers' => $top_customers,

            'mostCommon' => $mostCommon,
            'totalSales' => $totalSales,
            'totalSalesReturn' => $totalSaleReturns,
            'totalPurchase' => $totalPurchases,
            'totalPurchaseReturn' => $totalPurchaseReturns,
            'todayTotalSale' => $todayTotalSales,
            'todayTotalRecievedSale' => $todayTotalRecievedSale,
            'todayTotalPurchase' => $todayTotalPurchases,
            'application_settings' => $application_settings

        ]);
    }

    public function mostCommon()
    {
        $mostCommonCourse = AdmissionRequest::groupBy('course_id')
            ->leftJoin('courses', 'courses.id', 'admission_requests.course_id')
            ->leftJoin('universities', 'universities.id', 'courses.university_id')
            ->select([
                'course_id',
                DB::raw('count(*) as total'),
                'courses.name',
                'courses.country_id',
                'universities.location',
            ])
            ->orderBy('total', 'desc')
            ->paginate(3);

        $mostCommonCourse->map(function ($data) {
            $country = Country::where('id', $data->country_id)->withTrashed()->first();
            $data->country = [
                'name' => $country->country_name,
                'flag' => $country->flag_images->url ?? $country->image_url
            ];
        });

        $mostAppliedService =  ServiceRequest::groupBy('service_id')
            ->leftJoin('services', 'services.id', 'service_requests.service_id')
            ->select([
                'service_id',
                DB::raw('count(*) as total'),
                'services.service_name as name',
                'services.location',
                'services.country_id'
            ])->orderBy('total', 'desc')
            ->paginate(3);
        $mostAppliedService->map(function ($data) {
            $country = Country::where('id', $data->country_id)->withTrashed()->first();
            if (isset($country)) {
                $data->country = [
                    'name' => $country->country_name,
                    'flag' => $country->flag_images->url ?? $country->image_url
                ];
            }
        });

        return $mostCommonCourse->concat($mostAppliedService);
    }





    public function countryGraphData($dates)
    {
        return  array_reverse([
            $this->country()->whereBetween('created_at', [$dates[0]['start_date'], $dates[0]['end_date']])->count(),
            $this->country()->whereBetween('created_at', [$dates[0]['start_date'], $dates[1]['end_date']])->count(),
            $this->country()->whereBetween('created_at', [$dates[0]['start_date'], $dates[2]['end_date']])->count(),
            $this->country()->whereBetween('created_at', [$dates[0]['start_date'], $dates[3]['end_date']])->count(),
            $this->country()->whereBetween('created_at', [$dates[0]['start_date'], $dates[4]['end_date']])->count(),
        ]);
    }

    public function saleGraphData($dates)
    {
        return  array_reverse([
            $this->sales()->whereBetween('created_at', [$dates[0]['start_date'], $dates[0]['end_date']])->count(),
            $this->sales()->whereBetween('created_at', [$dates[0]['start_date'], $dates[1]['end_date']])->count(),
            $this->sales()->whereBetween('created_at', [$dates[0]['start_date'], $dates[2]['end_date']])->count(),
            $this->sales()->whereBetween('created_at', [$dates[0]['start_date'], $dates[3]['end_date']])->count(),
            $this->sales()->whereBetween('created_at', [$dates[0]['start_date'], $dates[4]['end_date']])->count(),
        ]);
    }


    public function totalUniversity($dates)
    {
        return  array_reverse([
            $this->university()->whereBetween('created_at', [$dates[0]['start_date'], $dates[0]['end_date']])->count(),
            $this->university()->whereBetween('created_at', [$dates[0]['start_date'], $dates[1]['end_date']])->count(),
            $this->university()->whereBetween('created_at', [$dates[0]['start_date'], $dates[2]['end_date']])->count(),
            $this->university()->whereBetween('created_at', [$dates[0]['start_date'], $dates[3]['end_date']])->count(),
            $this->university()->whereBetween('created_at', [$dates[0]['start_date'], $dates[4]['end_date']])->count(),
        ]);
    }

    public function courseGraphData($dates)
    {
        return  array_reverse([
            $this->courses()->whereBetween('created_at', [$dates[0]['start_date'], $dates[0]['end_date']])->count(),
            $this->courses()->whereBetween('created_at', [$dates[0]['start_date'], $dates[1]['end_date']])->count(),
            $this->courses()->whereBetween('created_at', [$dates[0]['start_date'], $dates[2]['end_date']])->count(),
            $this->courses()->whereBetween('created_at', [$dates[0]['start_date'], $dates[3]['end_date']])->count(),
            $this->courses()->whereBetween('created_at', [$dates[0]['start_date'], $dates[4]['end_date']])->count(),
        ]);
    }

    public function serviceRequestGraph($dates)
    {
        return  array_reverse([
            $this->serviceRequest()->whereBetween('created_at', [$dates[0]['start_date'], $dates[0]['end_date']])->count(),
            $this->serviceRequest()->whereBetween('created_at', [$dates[0]['start_date'], $dates[1]['end_date']])->count(),
            $this->serviceRequest()->whereBetween('created_at', [$dates[0]['start_date'], $dates[2]['end_date']])->count(),
            $this->serviceRequest()->whereBetween('created_at', [$dates[0]['start_date'], $dates[3]['end_date']])->count(),
            $this->serviceRequest()->whereBetween('created_at', [$dates[0]['start_date'], $dates[4]['end_date']])->count(),
        ]);
    }

    public function appUserGraph($dates)
    {
        return  array_reverse([
            $this->appUser()->whereBetween('created_at', [$dates[0]['start_date'], $dates[0]['end_date']])->count(),
            $this->appUser()->whereBetween('created_at', [$dates[0]['start_date'], $dates[1]['end_date']])->count(),
            $this->appUser()->whereBetween('created_at', [$dates[0]['start_date'], $dates[2]['end_date']])->count(),
            $this->appUser()->whereBetween('created_at', [$dates[0]['start_date'], $dates[3]['end_date']])->count(),
            $this->appUser()->whereBetween('created_at', [$dates[0]['start_date'], $dates[4]['end_date']])->count(),
        ]);
    }

    public function courseApplicationGraph($dates)
    {
        return  array_reverse([
            $this->courseApplication()->whereBetween('created_at', [$dates[0]['start_date'], $dates[0]['end_date']])->count(),
            $this->courseApplication()->whereBetween('created_at', [$dates[0]['start_date'], $dates[1]['end_date']])->count(),
            $this->courseApplication()->whereBetween('created_at', [$dates[0]['start_date'], $dates[2]['end_date']])->count(),
            $this->courseApplication()->whereBetween('created_at', [$dates[0]['start_date'], $dates[3]['end_date']])->count(),
            $this->courseApplication()->whereBetween('created_at', [$dates[0]['start_date'], $dates[4]['end_date']])->count(),
        ]);
    }

    public function usersGraph($dates)
    {
        return  array_reverse([
            $this->users()->whereBetween('created_at', [$dates[0]['start_date'], $dates[0]['end_date']])->count(),
            $this->users()->whereBetween('created_at', [$dates[0]['start_date'], $dates[1]['end_date']])->count(),
            $this->users()->whereBetween('created_at', [$dates[0]['start_date'], $dates[2]['end_date']])->count(),
            $this->users()->whereBetween('created_at', [$dates[0]['start_date'], $dates[3]['end_date']])->count(),
            $this->users()->whereBetween('created_at', [$dates[0]['start_date'], $dates[4]['end_date']])->count(),
        ]);
    }

    public function referGraph($dates)
    {
        return  array_reverse([
            $this->refer()->whereBetween('created_at', [$dates[0]['start_date'], $dates[0]['end_date']])->count(),
            $this->refer()->whereBetween('created_at', [$dates[0]['start_date'], $dates[1]['end_date']])->count(),
            $this->refer()->whereBetween('created_at', [$dates[0]['start_date'], $dates[2]['end_date']])->count(),
            $this->refer()->whereBetween('created_at', [$dates[0]['start_date'], $dates[3]['end_date']])->count(),
            $this->refer()->whereBetween('created_at', [$dates[0]['start_date'], $dates[4]['end_date']])->count(),
        ]);
    }

    public function courseApplicationData()
    {
        return [
            'application' => $this->courseApplication()->where('status', 1)->count(),
            'offer_letter' => $this->courseApplication()->where('status', 2)->count(),
            'interview' => $this->courseApplication()->where('status', 3)->count(),
            'university' => $this->courseApplication()->where('status', 4)->count(),
            'visa' => $this->courseApplication()->where('status', 5)->count(),
            'successful' => $this->courseApplication()->where('status', 6)->count(),
        ];
    }

    public function topCustomers()
    {

        $topCustomers = DB::table('sales')
        ->select('customers.customer_name', DB::raw('SUM(sales.shipping + sales.subtotal) as total_spent'))
        ->join('customers', 'sales.customer_id', '=', 'customers.id')
        ->groupBy('sales.customer_id', 'customers.customer_name')
        ->orderByDesc('total_spent')
        ->limit(5)
        ->get();


        return $topCustomers;

       
    }

    public function topSellingProduct()
    {
        $topProducts = DB::table('sale_products')
            ->select('products.name', DB::raw('SUM(sale_products.quantity) as total_quantity'))
            ->join('products', 'sale_products.product_id', '=', 'products.id')
            ->groupBy('sale_products.product_id', 'products.name')
            ->orderByDesc('total_quantity')
            ->limit(6)
            ->get();

        return $topProducts;
    }

    public function courseAppGraphData()
    {
        return [
            $this->courseApplication()->where('status', 1)->count(),
            $this->courseApplication()->where('status', 2)->count(),
            $this->courseApplication()->where('status', 3)->count(),
            $this->courseApplication()->where('status', 4)->count(),
            $this->courseApplication()->where('status', 5)->count(),
            $this->courseApplication()->where('status', 6)->count(),
        ];
    }

    public function user()
    {
        return User::query();
    }

    public function users()
    {
        return $this->user()->where('is_admin', 1)->where('name', '<>', 'admin');
    }

    public function appUser()
    {
        return $this->user()->where('is_admin', 0)->where('status', 1);
    }

    public function country()
    {
        return Country::where('created_by', auth()->user()->id);
    }

    public function university()
    {
        return University::where('created_by', auth()->user()->id);
    }

    public function courses()
    {
        return Course::where("created_by", auth()->user()->id);
    }

    public function serviceRequest()
    {
        return ServiceRequest::query();
    }

    public function courseApplication()
    {
        return AdmissionRequest::query();
    }


    public function Purchase()
    {
        return Purchase::query();
    }

    public function Sales()
    {
        return Sale::query();
    }

    public function purchaseReturn()
    {
        return PurchaseReturn::query();
    }

    public function SalesReturn()
    {
        return SaleReturn::query();
    }

    public function refer()
    {
        return ReferEarn::query();
    }

    public function courseApplicationYearly($year)
    {
        $year_data = [];
        for ($i = 0; $i < count($year); $i++) {
            $course_app = $this->courseApplication()->whereYear('created_at', $year[$i])->count();
            array_push($year_data, $course_app);
        }

        return $year_data;
    }

    public function weekDataCourse($days)
    {
        $daysArray = array();
        for ($i = 0; $i < count($days); $i++) {
            $course_app = $this->courseApplication()->whereDate('created_at', $days[$i])->count();
            array_push($daysArray, $course_app);
        }

        return $daysArray;
    }

   
    public function saleDataYearly($year)
    {
        $year_data = [];
        for ($i = 0; $i < count($year); $i++) {
            $purchases = $this->Purchase()->whereYear('created_at', $year[$i])->count();
            array_push($year_data, $purchases);
        }

        return $year_data;
    }

    public function purchaseDataYearly($year)
    {
        $year_data = [];
        for ($i = 0; $i < count($year); $i++) {
            $sales = $this->Sales()->whereYear('created_at', $year[$i])->count();
            array_push($year_data, $sales);
        }

        

        return $year_data;
    }

    public function weekDataPurchase($days)
    {
        $daysArray = array();
        for ($i = 0; $i < count($days); $i++) {
            $purchase = $this->Purchase()->whereDate('created_at', $days[$i])->count();
            array_push($daysArray, $purchase);
        }

        return $daysArray;
    }



    public function weekDataSales($days)
    {
        $daysArray = array();
        for ($i = 0; $i < count($days); $i++) {
            $sales = $this->Sales()->whereDate('created_at', $days[$i])->count();
            array_push($daysArray, $sales);
        }


        return $daysArray;
    }

    public function monthDataPurchase($dates)
    {
        $month_data = array();
        for ($i = 0; $i < count($dates); $i++) {
            $purchase = $this->Purchase()->whereBetween('created_at', [$dates[$i]['start_date'], $dates[$i]['end_date']])->count();
            array_push($month_data, $purchase);
        }

        return $month_data;
    }

    public function monthDataSales($dates)
    {
        $month_data = array();
        for ($i = 0; $i < count($dates); $i++) {
            $sales = $this->Sales()->whereBetween('created_at', [$dates[$i]['start_date'], $dates[$i]['end_date']])->count();
            array_push($month_data, $sales);
        }

        return $month_data;
    }


    public function saleReturnDataYearly($year)
    {
        $year_data = [];
        for ($i = 0; $i < count($year); $i++) {
            $purchaseReturns = $this->purchaseReturn()->whereYear('created_at', $year[$i])->count();
            array_push($year_data, $purchaseReturns);
        }

        

        return $year_data;
    }

    public function purchaseReturnDataYearly($year)
    {
        $year_data = [];
        for ($i = 0; $i < count($year); $i++) {
            $salesReturns = $this->SalesReturn()->whereYear('created_at', $year[$i])->count();
            array_push($year_data, $salesReturns);
        }

        return $year_data;
    }

    public function weekDataPurchaseReturn($days)
    {
        $daysArray = array();
        for ($i = 0; $i < count($days); $i++) {
            $purchaseReturns = $this->PurchaseReturn()->whereDate('created_at', $days[$i])->count();
            array_push($daysArray, $purchaseReturns);
        }

        

        return $daysArray;
    }



    public function weekDataSalesReturn($days)
    {
        $daysArray = array();
        for ($i = 0; $i < count($days); $i++) {
            $salesReturns = $this->SalesReturn()->whereDate('created_at', $days[$i])->count();
            array_push($daysArray, $salesReturns);
        }
       

        return $daysArray;
    }

    public function monthDataPurchaseReturn($dates)
    {
        $month_data = array();
        for ($i = 0; $i < count($dates); $i++) {
            $purchaseReturns = $this->PurchaseReturn()->whereBetween('created_at', [$dates[$i]['start_date'], $dates[$i]['end_date']])->count();
            array_push($month_data, $purchaseReturns);
        }

        return $month_data;
    }

    public function monthDataSalesReturn($dates)
    {
        $month_data = array();
        for ($i = 0; $i < count($dates); $i++) {
            $salesReturns = $this->SalesReturn()->whereBetween('created_at', [$dates[$i]['start_date'], $dates[$i]['end_date']])->count();
            array_push($month_data, $salesReturns);
        }

        return $month_data;
    }

    public function monthDataCourse($dates)
    {
        $month_data = array();
        for ($i = 0; $i < count($dates); $i++) {
            $course_app = $this->courseApplication()->whereBetween('created_at', [$dates[$i]['start_date'], $dates[$i]['end_date']])->count();

            array_push($month_data, $course_app);
        }

        return $month_data;
    }


    public function previousMonthDates()
    {
        $currentDate = Carbon::now();
        $dates = [];
        for ($i = 0; $i < 5; $i++) {
            $date = $currentDate->copy()->subMonthsNoOverflow($i);
            $startDate = $date->startOfMonth()->format('Y-m-d');
            $endDate = $date->endOfMonth()->format('Y-m-d ');
            $dates[] = [
                'start_date' => $startDate . ' ' . "00:00:00",
                'end_date' => $endDate . ' ' . "23:59:59",
            ];
        }

        return $dates;
    }

    public function upcomingMonthDates()
    {

        $year = Carbon::now()->year; // The year for which you want to get the dates
        $monthStartEndDates = [];

        for ($month = 1; $month <= 12; $month++) {
            $startDate = Carbon::create($year, $month, 1)->startOfMonth();
            $endDate = Carbon::create($year, $month, 1)->endOfMonth();

            $monthStartEndDates[] = [
                'start_date' => $startDate->toDateString() . ' ' . "00:00:00",
                'end_date' => $endDate->toDateString() . ' ' . "23:59:59",
            ];
        }

        // dd($monthStartEndDates);

        return $monthStartEndDates;
    }

    public function yearArray()
    {
        $currentYear = Carbon::now()->year;
        $upcomingYears = [];
        $upcomingYears[] = (string) $currentYear;
        for ($i = 1; $i <= 6; $i++) {
            $year = $currentYear + $i;
            $upcomingYears[] = (string) $year;
        }
        return $upcomingYears;
    }

    function getDatesFromRange($start, $end, $format = 'Y-m-d')
    {

        $array = array();
        $interval = new DateInterval('P1D');
        $realEnd = new DateTime($end);
        $realEnd->add($interval);
        $period = new DatePeriod(new DateTime($start), $interval, $realEnd);
        foreach ($period as $date) {
            $array[] = $date->format($format);
        }

        // dd($array);

        return $array;
    }
}
