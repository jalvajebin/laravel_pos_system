<script>
    const unitModal = $("#unitModal");
    const unitForm = document.getElementById('unitForm');
    $(document).ready(function() {
        dataTable();
    });

    function unitAddForm(value) {
        $(".error-validation").html('');
        if (value == 1) {
            $("#unitButton").text("Add");
            $("#unitModal .heading").html("Create Unit");
            $("#id").val('');
            unitForm.reset();
            unitModal.modal('show');
        } else if (value == 2) {
            $("#unitModal .heading").html("Update Unit");
            $("#unitButton").text("Update");
            unitModal.modal('show');
        } else {
            unitForm.reset();
            unitModal.modal('hide');
        }
    }

    function createUnit(e) {
        e.preventDefault();
        e.stopPropagation();
        $(".error-validation").html('');
        var formData = new FormData(unitForm);
        $.ajax({
            type: 'POST',
            url: '{{ route('admin.units.add') }}',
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
                    unitAddForm(3);
                    $('#unitTable').DataTable().ajax.reload();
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
                $(".short_validation").html(data.responseJSON.errors.short_name);
                // $(".icon_validation").html(data.responseJSON.errors.icon);

            }
        });

    }

    function editUnit(id) {
        let route = "{{ route('admin.units.getbyid', ':id') }}";
        route = route.replace(':id', id);
        $.ajax({
            type: 'GET',
            url: route,
            success: function(data) {
                $("#id").val(data.id);
                $("#name").val(data.name).trigger('change');
                $("#short_name").val(data.short_name).trigger('change');
                unitAddForm(2);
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
            url: "{{ route('admin.units.status') }}",
            success: function(response) {
                $('#unitTable').DataTable().ajax.reload();
                alertify.set('notifier', 'position', 'top-right');
                alertify.success(response.message, 1);
            },
            error: function(data) {
                if (data.responseJSON?.permissionMessage) {
                    alertMessage(data.responseJSON.permissionMessage, "warning");
                }
                $('#unitTable').DataTable().ajax.reload();
                console.log('error');
            }
        })
    }

    function deleteUnit(id) {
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
                let route = "{{ route('admin.units.delete', ':id') }}?_token={{ csrf_token() }}"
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
                        $('#unitTable').DataTable().ajax.reload();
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
