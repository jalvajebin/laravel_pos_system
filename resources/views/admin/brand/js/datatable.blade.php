<script>
    var datatable;


    function dataTable() {
        $(function() {
            datatable = $('#brandTable').DataTable({
                pageLength: 10,
                processing: true,
                serverSide: true,
                responsive: false,
                destroy: true,
                searching: true,
                ajax: {
                    url: '{{ route('admin.brand.getData') }}',
                    type: "get",
                    data: function(d) {

                    }
                },
                "order": [
                    [0, "desc"]
                ],
                "paging": true,
                columns: [{
                        data: 'id',
                        name: "id",
                        orderable: false
                    },
                    {
                        data: 'name',
                        name: "name"
                    },
                    {
                        data: 'icon',
                        name: "icon",
                        render: function(data, type, row) {
                         
                            return `<img src="${data.url}" width="70px"; height="50px"; alt="brand image">`;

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

                            var deleteForm = `<li class="delete_course" data-bs-toggle="tooltip" data-bs-placement="top" data-id="" aria-label="Delete">
                                            <button type="button" onclick="deleteBrand(${data})" class="btn btn-sm btn-soft-danger"><i class="mdi mdi-delete-outline"></i></button>
                                        </li>`;

                            var editForm = `<li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                                            <button type="button" onclick="editBrand(${data})" class="btn btn-sm btn-soft-info"><i class="mdi mdi-pencil-outline"></i></button>
                                        </li>`


                            return `<ul class="list-unstyled hstack gap-1 mb-0">
                                        ${editForm}
                                        ${deleteForm}
                                    </ul>`;
                        }
                    }
                ],

              

            });
        });

    }
</script>
