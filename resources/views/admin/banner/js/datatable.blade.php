<script>
    var datatable;

    function dataTable() {
        $(function() {
            datatable = $('#bannerTable').DataTable({
                pageLength: 10,
                processing: true,
                serverSide: true,
                responsive: false,
                destroy: true,
                searching: true,
                'columnDefs': [{
                        targets: [2],
                        render: function(data, type, row) {
                            return `<a href="${data}" target="_blank" ><img src="${data}"  alt="banner image" width=70 height=50></a>`;
                        }
                    },
                    {
                        targets: [5],
                        render: function(data, type, row) {
                            if (data == "1") {
                                var status = "checked";
                            } else {
                                var status = '';
                            }
                            return `<div class="form-check form-switch">
                                        <input class="form-check-input course-status" type="checkbox" role="switch" id="customSwitch1${row.id}" onchange="statusChange(${row.id},${data})" ${status} >
                                    </div>`;
                            // return `<div class="custom-control custom-switch">
                            //             <input type="checkbox" class="custom-control-input blogStatusChange" value="${row.id}" ${status} data-data=${data} id="customSwitch1${row.id}">
                            //             <label class="custom-control-label" for="customSwitch1${row.id}"></label>
                            //         </div>`
                        }
                    },
                    {
                        targets: [6],
                        render: function(data, type, row) {
                            return `<ul class="list-unstyled hstack gap-1 mb-0">
                                        <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                                            <button type="button" onclick="editBanner(${data})" class="btn btn-sm btn-soft-info"><i class="mdi mdi-pencil-outline"></i></button>
                                        </li>
                                        <li class="delete_course" data-bs-toggle="tooltip" data-bs-placement="top" data-id="" aria-label="Delete">
                                            <button type="button" onclick="deleteBanner(${data})" class="btn btn-sm btn-soft-danger"><i class="mdi mdi-delete-outline"></i></button>
                                        </li>
                                    </ul>`;
                        }

                    }
                ],
                ajax: {
                    url: '{{ route('banner.getData') }}',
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
                        data: 'title',
                        name: "title"
                    },
                    {
                        data: 'banner',
                        name: "banner"
                    },
                    {
                        data: 'status',
                        name: "status"
                    },
                    {
                        data: 'created_by',
                        name: "created_by"
                    },
                    {
                        data: 'updated_by',
                        name: "updated_by"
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
