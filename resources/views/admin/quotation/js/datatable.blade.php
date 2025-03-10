<script>
    var datatable;
    function dataTable() {
        $(function() {
            datatable = $('#quotationTable').DataTable({
                pageLength: 10,
                processing: true,
                serverSide: true,
                responsive: false,
                destroy: true,
                searching: true,
                ajax: {
                    url: '{{ route('admin.quotations.getData') }}',
                    type: "get",
                    data: function(d) {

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
                    {
                        data: 'id',
                        name: 'id',
                        orderable: false,
                        render: function(data, type, row) {
                            var deleteForm = '';
                            var editForm = '';
                            var saleForm = '';

                            var deleteForm = `<li class="delete_course" data-bs-toggle="tooltip" data-bs-placement="top" data-id="" aria-label="Delete">
                                            <button type="button" onclick="deleteQuotation(${data})" class="btn btn-sm btn-soft-danger"><i class="mdi mdi-delete-outline"></i></button>
                                        </li>`;

                            var editForm = `<li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                                            <button type="button" onclick="editQuotation(${data})" class="btn btn-sm btn-soft-info"><i class="mdi mdi-pencil-outline"></i></button>
                                        </li>`
                            var saleForm = `<li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                                            <button type="button" onclick="quotationSale(${data})" class="btn btn-sm btn-soft-warning"><i class="mdi mdi-cart-outline"></i></button>
                                        </li>`

                            return `<ul class="list-unstyled hstack gap-1 mb-0">
                                        ${editForm}
                                        ${deleteForm}
                                        ${saleForm}

                                    </ul>`;
                        }
                    }
                ],

            });
        });

    }
</script>
