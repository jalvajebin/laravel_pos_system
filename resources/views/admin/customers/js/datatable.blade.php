<script>
    $(function() {
        $('#Customer').DataTable({
            pageLength: 10,
            processing: true,
            serverSide: true,
            responsive: false,
            destroy: true,
            searching: true,
            'columnDefs': [

                @can('customers-edit')
                    {
                        targets: [7],
                        render: function(data, type, row) {
                            if (data == "1") {
                                var status = "checked";
                            } else {
                                var status = '';
                            }
                            return `
                                    <div class="form-check form-switch">
                                        <input class="form-check-input banner-status" type="checkbox" role="switch" id="customSwitch1${row.id}" onchange="statusChange(${row.id},${data})" ${status} >
                                    </div>
                                    `;
                        }
                    },
                @endcan {
                    targets: [8],
                    render: function(data, type, row) {
                        var deleteForm = '';
                        var editForm = '';
                        @can('customers-delete')
                            var deleteForm = `<li class="delete_course" data-bs-toggle="tooltip" data-bs-placement="top" data-id="" aria-label="Delete">
                                            <button type="button" class="btn btn-sm btn-soft-danger deleteIcon" data-id=${data}><i class="mdi mdi-delete-outline"></i></button>
                                        </li>`;
                        @endcan
                        @can('customers-edit')
                            var editForm = `<li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                                            <button type="button" class="btn btn-sm btn-soft-info editIcon" data-id=${data}><i class="mdi mdi-pencil-outline"></i></button>
                                        </li>`
                        @endcan

                        return `<ul class="list-unstyled hstack gap-1 mb-0">
                                        ${editForm}
                                        ${deleteForm}
                                    </ul>`;
                    }

                }

            ],
            ajax: {
                url: "{{ route('customer.getData') }}",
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
                    data: 'email',
                    name: "email"
                },
                {
                    data: 'phone_number',
                    name: "phone_number"
                },
                {
                    data: 'country',
                    name: "country"
                },

                {
                    data: 'created_by',
                    name: 'created_by'
                },
                {
                    data: 'updated_by',
                    name: 'updated_by'
                },
                {
                    data: 'status',
                    name: "status"
                },
                {
                    data: 'id',
                    name: 'id',
                    orderable: false
                }
            ],
        });
    });
</script>
