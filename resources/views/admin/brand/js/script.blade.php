<script>
    const brandModal = $('#brandModal');
    const brandForm = document.getElementById('brandForm');

    $(document).ready(function() {
        dataTable();
    });

    function brandAddForm(value) {
        $(".error-validation").html('');
        if (value == 1) {
            $(".img-thumbnail1").attr('src', "{{ asset('/assets/images/flags/emty.png') }}");
            $("#brandButton").text("Add");
            $(".heading").text("Add Brand");
            brandForm.reset();
            brandModal.modal('show');
        } else if (value == 2) {
            $(".heading").text("Update Brand");
            $("#brandButton").text("Update");
            brandModal.modal('show');
        } else {
            brandForm.reset();
            brandModal.modal('hide');
        }
    }

    $("#uploadFile1").on('change', function() {
        $(".banner_validation").html('');
        let reader = new FileReader();
        reader.onload = (e) => {

            $('.img-thumbnail1').attr('src', e.target.result);
        }
        reader.readAsDataURL(this.files[0]);
    });

    function addBrand(e) {
        e.preventDefault();
        e.stopPropagation();
        e.preventDefault();
        e.stopPropagation();
        $(".error-validation").html('');
        var formData = new FormData($("#brandForm")[0]);
        $.ajax({
            type: 'POST',
            url: '{{ route('admin.brand.add') }}',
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
                var message = data.message;
                if (data.success == true) {
                    $('#brandTable').DataTable().ajax.reload();
                    brandAddForm(3);
                    alertMessage(message, 'success');
                } else {
                    alertMessage(message, 'warning');
                }
            },
            error: function(data) {
                $("#loader").hide();
                if (data.responseJSON?.permissionMessage) {
                    alertMessage(data.responseJSON.permissionMessage, "warning");
                }
                $(".name_validation").html(data.responseJSON.errors.name);
                $(".icon_validation").html(data.responseJSON.errors.icon);
            }
        });

    }

    function editBrand(id) {
        let route = "{{ route('admin.brand.getbyid', ':id') }}";
        route = route.replace(':id', id);
        $.ajax({
            type: 'GET',
            url: route,
            success: function(data) {
                $("#id").val(data.id);
                $("#name").val(data.name).trigger('change');
                $(".img-thumbnail1").attr('src', data.icon?.url);
                brandAddForm(2);
            },
            error: function(data) {
                if (data.responseJSON?.permissionMessage) {
                    alertMessage(data.responseJSON.permissionMessage, "warning");
                }
            }
        });

    }


    function statusChange(id, status) {
        $.ajax({
            type: "post",
            data: {
                id: id,
                status: status,
                _token: "{{ csrf_token() }}"
            },
            url: "{{ route('admin.brand.status') }}",
            success: function(response) {
                $('#brandTable').DataTable().ajax.reload();
                alertify.set('notifier', 'position', 'top-right');
                alertify.success(response.message, 1);
            },
            error: function(data) {
                if (data.responseJSON?.permissionMessage) {
                    alertMessage(data.responseJSON.permissionMessage, "warning");
                }
                $('#brandTable').DataTable().ajax.reload();
                console.log('error');
            }
        })
    }

    function deleteBrand(id) {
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
                let route = "{{ route('admin.brand.delete', ':id') }}?_token={{ csrf_token() }}"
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
                        let message = data.message;
                        $("#loader").hide();
                        $('#brandTable').DataTable().ajax.reload();
                        alertMessage(message, 'success');
                    },
                    error: function(data) {
                        $("#loader").hide();
                        if (data.responseJSON?.permissionMessage) {
                            alertMessage(data.responseJSON.permissionMessage, "warning");
                        }
                    }
                });
            }
        })
    }
</script>
