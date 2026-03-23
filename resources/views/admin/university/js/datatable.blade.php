<script>
    var datatable;
    var actionValue = 8;
    @can('university-management-modify')
        actionValue = 9;
    @endcan


    function dataTable() {
        $(function() {
            datatable = $('#universityTable').DataTable({
                pageLength: 10,
                processing: true,
                serverSide: true,
                responsive: false,
                destroy: true,
                searching: true,
                'columnDefs': [{
                        targets: [1],
                        render: function(data, type, row) {
                            var pop = '';
                            if (row.is_popular == 1) {
                                var pop =
                                    `<span class="popular-star" style="color: #0082c7;"> <i class="bx bx-star"></i>Popular</span>`;
                            }

                            return `${data} ${pop}`;
                        }
                    },
                    {
                        targets: [4],
                        render: function(data, type, row) {
                            return `<a href="${data}" target="_blank" ><img src="${row.thumb}"  alt="blog image" width=50 height=30></a>`;
                        }
                    },
                    {
                        targets: [6],
                        render: function(data, type, row) {
                            return `<span style="color: rgb(41 144 69);">${data}</span>`;
                        }

                    },
                    {
                        targets: [7],
                        render: function(data, type, row) {
                            return `<span style="color: rgb(18, 44, 163);">${data}</span>`;
                        }

                    },
                    @can('university-management-modify')
                        {
                            targets: [8],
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
                                // return `<div class="custom-control custom-switch">
                                //             <input type="checkbox" class="custom-control-input blogStatusChange" value="${row.id}" ${status} data-data=${data} id="customSwitch1${row.id}">
                                //             <label class="custom-control-label" for="customSwitch1${row.id}"></label>
                                //         </div>`
                            }
                        },
                    @endcan {
                        targets: [actionValue],
                        render: function(data, type, row) {
                            var deleteForm = '';
                            var editForm = '';
                            @can('university-management-delete')
                                var deleteForm = `<li class="delete_course" data-bs-toggle="tooltip" data-bs-placement="top" data-id="" aria-label="Delete">
                                            <button type="button" onclick="deleteUniversity(${data})" class="btn btn-sm btn-soft-danger"><i class="mdi mdi-delete-outline"></i></button>
                                        </li>`;
                            @endcan

                            @can('university-management-modify')
                                var editForm = `<li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                                            <button type="button" onclick="editUniverstity(${data})" class="btn btn-sm btn-soft-info"><i class="mdi mdi-pencil-outline"></i></button>
                                        </li>`;
                            @endcan
                            // <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="View">
                            //                 <a href="services_details.html" class="btn btn-sm btn-soft-primary"><i class="mdi mdi-eye-outline"></i></a>
                            //             </li>

                            return `<ul class="list-unstyled hstack gap-1 mb-0">
                                        ${editForm}
                                        ${deleteForm}                                        
                                    </ul>`;
                        }

                    }

                ],
                ajax: {
                    url: '{{ route('university.getData') }}',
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
                        data: 'location',
                        name: "location"
                    },
                    {
                        data: 'estd_year',
                        name: "estd_year"
                    },
                    {
                        data: 'banner_image',
                        name: "banner_image"
                    },
                    {
                        data: 'created_at',
                        name: "created_at"
                    },
                    {
                        data: 'created_by',
                        name: 'created_by'
                    },
                    {
                        data: 'updated_by',
                        name: 'updated_by'
                    },
                    @can('university-management-modify')
                        {
                            data: 'status',
                            name: "status"
                        },
                    @endcan {
                        data: 'id',
                        name: 'id',
                        orderable: false
                    }

                ],
            });
        });

    }
</script>
