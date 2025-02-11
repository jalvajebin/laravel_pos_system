<script>
    $(document).ready(function() {
        dataTable();
    });

    function categoryAddForm(value) {
        $(".error-validation").html('');
        if (value == 1) {
            $("#id").val('');
            $("#categoryForm")[0].reset();
            $("#categoryModal").modal('show');
            $("#categoryModal .heading").text("Add Category");
        } else if (value == 2) {
            $("#categoryModal").modal('show');
            $("#categoryModal .heading").text("Edit Category");
        } else {
            $("#categoryModal").modal('hide');
        }

    }

    function addCategory(e) {
        e.preventDefault();
        e.stopPropagation();
        $(".error-validation").html('');
        var formData = new FormData($("#categoryForm")[0]);
        $.ajax({
            type: 'POST',
            url: '{{ route('category.add') }}',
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
                    $("#categoryForm")[0].reset();
                    $('#categoryTable').DataTable().ajax.reload();
                    categoryAddForm(3);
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
                $(".description_validation").html(data.responseJSON.errors.description);
                // $(".icon_validation").html(data.responseJSON.errors.icon);

            }
        });

    }

    function editCategory(id) {
        let route = "{{ route('admin.category.getbyid', ':id') }}";
        route = route.replace(':id', id);
        $.ajax({
            type: 'GET',
            url: route,
            success: function(data) {
                $("#id").val(data.id);
                $("#name").val(data.name).trigger('change');
                $("#description").val(data.description).trigger('change');
                categoryAddForm(2);
            },
            error: function(data) {
                if (data.responseJSON?.permissionMessage) {
                    alertMessage(data.responseJSON.permissionMessage, "warning");
                }
            }
        });

    }


    function statusChange(id, status) {
        if (status == 1) {
            status = 0;
        } else {
            status = 1;
        }
        $.ajax({
            type: "post",
            data: {
                id: id,
                status: status,
                _token: "{{ csrf_token() }}"
            },
            url: "{{ route('category.status') }}",
            success: function(response) {
                $('#categoryTable').DataTable().ajax.reload();
                alertify.set('notifier', 'position', 'top-right');
                alertify.success(response.message, 1);
            },
            error: function(data) {
                if (data.responseJSON?.permissionMessage) {
                    alertMessage(data.responseJSON.permissionMessage, "warning");
                }
                $('#categoryTable').DataTable().ajax.reload();
                console.log('error');
            }
        })
    }

    function deleteCategory(id) {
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
                let route = "{{ route('category.delete', ':id') }}?_token={{ csrf_token() }}"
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
                        Swal.fire(
                            'Deleted!',
                            'Your file has been deleted.',
                            'success'
                        )
                        $('#categoryTable').DataTable().ajax.reload();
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
