<script>
    $(document).ready(function() {
        dataTable();
    });

    $("#bannerImage").on('change', function() {
        $(".logo_validation").html('');
        let reader = new FileReader();
        reader.onload = (e) => {

            $('.img-thumbnail').attr('src', e.target.result);
        }
        reader.readAsDataURL(this.files[0]);
    });

    function addBannerForm() {
        $("#bannerButton").text("Add Banner");
        $(".banner_heading").text("Add Banner");
        $('.error-validation').html('');
        $(".img-thumbnail").attr('src', "{{ asset('assets/images/flags/emty.png') }}");
        $("#bannerModal").modal('show');
    }

    function addBanner(e) {
        e.preventDefault();
        $(".error-validation").html('');
        var formData = new FormData($("#bannerForm")[0]);
        $.ajax({
            type: 'POST',
            url: '{{ route('app.banner.add') }}',
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            beforeSend: function() {
                $("#loader").show();
            },
            complete: function() {
                $("#loader").hide();
            },
            success: function(data) {
                $("#loader").hide();
                bannerResult();
                if (data.success == true) {
                    var message = data.message;
                    $('#bannerTable').DataTable().ajax.reload();
                    $("#bannerForm")[0].reset();
                    $("#bannerModal").modal("hide");
                    $("#loader").hide();
                    alertMessage(message, 'success');
                } else {
                    alertMessage(message, 'warning');
                }
            },
            error: function(data) {
                $("#loader").hide();
                $(".logo_validation").html(data.responseJSON.errors.banner);
            }
        });
    }


    // function statusChange(id, status) {
    //     if (status == 1) {
    //         status = 0;
    //     } else {
    //         status = 1;
    //     }
    //     $.ajax({
    //         type: "post",
    //         data: {
    //             id: id,
    //             status: status,
    //             _token: "{{ csrf_token() }}"
    //         },
    //         url: "{{ route('banner.status') }}",
    //         success: function(response) {
    //             $('#bannerTable').DataTable().ajax.reload();
    //             alertify.set('notifier', 'position', 'top-right');
    //             alertify.success(response.message);
    //         },
    //         error: function() {
    //             $('#bannerTable').DataTable().ajax.reload();
    //             console.log('error');
    //         }
    //     })
    // }

    function editBanner(id) {
        $("#bannerButton").text("Update Banner");
        $(".banner_heading").text("Update Banner");
        let route = "{{ route('app.banner.get', ':id') }}";
        route = route.replace(':id', id);
        $.ajax({
            type: 'GET',
            url: route,
            success: function(data) {

                $("#id").val(data.id);
                $(".img-thumbnail").attr('src', data.banner.url);
                $("#bannerModal").modal('show');
            },
            error: function(data) {}
        });
    }

    function deleteBanner(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                let route = "{{ route('banner.delete', ':id') }}?_token={{ csrf_token() }}"
                route = route.replace(':id', id);
                formData = new FormData();
                formData.append('_token', "{{ csrf_token() }}");
                formData.append('id', id);
                $.ajax({
                    type: 'DELETE',
                    url: route,
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $("#loader").show();
                    },
                    complete: function() {
                        $("#loader").hide();
                    },
                    success: function(data) {
                        bannerResult()
                        $("#loader").hide();
                        $('#bannerTable').DataTable().ajax.reload();
                        // alertMessage(message, 'success');
                        Swal.fire(
                            'Deleted!',
                            'Your file has been deleted.',
                            'success'
                        )
                    },
                    error: function(data) {
                        $("#loader").hide();
                    }
                });
            }
        })
    }

    function bannerResult() {
        $.ajax({

            type: 'get',
            url: base_url + 'app-banner',
            data: {},
            success: function(result) {
                $('.banner-result').html(result.html);

            },
            error: function() {

            }
        });
    }
    $(document).on('click', '.status', function() {
        // alert("hiiiii");
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var id = $(this).val();

        $.ajax({
            type: "post",
            data: {
                id: id
            },
            url: "{{ route('banner.status') }}",
            success: function(response) {
            console.log(response);
                alertify.set('notifier', 'position', 'top-right');
                alertify.success(response.message);

            },
            error: function() {
                console.log('error');
            }
        })
    })
</script>
