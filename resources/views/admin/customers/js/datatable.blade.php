<script>
    var datatable;

    function dataTable() {
        $(function() {
            datatable = $('#customerTable').DataTable({
                pageLength: 10,
                processing: true,
                serverSide: true,
                responsive: false,
                destroy: true,
                searching: true,
                'columnDefs': [{
                        targets: [8],
                        render: function(data, type, row) {
                            if (row.is_login == 1) {
                                return `<span class="badge badge-soft-success">Active</span>`
                            } else {
                                return `<span class="badge badge-soft-success">Not Active</span>`
                            }
                        }
                    },
                    {
                        targets: [9],
                        render: function(data, type, row) {
                            let route = "{{ route('customer.view', ':id') }}";
                            route = route.replace(':id', data);
                            return `<ul class="list-unstyled hstack gap-1 mb-0">
                                                    <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="View">
                                                        <a href="${route}" class="btn btn-sm btn-soft-primary"><i class="mdi mdi-eye-outline"></i></a>
                                                    </li>
                                                </ul>`;
                        }
                    }
                ],
                ajax: {
                    url: '{{ route('customer.getData') }}',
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
                        data: 'email',
                        name: "email"
                    },
                    {
                        data: 'phone',
                        name: "phone"
                    },
                    {
                        data: 'preferred_course',
                        name: "preferred_course"
                    },
                    {
                        data: 'highest_qualification',
                        name: "highest_qualification"
                    },
                    {
                        data: 'country',
                        name: "country"
                    },
                    {
                        data: 'created_at',
                        name: "created_at"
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

    }
</script>
