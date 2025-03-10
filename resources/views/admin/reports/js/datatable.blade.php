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
                    // {
                    //     data: 'id',
                    //     name: 'id',
                    //     orderable: false,
                    //     render: function(data, type, row) {
                    //         var deleteForm = '';
                    //         var editForm = '';

                    //         var deleteForm = `<li class="delete_course" data-bs-toggle="tooltip" data-bs-placement="top" data-id="" aria-label="Delete">
                    //                         <button type="button" onclick="deleteSales(${data})" class="btn btn-sm btn-soft-danger"><i class="mdi mdi-delete-outline"></i></button>
                    //                     </li>`;

                    //         // var editForm = `<li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                    //         //                 <button type="button" onclick="editSale(${data})" class="btn btn-sm btn-soft-info"><i class="mdi mdi-pencil-outline"></i></button>
                    //         //             </li>`


                    //         return `<ul class="list-unstyled hstack gap-1 mb-0">
                    //                     ${editForm}
                    //                     ${deleteForm}
                    //                 </ul>`;
                    //     }
                    // }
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
                    // {
                    //     data: 'id',
                    //     name: 'id',
                    //     orderable: false,
                    //     render: function(data, type, row) {
                    //         var deleteForm = '';
                    //         var editForm = '';

                    //         var deleteForm = `<li class="delete_course" data-bs-toggle="tooltip" data-bs-placement="top" data-id="" aria-label="Delete">
                    //                         <button type="button" onclick="deleteSales(${data})" class="btn btn-sm btn-soft-danger"><i class="mdi mdi-delete-outline"></i></button>
                    //                     </li>`;

                    //         // var editForm = `<li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                    //         //                 <button type="button" onclick="editSale(${data})" class="btn btn-sm btn-soft-info"><i class="mdi mdi-pencil-outline"></i></button>
                    //         //             </li>`


                    //         return `<ul class="list-unstyled hstack gap-1 mb-0">
                    //                     ${editForm}
                    //                     ${deleteForm}
                    //                 </ul>`;
                    //     }
                    // }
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
                    // {
                    //     data: 'id',
                    //     name: 'id',
                    //     orderable: false,
                    //     render: function(data, type, row) {
                    //         var deleteForm = '';
                    //         var editForm = '';

                    //         var deleteForm = `<li class="delete_course" data-bs-toggle="tooltip" data-bs-placement="top" data-id="" aria-label="Delete">
                    //                         <button type="button" onclick="deleteSales(${data})" class="btn btn-sm btn-soft-danger"><i class="mdi mdi-delete-outline"></i></button>
                    //                     </li>`;

                    //         // var editForm = `<li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                    //         //                 <button type="button" onclick="editSale(${data})" class="btn btn-sm btn-soft-info"><i class="mdi mdi-pencil-outline"></i></button>
                    //         //             </li>`


                    //         return `<ul class="list-unstyled hstack gap-1 mb-0">
                    //                     ${editForm}
                    //                     ${deleteForm}
                    //                 </ul>`;
                    //     }
                    // }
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
                    // {
                    //     data: 'id',
                    //     name: 'id',
                    //     orderable: false,
                    //     render: function(data, type, row) {
                    //         var deleteForm = '';
                    //         var editForm = '';

                    //         var deleteForm = `<li class="delete_course" data-bs-toggle="tooltip" data-bs-placement="top" data-id="" aria-label="Delete">
                    //                         <button type="button" onclick="deleteSales(${data})" class="btn btn-sm btn-soft-danger"><i class="mdi mdi-delete-outline"></i></button>
                    //                     </li>`;

                    //         // var editForm = `<li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                    //         //                 <button type="button" onclick="editSale(${data})" class="btn btn-sm btn-soft-info"><i class="mdi mdi-pencil-outline"></i></button>
                    //         //             </li>`


                    //         return `<ul class="list-unstyled hstack gap-1 mb-0">
                    //                     ${editForm}
                    //                     ${deleteForm}
                    //                 </ul>`;
                    //     }
                    // }
                ],

            });
        });

    }
</script>
