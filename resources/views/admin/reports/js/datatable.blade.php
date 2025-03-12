<script>
    var datatable;
    var datatable1
    var datatable2
    var datatable3

    function dataTable() {
        $(function() {
            datatable = $('#saleTable').DataTable({
                pageLength: 10,
                processing: true,
                serverSide: true,
                responsive: false,
                destroy: true,
                searching: true,
                ajax: {
                    url: '{{ route('admin.sales-report.getSalesData') }}',
                    type: "get",
                    data: function(d) {
                      d.payment_status = $('#paymentStatusFilter').val();
                    }
                },
                "order": [
                    [0, "desc"]
                ],
                "paging": true,
                columns: [{
                    data: 'DT_RowIndex',
                    name: "id",
                    orderable: false
                    },
                    {
                        data: 'reference_number',
                        name: "reference_number"
                    },
                    {
                        data: 'customer_name',
                        name: "customer_name"
                    },
                   
                    {
                        data: 'payment_status',
                        name: "payment_status"
                    },
                    {
                        data: 'payment_type',
                        name: "payment_type"
                    },
                    {
                        data: 'created_at',
                        name: "created_at"
                    },
                    
                ],

            });
        });

    }

  

    function dataTable1() {
        $(function() {
            datatable = $('#saleReturnTable').DataTable({
                pageLength: 10,
                processing: true,
                serverSide: true,
                responsive: false,
                destroy: true,
                searching: true,
                ajax: {
                    url: '{{ route('admin.sale-return-report.getSalesReturnData') }}',
                    type: "get",
                    data: function(d) {
                        d.payment_status = $('#paymentFilter').val();

                    }
                },
                "order": [
                    [0, "desc"]
                ],
                "paging": true,
                columns: [{
                    data: 'DT_RowIndex',
                    name: "id",
                    orderable: false
                    },
                    {
                        data: 'reference_number',
                        name: "reference_number"
                    },
                    {
                        data: 'customer_name',
                        name: "customer_name"
                    },
                    {
                        data: 'payment_status',
                        name: "payment_status"
                    },
                    {
                        data: 'payment_type',
                        name: "payment_type"
                    },
                    {
                        data: 'created_at',
                        name: "created_at"
                    },
                   
                ],

            });
        });

    }

    function dataTable2() {
        $(function() {
            datatable = $('#purchaseTable').DataTable({
                pageLength: 10,
                processing: true,
                serverSide: true,
                responsive: false,
                destroy: true,
                searching: true,
                ajax: {
                    url: '{{ route('admin.purchase-report.getPurchaseData') }}',
                    type: "get",
                    data: function(d) {
                        d.payment_status = $('#paymentStatusPurchaseFilter').val(); 
                    }
                },
                "order": [
                    [0, "desc"]
                ],
                "paging": true,
                columns: [{
                    data: 'DT_RowIndex',
                    name: "id",
                    orderable: false
                    },
                    {
                        data: 'reference_number',
                        name: "reference_number"
                    },
                    {
                        data: 'supplier_name',
                        name: "supplier_name"
                    },
                    {
                        data: 'payment_status',
                        name: "payment_status"
                    },
                    {
                        data: 'payment_type',
                        name: "payment_type"
                    },
                    {
                        data: 'created_at',
                        name: "created_at"
                    },
                ],

            });
        });

    }

    function dataTable3() {
        $(function() {
            datatable = $('#purchaseReturnTable').DataTable({
                pageLength: 10,
                processing: true,
                serverSide: true,
                responsive: false,
                destroy: true,
                searching: true,
                ajax: {
                    url: '{{ route('admin.purchase-return-report.getPurchaseReturnData') }}',
                    type: "get",
                    data: function(d) {
                        d.payment_status = $('#purchaseReturnFilter').val(); 
                    }
                },
                "order": [
                    [0, "desc"]
                ],
                "paging": true,
                columns: [{
                    data: 'DT_RowIndex',
                    name: "id",
                    orderable: false
                    },
                    {
                        data: 'reference_number',
                        name: "reference_number"
                    },
                    {
                        data: 'supplier_name',
                        name: "supplier_name"
                    },
                    {
                        data: 'payment_status',
                        name: "payment_status"
                    },
                    {
                        data: 'payment_type',
                        name: "payment_type"
                    },
                    {
                        data: 'created_at',
                        name: "created_at"
                    },
                ],

            });
        });

    }
</script>
