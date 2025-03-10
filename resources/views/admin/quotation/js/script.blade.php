<script>
    $(document).ready(function() {
        dataTable();

        $("#payment_status").select2({
            dropdownParent: $("#quotationModal")
        });

        $("#customer").select2({
            dropdownParent: $("#quotationModal")
        });


        $('#date').datetimepicker({
            format: 'DD-MM-YYYY',
        });
    });

    function quotationAddForm(value) {
        $(".error-validation").html('');
        if (value == 1) {
            $("#id").val('');
            $("#quotationForm")[0].reset();
            $("#quotationModal").modal('show');
            $("#quotationModal .heading").text("Add Quotation");
            var currentDate = moment().format('DD-MM-YYYY');
            $(".date").val(currentDate);
        } else if (value == 2) {
            $("#quotationModal").modal('show');
            $("#quotationModal .heading").text("Edit Quotation");
        } else {
            $("#quotationModal").modal('hide');
        }

    }

    function quotationSaleAddForm(value) {
        $(".error-validation").html('');
        if (value == 1) {
            $("#quotationSaleModal").modal('show');
            $("#quotationSaleModal .heading").text("Add Sale");
        }  else {
            $("#quotationSaleModal").modal('hide');
        }

    }

    $("#quotationForm #name").on('change input', debounce(function() {
        fetchProduct(this.value);
    }, 300));

    $("#quotationSaleForm #name").on('change input', debounce(function() {
        fetchProduct(this.value);
    }, 300));


    function fetchProduct(searchTerm = '') {
        let route = "{{ route('admin.product.list') }}";
        $.ajax({
            type: 'GET',
            url: route,
            data: {
                search: searchTerm
            },
            success: function(data) {
                $(".product-list").show();
                const products = data.data;
                $(".product-list").empty();
                if (products.length < 1) {
                    $(".product-list").append(`<li>Not found!</li>`);
                }

                products.forEach(product => {
                    $(".product-list").append(
                        `<li onclick="selectProduct(${product.id})">${product.name}</li>`
                    );
                });
            },
            error: function(data) {
                if (data.responseJSON?.permissionMessage) {
                    alertMessage(data.responseJSON.permissionMessage, "warning");
                }
            }
        });
    }


    function selectProduct(product_id) {
        $(".product-list").empty();
        let route = "{{ route('admin.product.render', ':id') }}";
        route = route.replace(":id", product_id);
        $.ajax({
            type: 'GET',
            url: route,
            success: function(data) {
                if (data.success === true) {
                    if (!isProductAlreadyAdded(data.product.id)) {
                        var list = `<tr>
                            <td><span name="product-name[]" style="font-weight: 500;">${data.product.name}</td></span>
                              <td><span style="font-weight: 500;">${data.product.price}</span>
                            <input type="hidden" name="product_price[]" value="${data.product.price}">
                            </td>
                            <td>
                                <input type="number" class="form-control quantity" value="1" name="quantity[]" min="1" max="${data.product.stock}" onchange="calculateTotal()">
                                <input type="hidden" name="product_id[]" value="${data.product.id}">
                            </td>
                            <td style="text-align: center;">
                                <button type="button" onclick="removeProd(event)" class="btn btn-sm btn-soft-danger">
                                    <i class="mdi mdi-delete-outline"></i>
                                </button>
                            </td>
                        </tr>`;
                        $(".noData").hide();
                        $(".productRender").append(list);
                        calculateTotal();
                    } else {
                        Swal.fire(
                            'Warning!',
                            'Product is already added.',
                            'warning'
                        );
                    }
                } else {
                    Swal.fire(
                        'Error!',
                        'Something went wrong!',
                        'error'
                    );
                }
            },
            error: function(data) {
                if (data.responseJSON?.permissionMessage) {
                    alertMessage(data.responseJSON.permissionMessage, "warning");
                }
            }
        });
    }

    function isProductAlreadyAdded(productId) {
        let exists = false;
        $('input[name="product_id[]"]').each(function() {
            if ($(this).val() === productId.toString()) {
                exists = true;
                return false;
            }
        });
        return exists;
    }

    function debounce(fn, delay) {
        let timeoutID;
        return function(...args) {
            clearTimeout(timeoutID);
            timeoutID = setTimeout(() => fn.apply(this, args), delay);
        };
    }

    function removeProd() {
        $(event.target).closest("tr").remove();
        if ($("#productRender tr").length === 1) {
            $(".noData").show();
        }

    }

    function addQuotation(e) {
        e.preventDefault();
        e.stopPropagation();
        $(".error-validation").html('');
        var formData = new FormData($("#quotationForm")[0]);
        formData.append('_token', "{{ csrf_token() }}");
        $.ajax({
            type: 'POST',
            url: '{{ route('admin.quotations.add') }}',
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
                    $("#quotationForm")[0].reset();
                    $('#quotationTable').DataTable().ajax.reload();
                    quotationAddForm(3);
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
                $(".date-validation").html(data.responseJSON.errors.date);
                $(".customer-validation").html(data.responseJSON.errors.customer);
                $(".product_validation").html(data.responseJSON.errors.name);
                $(".status-validation").html(data.responseJSON.errors.payment_status);
                $(".type-validation").html(data.responseJSON.errors.payment_type);
                $(".subtotal-validation").html(data.responseJSON.errors.subtotal);
                $(".shipping-validation ").html(data.responseJSON.errors.shipping);
                $(".grant-validation ").html(data.responseJSON.errors.grandTotal)


            }
        });
    }

    function addQuatationSale(e) {
        e.preventDefault();
        e.stopPropagation();
        $(".error-validation").html('');
        var formData = new FormData($("#quotationSaleForm")[0]);
        formData.append('_token', "{{ csrf_token() }}");
        $.ajax({
            type: 'POST',
            url: '{{ route('admin.quotation-sales.add') }}',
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
                    $("#quotationSaleForm")[0].reset();
                    $('#quotationTable').DataTable().ajax.reload();
                    quotationSaleAddForm(3);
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
                $(".date-validation").html(data.responseJSON.errors.date);
                $(".customer-validation").html(data.responseJSON.errors.customer);
                $(".product_validation").html(data.responseJSON.errors.name);
                $(".status-validation").html(data.responseJSON.errors.payment_status);
                $(".type-validation").html(data.responseJSON.errors.payment_type);
                $(".subtotal-validation").html(data.responseJSON.errors.subtotal);
                $(".shipping-validation ").html(data.responseJSON.errors.shipping);
                $(".grant-validation ").html(data.responseJSON.errors.grandTotal)


            }
        });

    }


    function calculateTotal() {
        let products = [];
        let shipping = parseFloat($("#shipping").val()) || 0;
        let totalAmount = 0;

        $("#productRender tr").each(function() {
            let price = parseFloat($(this).find("input[name='product_price[]']").val()) || 0;
            let quantity = parseInt($(this).find("input[name='quantity[]']").val()) || 0;

            totalAmount += price * quantity;
        });

        $("#subtotal").val(totalAmount.toFixed(2));
        $("#grandTotal").val((totalAmount + shipping).toFixed(2));

    }

    function updateTotal() {
        let shipping = parseFloat($("#shipping").val()) || 0;
        let newTotal = 0;

        $("#productRender tr").each(function() {
            let price = parseFloat($(this).find("input[name='product_price[]']").val()) || 0;
            let quantity = parseFloat($(this).find("input[name='quantity[]']").val()) || 0;

            newTotal += price * quantity;
        });

        $("#subtotal").val(newTotal.toFixed(2));
        $("#grandTotal").val((newTotal + shipping).toFixed(2));
    }

    function editQuotation(id) {
        let route = "{{ route('admin.quotations.getbyid', ':id') }}";
        route = route.replace(':id', id);
        var formData = new FormData($("#quotationForm")[0]);
        $.ajax({
            type: 'GET',
            url: route,
            success: function(data) {
                console.log(data);
                $(".id").val(data.id);
                var date = moment(data.date).format('DD-MM-YYYY');
                $(".date").val(date);
                $(".customer option").prop("selected", false);
                $(".customer option[value='" + data.customer_id + "']").prop("selected",
                    true);
                $(".customer").trigger("change");
                $(".payment_status").val(data.payment_status).trigger('change');
                $(".payment_type").val(data.payment_type).trigger('change');
                $(".shipping").val(data.shipping).trigger('change');
                $(".subtotal").val(data.sub_total).trigger('change');
                let subtotal = parseFloat(data.sub_total) || 0;
                let shipping = parseFloat(data.shipping) || 0;
                let grandTotal = subtotal + shipping;
                $(".grandTotal").val(grandTotal).trigger('change');

                $(".productRender").empty();

                data.quotation_products.forEach(product => {
                    var list = `<tr>
                        <td><span name="product-name[]" style="font-weight: 500;">${product.product.name}</span></td>
                        <td><span style="font-weight: 500;">${product.product.price}</span>
                            <input type="hidden" name="product_price[]" id="product_price" value="${product.product.price}">
                        </td>
                        <td>
                            <input type="number" class="form-control quantity" value="${product.quantity}" name="quantity[]" min="1" max="${product.product.stock}"  oninput="updateTotal();">
                            <input type="hidden" name="stock[]" value="${product.product.stock}">
                            <input type="hidden" name="product_id[]" value="${product.product_id}">
                        </td>
                        <td style="text-align: center;">
                            <button type="button" onclick="removeProd(event); calculateTotal();" class="btn btn-sm btn-soft-danger">
                                <i class="mdi mdi-delete-outline"></i>
                            </button>
                        </td>
                    </tr>`;
                    $(".productRender").append(list);
                    updateTotal();
                });
                quotationAddForm(2);
            },
            error: function(data) {
                if (data.responseJSON?.permissionMessage) {
                    alertMessage(data.responseJSON.permissionMessage, "warning");
                }
            }
        });

    }



    function quotationSale(id) {
        let route = "{{ route('admin.quotation-sales.getbyid', ':id') }}";
        route = route.replace(':id', id);
        var formData = new FormData($("#quotationSaleForm")[0]);
        $.ajax({
            type: 'GET',
            url: route,
            success: function(data) {
                $(".id").val(data.id);
                var date = moment(data.date).format('DD-MM-YYYY');
                $(".date").val(date);
                $(".customer option").prop("selected", false);
                $(".customer option[value='" + data.customer_id + "']").prop("selected",
                    true);
                $(".customer").trigger("change");
                $(".payment_status").val(data.payment_status).trigger('change');
                $(".payment_type").val(data.payment_type).trigger('change');
                $(".shipping").val(data.shipping).trigger('change');
                $(".subtotal").val(data.subtotal).trigger('change');
                let subtotal = parseFloat(data.sub_total) || 0;
                let shipping = parseFloat(data.shipping) || 0;
                let grandTotal = subtotal + shipping;
                $(".grandTotal").val(grandTotal).trigger('change');

                $(".productRender").empty();

                data.quotation_products.forEach(product => {
                    var list = `<tr>
                        <td><span name="product-name[]" style="font-weight: 500;">${product.product.name}</span></td>
                        <td><span style="font-weight: 500;">${product.product.price}</span>
                            <input type="hidden" name="product_price[]" id="product_price" value="${product.product.price}">
                        </td>
                        <td>
                            <input type="number" class="form-control quantity" value="${product.quantity}" name="quantity[]" min="1" max="${product.product.stock}"  oninput="updateTotal()">
                            <input type="hidden" name="stock[]" value="${product.product.stock}">
                            <input type="hidden" name="product_id[]" value="${product.product_id}">
                        </td>
                        <td style="text-align: center;">
                            <button type="button" onclick="removeProd(event); calculateTotal();" class="btn btn-sm btn-soft-danger">
                                <i class="mdi mdi-delete-outline"></i>
                            </button>
                        </td>
                    </tr>`;
                    $(".productRender").append(list);
                    updateTotal();
                });
                quotationSaleAddForm(1);
            },
            error: function(data) {
                if (data.responseJSON?.permissionMessage) {
                    alertMessage(data.responseJSON.permissionMessage, "warning");
                }
            }
        });

    }



    function deleteQuotation(id) {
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
                let route = "{{ route('admin.quotations.delete', ':id') }}?_token={{ csrf_token() }}"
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
                        $('#quotationTable').DataTable().ajax.reload();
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
