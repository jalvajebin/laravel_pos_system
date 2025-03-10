@extends('admin.layout.app')
@section('title')
    {{ 'Reports | POS' }}
@endsection
@section('css')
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
@endsection
@section('js')
    @include('admin.reports.js.datatable')
    <script>
        $(document).ready(function() {
            dataTable();
            dataTable1();
            dataTable2();
            dataTable3();

            $('#exportSalesBtn').click(function(e) {
                e.preventDefault();

                var paymentStatus = $('#paymentStatusFilter').val();

                window.location.href = "{{ route('sales.export') }}?payment_status=" + paymentStatus;
            });

            $('#exportSalesReturnBtn').click(function(e) {
                e.preventDefault();

                var paymentStatus = $('#paymentFilter').val();

                window.location.href = "{{ route('sale-return.export') }}?payment_status=" + paymentStatus;
            });

            $('#exportPurchaseBtn').click(function(e) {
                e.preventDefault();

                var paymentStatus = $('#paymentStatusPurchaseFilter').val();

                window.location.href = "{{ route('purchase.export') }}?payment_status=" + paymentStatus;
            });

            $('#exportPurchaseReturnBtn').click(function(e) {
                e.preventDefault();

                var paymentStatus = $('#purchaseReturnFilter').val();

                window.location.href = "{{ route('purchase-return.export') }}?payment_status=" + paymentStatus;
            });


            $('#paymentStatusFilter').change(function() {
                $('#saleTable').DataTable().ajax.reload();
            });

            $('#paymentFilter').change(function() {
                $('#saleReturnTable').DataTable().ajax.reload();
            });

            $('#paymentStatusPurchaseFilter').change(function() {
                $('#purchaseTable').DataTable().ajax.reload();
            });

            $('#purchaseReturnFilter').change(function() {
                $('#purchaseReturnTable').DataTable().ajax.reload();
            });
        });
    </script>
@endsection
