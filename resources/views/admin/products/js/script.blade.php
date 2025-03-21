<script>
    $(document).ready(function() {
        dataTable();
    });

    function clearValues() {
        $("#id").val('');
        $("#category").val(null).trigger('change');
        $("#unit").val(null).trigger('change');
    }

    function productAddForm(value) {
        $(".error-validation").html('');
        const pro_heading = document.querySelector('.university_heading');
        const heading_row = document.querySelector('.heading_row');
        const proForm = document.getElementById('productForm');
        if (value == 1) {
            clearValues()
            $(".img-thumbnail1").attr('src', "{{ asset('/assets/images/flags/emty.png') }}");
            proForm.reset();
            $("#proButton").text("Add Product");
            heading_row.style.display = "none";
            pro_heading.innerText = "Add Product";
            $(".product_list").hide();
            $(".product_form").show();
        } else if (value == 2) {
            $("#proButton").text("Update Product");
            pro_heading.innerText = "Update Product";
            heading_row.style.display = "none";
            $(".product_list").hide();
            $(".product_form").show();
        } else {
            proForm.reset();
            heading_row.style.display = "block";
            $(".product_form").hide();
            $(".product_list").show();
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


    function addProduct(e) {
        e.preventDefault();
        e.stopPropagation();
        $(".error-validation").html('');
        var formData = new FormData($("#productForm")[0]);
        $.ajax({
            type: 'POST',
            url: '{{ route('admin.product.add') }}',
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
                    productAddForm(3);
                    $('#productTable').DataTable().ajax.reload();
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
                $(".price_validation").html(data.responseJSON.errors.price);
                $(".offer_validation").html(data.responseJSON.errors.offer_price);
                $(".unit_validation").html(data.responseJSON.errors.unit);
                $(".category_validation").html(data.responseJSON.errors.category);
                $(".description_validation").html(data.responseJSON.errors.description);
                $(".stock_validation").html(data.responseJSON.errors.stock);
                $(".image_validation").html(data.responseJSON.errors.product_image);
                // $(".icon_validation").html(data.responseJSON.errors.icon);

            }
        });
    }

    function editProduct(id) {
        let route = "{{ route('admin.product.getbyid', ':id') }}";
        route = route.replace(':id', id);
        $.ajax({
            type: 'GET',
            url: route,
            success: function(data) {
                $("#id").val(data.id);
                $("#code").val(data.code);
                $("#name").val(data.name).trigger('change');
                $("#category").val(data.category_id).trigger('change');
                $("#unit").val(data.unit_id).trigger('change');
                $("#price").val(data.price);
                $("#offer_price").val(data.offer_price);
                $("#stock").val(data.stock);
                $("#description").val(data.description).trigger('change');
                productAddForm(2);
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
            url: "{{ route('admin.product.status') }}",
            success: function(response) {
                $('#productTable').DataTable().ajax.reload();
                alertify.set('notifier', 'position', 'top-right');
                alertify.success(response.message, 1);
            },
            error: function(data) {
                if (data.responseJSON?.permissionMessage) {
                    alertMessage(data.responseJSON.permissionMessage, "warning");
                }
                $('#productTable').DataTable().ajax.reload();
                console.log('error');
            }
        })
    }

    function deleteProduct(id) {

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
                let route = "{{ route('admin.product.delete', ':id') }}?_token={{ csrf_token() }}"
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
                        $('#productTable').DataTable().ajax.reload();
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
