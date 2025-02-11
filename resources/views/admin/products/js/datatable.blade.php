<script>
    var datatable;


    function dataTable() {
        $(function() {
            datatable = $('#productTable').DataTable({
                pageLength: 10,
                processing: true,
                serverSide: true,
                responsive: false,
                destroy: true,
                searching: true,
                ajax: {
                    url: '{{ route('admin.product.getData') }}',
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
                        data: 'name',
                        name: "name"
                    },
                    {
                        data: 'price',
                        name: "price"
                    },
                    {
                        data: 'offer_price',
                        name: "offer_price"
                    },
                    {
                        data: 'stock',
                        name: "stock"
                    },
                    {
                        data: 'description',
                        name: "description",
                        render: function(data, type, row) {
                            var maxLength = 20;
                            if (data && data.length > maxLength) {
                                return '<span data-toggle="tooltip" title="' + data + '">' +
                                    data.substr(0, maxLength) + '...</span>';
                            }
                            return data;
                        }
                    },
                    {
                        data: 'updated_by',
                        name: 'updated_by',
                        render: function(data, type, row) {
                            return `<span style="color: rgb(41 144 69);">${data}</span>`;
                        }
                    },
                    {
                        data: 'created_at',
                        name: "created_at"
                    },
                    {
                        data: 'status',
                        name: "status",
                        render: function(data, type, row) {
                            if (data == "1") {
                                var status = "checked";
                            } else {
                                var status = '';
                            }
                            return `
                                    <div class="form-check form-switch">
                                        <input class="form-check-input course-status" type="checkbox" role="switch" id="customSwitch1${row.id}" onchange="statusChange(${row.id},${data})" ${status} >
                                    </div>
                                    `;
                        }
                    },
                    {
                        data: 'id',
                        name: 'id',
                        orderable: false,
                        render: function(data, type, row) {
                            var deleteForm = '';
                            var editForm = '';
                            let barcode = '';
                            var deleteForm = `<li class="delete_course" data-bs-toggle="tooltip" data-bs-placement="top" data-id="" aria-label="Delete">
                                            <button type="button" onclick="deleteProduct(${data})" class="btn btn-sm btn-soft-danger"><i class="mdi mdi-delete-outline"></i></button>
                                        </li>`;

                            var editForm = `<li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                                            <button type="button" onclick="editProduct(${data})" class="btn btn-sm btn-soft-info"><i class="mdi mdi-pencil-outline"></i></button>
                                        </li>`

                            barcode = `<li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                                            <button type="button" onclick="barcodeForm(event,${data})" class="btn btn-sm btn-soft-info"><i class="mdi mdi-barcode-scan"></i></button>
                                        </li>`;



                            return `<ul class="list-unstyled hstack gap-1 mb-0">
                                        ${editForm}
                                        ${deleteForm}
                                        ${barcode}
                                    </ul>`;
                        }
                    }
                ],

                // "initComplete": function() {
                //     var i = 0;
                //     this.api().columns().every(function() {
                //         var column = this;
                //         if (i == 0) {

                //             var input =
                //                 "<input class='mulltiCheckBox' type='checkbox'  style='text-align: center; width:20px;height:15px;margin-left:15px;'>" +
                //                 "</input>";
                //             $(input).appendTo($(column.header()).empty())
                //                 .on('change', function() {
                //                     if (this.checked) {
                //                         $(".category_ids:enabled").prop('checked',
                //                             'true');
                //                     } else {
                //                         $('.category_ids').prop('checked', false)
                //                             .removeAttr('checked');
                //                     }
                //                 });
                //         }
                //         i++;

                //     });
                // }

            });
        });

    }
</script>
