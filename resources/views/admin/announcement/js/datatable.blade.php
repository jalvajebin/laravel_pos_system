<script>
    var datatable;

    function dataTable() {
        $(function() {
            datatable = $('#announceTable').DataTable({
                pageLength: 10,
                processing: true,
                serverSide: true,
                responsive: false,
                destroy: true,
                searching: true,
                'columnDefs': [
                    // {
                    //     targets: [1],
                    //     render: function(data, type, row) {
                    //         var pop = '';
                    //         if (row.is_popular == 1) {
                    //             var pop =
                    //                 `<span class="popular-star" style="color: #0082c7;"> <i class="bx bx-star"></i>Popular</span>`;
                    //         }

                    //         return `${data} ${pop}`;
                    //     }
                    // },
                    // {
                    //     targets: [4],
                    //     render: function(data, type, row) {
                    //         return `<a href="${data}" target="_blank" ><img src="${row.thumb}"  alt="blog image" width=50 height=30></a>`;
                    //     }
                    // },
                    // {
                    //     targets: [6],
                    //     render: function(data, type, row) {
                    //         return `<span style="color: rgb(41 144 69);">${data}</span>`;
                    //     }

                    // },
                    // {
                    //     targets: [7],
                    //     render: function(data, type, row) {
                    //         return `<span style="color: rgb(18, 44, 163);">${data}</span>`;
                    //     }

                    // },
                    {
                        targets: [2],
                        render: function(data, type, row) {
                            var maxLength = 50;
                            if (data.length > maxLength) {
                                return '<span data-toggle="tooltip" title="' + data + '">' +
                                    data.substr(0, maxLength) + '...</span>';
                            }
                            return data;
                        }
                    },
                    {
                        targets: [6],
                        render: function(data, type, row) {

                            var deleteForm = `<li class="delete_course" data-bs-toggle="tooltip" data-bs-placement="top" data-id="" aria-label="Delete">
                                            <button type="button" onclick="deleteAcc(${data})" class="btn btn-sm btn-soft-danger"><i class="mdi mdi-delete-outline"></i></button>
                                        </li>`;

                            return `<ul class="list-unstyled hstack gap-1 mb-0">
                                        ${deleteForm}                                        
                                    </ul>`;
                        }

                    }

                ],
                ajax: {
                    url: '{{ route('announcement.getData') }}',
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
                        data: 'description',
                        name: "description"
                    },
                    {
                        data: 'user_id',
                        name: "user_id"
                    },
                    {
                        data: 'created_by',
                        name: 'created_by'
                    },
                    {
                        data: 'created_at',
                        name: "created_at"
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
