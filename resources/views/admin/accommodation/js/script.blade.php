<script>
    $(document).ready(function() {
        dataTable();
    });


    function addAccommodationForm(value) {
        if (value == 1) {
            i = 1;
            $("#accoForm")[0].reset();
            $("#accoButton").text("Add Accommodation");
            $(".heading").text("Add Accommodation");
            $('.error-validation').html('');
            $("#id").val('');
            $("#accoType #secondTr").remove();
            $("#firstTr").show();
            $("#accoModal").modal('show');
        } else if (value == 2) {
            $("#accoButton").text("Update Accommodation");
            $(".heading").text("Update Accommodation");
            $("#accoModal").modal('show');
        } else {
            $("#id").val('');
            $("#accoModal").modal('hide');
        }
    }

    function cancel() {
        $("#accoType #secondTr").empty();
    }

    var rowCount = $('#accoType tr').length;
    var i = 1;
    var edit = 0;

    function addAccType() {
        let html = `<tr id="secondTr" class="secondTr">
                        <td>
                            <input id="type" name="acco[${i}][type]" type="text" class="form-control" placeholder="Enter Room Type">
                            <span class="type_validation error-validation" style="color: red;"></span>
                        </td>
                        <td>
                            <input id="name" name="acco[${i}][duration]" type="text" class="form-control" placeholder="Enter Duration ">
                            <span class="duration_validation error-validation" style="color: red;"></span>
                        </td>
                        <td>
                            <input id="name" name="acco[${i}][fee]" type="text" class="form-control numberValidation" placeholder="Enter Fee">
                            <span class="fee_validation error-validation" style="color: red;"></span>
                        </td>
                        <td>
                            <button type="button" class="btn btn-danger" id="removeRow" onclick="removeAccRow(this)">remove</button>
                        </td>
                    </tr>`;

        $("#accoType tbody").append(html);
        i++;
    }

    function removeAccRow(button) {
        var count = $('#accoType tr').length;

        console.log(count);
        if (count > 3) {
            var tr = button.closest('tr');
            tr.remove();
        }
    }

    function addAccommodation(e) { //add university
        $(".error-validation").html('');
        e.preventDefault();
        var formData = new FormData($("#accoForm")[0]);
        $.ajax({
            type: 'POST',
            url: '{{ route('accommodation.add') }}',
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
                    $('#accoTable').DataTable().ajax.reload();
                    $("#accoForm")[0].reset();
                    $("#loader").hide();
                    alertMessage(message, 'success');
                    addAccommodationForm(3);
                } else {
                    alertMessage(message, 'warning');
                }
            },
            error: function(data) {
                console.log(data);
                $("#loader").hide();

                if (data.responseJSON.type != undefined) {
                    $(".type_validation").html(data.responseJSON.type);
                }
                $(".university_validation").html(data.responseJSON.message.university_id);
                $(".name_validation").html(data.responseJSON.message.name);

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
            url: "{{ route('accommodation.status') }}",
            success: function(response) {
                $('#accoTable').DataTable().ajax.reload();
                alertify.set('notifier', 'position', 'top-right');
                alertify.success(response.message,1);
            },
            error: function() {
                $('#universityTable').DataTable().ajax.reload();
                console.log('error');
            }
        })
    }


    function editAcc(id) {
        var rowCountById = $('#accoType tbody tr').length;
        let route = "{{ route('accommodation.getbyid', ':id') }}";
        route = route.replace(':id', id);
        $.ajax({
            type: 'GET',
            url: route,
            success: function(data) {
                $("#accoType #secondTr").empty();
                addAccommodationForm(2);
                $("#firstTr").hide();
                $(".firstTr").hide();
                $("#id").val(data.id);
                $("#name").val(data.name);
                $("#university_id").val(data.university_id).trigger('change');

                // const type = JSON.parse(data.type);

                // console.log(type);
                $.each(data.type, function(index, value) {
                    
                    var button =
                       `<button type="button" class="btn btn-danger" id="removeRow" onclick="removeAccRow(this)">Remove</button>`;
               
                    let html = `<tr id="secondTr">
                        <td>
                            <input id="type" name="acco[${index}][type]" type="text" class="form-control" value="${value.type}" placeholder="Enter Room Type">
                            <span class="type_validation error-validation" style="color: red;"></span>
                        </td>
                        <td>
                            <input id="name" name="acco[${index}][duration]" type="text" value="${value.duration}" class="form-control" placeholder="Enter Duration ">
                            <span class="duration_validation error-validation" style="color: red;"></span>
                        </td>
                        <td>
                            <input id="name" name="acco[${index}][fee]" type="text" class="form-control numberValidation"  value="${value.fee}" placeholder="Enter Fee">
                            <span class="fee_validation error-validation" style="color: red;"></span>
                        </td>
                        <td>
                            ${button}
                        </td>
                    </tr>`;

                    $("#accoType").append(html);
                });

            },
            error: function(data) {}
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
                let route = "{{ route('accommodation.delete', ':id') }}?_token={{ csrf_token() }}"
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
                        $("#loader").hide();
                        Swal.fire(
                            'Deleted!',
                            'Your file has been deleted.',
                            'success'
                        )
                        $('#accoTable').DataTable().ajax.reload();
                        alertMessage(message, 'success');
                    },
                    error: function(data) {
                        $("#loader").hide();
                    }
                });
            }
        })
    }
</script>
