@extends('admin.layout.app')
@section('title')
    {{ 'Reports | POS' }}
@endsection
@section('css')
<style>
    .badge{
        background: #ffffff;
    }
</style>
@endsection
@section('content')
    <div class="page-content">
        <div class="container-fluid">
            @include('admin.reports.list')
        </div>
        <div class="row ">
            <div class="col-xl-12 col-md-12">
                <div class="card">
                    <div class="card-body">
                        <ul class="d-flex align-items-center m-0 p-0" id="tabs-nav">
                            <li class="tab-list">
                                <a href="#tab1" class="m-2">Sales</a>
                            </li>
                            <li class="tab-list">
                                <a href="#tab2" id="SaleTab" class="m-2">Sales Return</a>
                            </li>
                            <li class="tab-list">
                                <a href="#tab3" id="PuchaseTab" class="m-2">Purchase</a>
                            </li>
                            <li class="tab-list">
                                <a href="#tab4" id="PurchaseReturnTab" class="m-2">Purchase Return</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div id="tabs-content">
            @include('admin.reports.sale')
            @include('admin.reports.sale-return')
            @include('admin.reports.purchase')
            @include('admin.reports.purchase-return')
        </div>
    </div>
    @include('admin.reports.salesModal')
    @include('admin.reports.sale-return-modal')
    @include('admin.reports.purchase-modal')
    @include('admin.reports.purchase-return-modal')
@endsection
@section('js')
    <!-- apexcharts -->
    <script src="{{ asset('assets/libs/apexcharts/apexcharts.min.js') }}"></script>
    @include('admin.reports.js.datatable')
    @include('admin.reports.js.script')
@endsection
