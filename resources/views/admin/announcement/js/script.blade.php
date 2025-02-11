<script>
    $(document).ready(function() {
        dataTable();
    });

    $('#users').on('change', function() {
        if ($(this).val() == 'All') {
            $('#users option:not(:selected)').prop('disabled', true).css('opacity', 0.3);
        } else if ($('#users option:selected').length === 0) {
            $('#users option:not(:selected)').prop('disabled', false).css('opacity', '1');
        } else {
            $('#users option[value="All"]').prop('selected', false);
        }
    });

    function AddAccForm(value) {
        $('#users').val('').trigger('change');
        if (value == 1) {
            $(".ann_list").addClass('d-none');
            $(".ann_form").removeClass('d-none');
        } else {

            $(".ann_list").removeClass('d-none');
            $(".ann_form").addClass('d-none');
        }
    }

    function addAnnouncement(e) {
        e.preventDefault();
        $(".error-validation").html('');
        var formData = new FormData($("#accForm")[0]);
        $.ajax({
            type: 'POST',
            url: '{{ route('announcement.add') }}',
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
                    $('#announceTable').DataTable().ajax.reload();
                    $("#accForm")[0].reset();
                    $("#loader").hide();
                    AddAccForm(2);
                    alertMessage(message, 'success');
                    setTimeout(() => {
                        $('#announceTable').DataTable().ajax.reload();
                        // location.reload();
                    }, 3000);

                } else {
                    alertMessage(message, 'warning');
                }
            },
            error: function(data) {
                $("#loader").hide();
                $(".title_validation").html(data.responseJSON.errors.title);
                $(".users_validation").html(data.responseJSON.errors.users);
                $(".description_validation").html(data.responseJSON.errors.description);
            }
        });
    }

    function deleteAcc(id) {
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
                let route = "{{ route('announcement.delete', ':id') }}?_token={{ csrf_token() }}"
                route = route.replace(':id', id);
                $.ajax({
                    type: 'DELETE',
                    url: route,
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
                            $('#announceTable').DataTable().ajax.reload();
                            $("#loader").hide();
                            alertMessage(message, 'success');
                        } else {
                            alertMessage(message, 'warning');
                        }
                    },
                    error: function(data) {
                        $("#loader").hide();
                        console.log(data);
                    }
                });
            }
        })



    }
</script>
