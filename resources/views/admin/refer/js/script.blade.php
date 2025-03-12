<script>
    $(document).ready(function() {
        dataTable();
        $('#earnTable').DataTable({
            searching: false, 
            "lengthChange": false,
            pageLength : 5,
        });

        $('#referres').DataTable({
            searching: false, 
            "lengthChange": false,
            pageLength : 5,
        });

    });
</script>
<script type="text/javascript">
    $(document).ready(function(e) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('#redeemSubmit').trigger("reset");
        $('#pointSubmit').trigger("reset");
        $('.earn_points-validation').html('');
        $('.redeem_points-validation').html('');

        $('#pointSubmit').submit(function(e) {
            e.preventDefault();
            $("#loader").show();
            $('.pointSubmit').data('content', 'refer-and-earn/store-points');
            var formData = new FormData(this);
            var dataContent = $(this).data('content');

            $('.earn_points-validation').html('');

            $.ajax({
                type: 'POST',
                url: base_url + dataContent,
                data: formData,
                cache: false,
                contentType: false,
                processData: false,

                success: function(data) {
                    console.log(data);
                    $("#pointSubmit")[0].reset();
                    $("#loader").hide();
                    $("#totalModal").modal('hide');
                    Swal.fire({
                        title: data.title,
                        text: data.message,
                        icon: data.icon,
                        confirmButtonText: "OK"
                    });
                    $('.earned').html(data.point);
                },
                error: function(data) {
                    $("#loader").hide();
                    $('.earned').html(data.point);
                    console.log(data.responseJSON.errors);
                    var earn_points = data.responseJSON.errors.earn_points;

                    $('.earn_points-validation').html(earn_points);
                }
            });
        });

        $('#redeemSubmit').submit(function(e) {
            e.preventDefault();
            $("#loader").show();
            $('.redeemSubmit').data('content', 'refer-and-earn/store-redeem-points');
            var formData = new FormData(this);
            var dataContent = $(this).data('content');

            $('.redeem_points-validation').html('');

            $.ajax({
                type: 'POST',
                url: base_url + dataContent,
                data: formData,
                cache: false,
                contentType: false,
                processData: false,

                success: function(data) {
                    console.log(data);
                    $("#redeemSubmit")[0].reset();
                    $("#loader").hide();
                    $("#pointModal").modal('hide');
                    Swal.fire({
                        title: data.title,
                        text: data.message,
                        icon: data.icon,
                        confirmButtonText: "OK"
                    });
                    $('.redeemed').html(data.point);
                },
                error: function(data) {
                    $("#loader").hide();
                    $('.redeemed').html(data.point);
                    console.log(data.responseJSON.errors);
                    var redeem_points = data.responseJSON.errors.redeem_points;

                    $('.redeem_points-validation').html(redeem_points);
                }
            });
        });
    });


    function acceptRedeem(id, log_id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, accept it!'

        }).then((result) => {
            if (result.isConfirmed) {

                let formData = new FormData();
                formData.append('id', id);
                formData.append('log_id', log_id);
                formData.append('_token', "{{ csrf_token() }}");
                $.ajax({
                    type: 'POST',
                    url: "{{ route('redeem.accept') }}",
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: function(data) {

                        console.log(data.data);
                        $(".earned").text(data.data.points);
                        $(".redeemed").text(data.data.redeemed_points);
                        $('#redeemTable').DataTable().ajax.reload();
                        alertMessage(data.message, 'success');
                    },
                    error: function(data) {

                    }
                });
            }
        })


    }


    function rejectRedeem(id, log_id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, Reject it!'
        }).then((result) => {
            if (result.isConfirmed) {

                let formData = new FormData();
                formData.append('id', id);
                formData.append('log_id', log_id);
                formData.append('_token', "{{ csrf_token() }}");
                $.ajax({
                    type: 'POST',
                    url: "{{ route('redeem.reject') }}",
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: function(data) {
                        $(".earned").text(data.data.points);
                        $(".redeemed").text(data.data.redeemed_points);
                        $('#redeemTable').DataTable().ajax.reload();
                        alertMessage(data.message, 'success');
                    },
                    error: function(data) {

                    }
                });
            }
        })

    }

    function verifyBank(id, status, value) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, Verify it!'
        }).then((result) => {
            if (result.isConfirmed) {
                var status = 2;
                if (value === 'verify') {
                    status = 2;
                } else if (value === 'edit') {
                    status = 1;
                } else {
                    status = 2;
                }
                let formData = new FormData();
                formData.append('id', id);
                formData.append('user_id', {{ $user_id }});
                formData.append('_token', "{{ csrf_token() }}");
                formData.append('status', status);
                $.ajax({
                    type: 'POST',
                    url: "{{ route('verify.bank.account') }}",
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: function(data) {
                        alertMessage(data.message, 'success');
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    },
                    error: function(data) {

                    }
                });
            }
        })
    }

    function statusChange(id, status) {
        $("#loader").show();
        if (status == 1) {
            status = 0;
        } else {
            status = 1;
        }
        $.ajax({
            type: "post",
            data: {
                _token: "{{ csrf_token() }}",
                id: id,
                status: status
            },
            url: "{{ route('refer.statuschange') }}",
            success: function(response) {
                $("#loader").hide();
                $('#referTable').DataTable().ajax.reload();
                alertify.set('notifier', 'position', 'top-right');
                alertify.success(response.message, 1);
            },
            error: function() {
                $("#loader").hide();
                console.log('error');
            }
        })
    }

    $("#walletEditForm").on('submit', function(e) {
        e.preventDefault();
        $("#loader").show();
        var formData = new FormData(this);
        var dataContent = $(this).data('content');
        $('.wallet_point_validation').html('');
        $.ajax({
            type: 'POST',
            url: "{{ route('edit.wallet.point') }}",
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            success: function(data) {
                $('.earned').text(data.data.point)
                $("#walletEditForm")[0].reset();
                $("#loader").hide();
                $("#pointEditModal").modal('hide');
                alertMessage(data.message, 'success');
            },
            error: function(data) {
                $("#loader").hide();
                var redeem_points = data.responseJSON.errors.wallet_point;
                $('.wallet_point_validation').html(redeem_points);
            }
        });
    })
</script>
