<script>
    var datatable;
    var datatable2;

    function dataTable() {
        $(function() {
            datatable = $('#referTable').DataTable({
                pageLength: 10,
                processing: true,
                serverSide: true,
                responsive: false,
                destroy: true,
                searching: true,
                'columnDefs': [
                    // {
                    //     targets: [4],
                    //     render: function(data, type, row) {
                    //         if (data == 1) {
                    //             var contact = 'selected';
                    //             var style =
                    //                 `background-color: #3d6ac3;`;
                    //         } else {
                    //             var refer = 'selected'
                    //             var style =
                    //                 `background-color: #41ac85 ; `;
                    //         }

                    //         return `<select class="form-select statusChange" id="status${row.id}" aria-label="Status change" style="color: #fff;width: 150px;${style}" onchange="statusChange(${row.id},${data})">
                    //                     <option value="1" ${contact}>Referred</option>
                    //                     <option value="2" ${refer}>Contacted</option>
                    //                 </select>`;
                    //     }
                    // },
                    {
                        targets: [5],
                        render: function(data, type, row) {
                            let route = "{{ route('refer.view', ':id') }}";
                            route = route.replace(':id', row.user_id);
                            return `<ul class="list-unstyled hstack gap-1 mb-0">
                                                    <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="View">
                                                        <a href="${route}" class="btn btn-sm btn-soft-primary"><i class="mdi mdi-eye-outline"></i></a>
                                                    </li>
                                                </ul>`;
                        }
                    }
                ],
                ajax: {
                    url: '{{ route('refer.getData') }}',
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
                        data: 'user_name',
                        name: 'user_name'
                    },
                    {
                        data: 'phone',
                        name: 'phone'
                    },
                    // {
                    //     data: 'name',
                    //     name: "name"
                    // },
                    // {
                    //     data: 'email',
                    //     name: "email"
                    // },
                    // {
                    //     data: 'phone',
                    //     name: "phone"
                    // },
                    {
                        data: 'referrel_code',
                        name: "referrel_code"
                    },
                    {
                        data: 'created_at',
                        name: "created_at"
                    },
                    // {
                    //     data: 'status',
                    //     name: "status"
                    // },
                    {
                        data: 'id',
                        name: 'id',
                        orderable: false
                    }
                ],
            });
        });

    }

    function dataTable2() {
        $(function() {
            datatable2 = $('#redeemTable').DataTable({
                pageLength: 5,
                processing: true,
                serverSide: true,
                responsive: false,
                destroy: true,
                searching: true,
                'columnDefs': [{
                    targets: [4],
                    render: function(data, type, row) {

                        if (row.status == 0) {
                            return `<button class="btn btn-success acceptButton" onclick="acceptRedeem(${data},${row.log_id})">Accept</button>
                            <button class="btn btn-danger rejectButton" onclick="rejectRedeem(${data},${row.log_id})">Reject</button>`;
                        } else if (row.status == 1) {
                            return `<span class="badge rounded-1 badge-soft-success"> Approved</span>`;
                        } else if (row.status == 2) {
                            return `<span class="badge rounded-1 badge-soft-danger"> Rejected</span>`;
                        }
                    }
                }],
                ajax: {
                    url: '{{ route('refer.redeem.getData') }}',
                    type: "get",
                    data: function(d) {
                        d.user_id = {{ $user_id }}
                    }
                },
                dom: 'rtip',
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
                        data: 'text',
                        name: 'text'
                    },
                    {
                        data: 'point',
                        name: 'point'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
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
