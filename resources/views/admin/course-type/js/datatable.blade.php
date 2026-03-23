<script>
    var datatable;
    var actionValue = 4;
    @can('course-management-modify')
        actionValue = 5;
    @endcan
    $(function() {
        datatable = $('#typeTable').DataTable({
            pageLength: 10,
            processing: true,
            serverSide: true,
            responsive: false,
            destroy: true,
            searching: true,
            'columnDefs': [{
                    targets: [2],
                    render: function(data, type, row) {
                        return `<span style="color: rgb(41 144 69);">${data}</span>`;
                    }

                },
                {
                    targets: [3],
                    render: function(data, type, row) {
                        return `<span style="color: rgb(18, 44, 163);">${data}</span>`;
                    }

                },
                @can('course-management-modify')
                    {
                        targets: [4],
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
                @endcan {
                    targets: [actionValue],
                    render: function(data, type, row) {

                        var deleteForm = '';
                        var editForm = '';
                        @can('course-management-delete')
                            var deleteForm = `<li class="delete_course" data-bs-toggle="tooltip" data-bs-placement="top" data-id="" aria-label="Delete">
                                            <button type="button" onclick="deleteType(${data})" class="btn btn-sm btn-soft-danger"><i class="mdi mdi-delete-outline"></i></button>
                                        </li>`;
                        @endcan
                        @can('course-management-modify')
                            var editForm = `<li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                                            <button type="button" onclick="editType(${data})" class="btn btn-sm btn-soft-info"><i class="mdi mdi-pencil-outline"></i></button>
                                        </li>`;
                        @endcan


                        return `<ul class="list-unstyled hstack gap-1 mb-0">
                                        ${editForm}
                                        ${deleteForm}
                                    </ul>`;
                    }

                }

            ],
            ajax: {
                url: '{{ route('coursetype.getData') }}',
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
                    data: 'created_by',
                    name: 'created_by'
                },
                {
                    data: 'updated_by',
                    name: "updated_by"
                },
                {
                    data: 'status',
                    name: 'status'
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
