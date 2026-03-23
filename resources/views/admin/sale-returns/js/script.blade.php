<script>
    $(document).ready(function() {
        dataTable();

        $("#payment_status").select2({
            dropdownParent: $("#saleReturnModal")
        });

        $("#customer").select2({
            dropdownParent: $("#saleReturnModal")
        });

        $('#date').datetimepicker({
            format: 'DD-MM-YYYY',
        });
    });

    function saleReturnAddForm(value) {
        $(".error-validation").html('');
        if (value == 1) {
            $("#id").val('');
            $("#saleReturnForm")[0].reset();
            $("#saleReturnModal").modal('show');
            $("#saleReturnModal .heading").text("Add Sale Return");
            var currentDate = moment().format('DD-MM-YYYY'); 
            $(".date").val(currentDate);
        } else if (value == 2) {
            $("#saleReturnModal").modal('show');
            $("#saleReturnModal .heading").text("Edit Sale Return");
        } else {
            $("#saleReturnModal").modal('hide');
        }

    }

    $("#saleReturnForm #name").on('change input', debounce(function() {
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
                                <input type="number" class="form-control quantity" value="1" name="quantity[]" min="1" max="${data.product.stock}" oninput="calculateTotal()">
                                <input type="hidden" name="product_id[]" value="${data.product.id}">
                            </td>
                            <td style="text-align: center;">
                                <button type="button" onclick="removeProd(event)" class="btn btn-sm btn-soft-danger">
                                    <i class="mdi mdi-delete-outline"></i>
                                </button>
                            </td>
                        </tr>`;
                        $(".noData").hide();
                        $("#productRender").append(list);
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

    function addSaleReturn(e) {
        e.preventDefault();
        e.stopPropagation();
        $(".error-validation").html('');
        var formData = new FormData($("#saleReturnForm")[0]);
        formData.append('_token', "{{ csrf_token() }}");
        $.ajax({
            type: 'POST',
            url: '{{ route('admin.sale-returns.add') }}',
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
                    console.log(data);
                    $("#saleReturnForm")[0].reset();
                    $('#saleReturnTable').DataTable().ajax.reload();
                    saleReturnAddForm(3);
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
                $(".refund-validation").html(data.responseJSON.errors.refund);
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

            console.log("price", price);
            console.log("quantity", quantity);


            totalAmount += price * quantity;
        });

        $("#refund").val(totalAmount.toFixed(2));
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

        $("#refund").val(newTotal.toFixed(2));
        $("#grandTotal").val((newTotal + shipping).toFixed(2));
    }

    function editSaleReturn(id) {
        let route = "{{ route('admin.sale-returns.getbyid', ':id') }}";
        route = route.replace(':id', id);
        let grandTotal = refund + shipping;
        var formData = new FormData($("#saleForm")[0]);
        formData.append('grandTotal', grandTotal);
        $.ajax({
            type: 'GET',
            url: route,
            success: function(data) {
                $(".id").val(data.id);
                var date = moment(data.date).format('DD-MM-YYYY'); 
                $(".date").val(date);    
                // $(".date").val(data.date).trigger('change');
                $(".customer option").prop("selected", false);
                $(".customer option[value='" + data.customer_id + "']").prop("selected",
                    true);
                $(".customer").trigger("change");
                $(".payment_status").val(data.payment_status).trigger('change');
                $(".payment_type").val(data.payment_type).trigger('change');
                $(".shipping").val(data.shipping).trigger('change');
                $(".refund").val(data.refund).trigger('change');
                let refund = parseFloat(data.refund) || 0;
                let shipping = parseFloat(data.shipping) || 0;
                let grandTotal = refund + shipping;
                $(".grandTotal").val(grandTotal).trigger('change');
                $(".reason").val(data.reason).trigger('change');


                $("#productRender").empty();

                data.sale_return_products.forEach(product => {
                    var list = `<tr>
                        <td><span name="product-name[]" style="font-weight: 500;">${product.product.name}</span></td>
                        <td><span style="font-weight: 500;">${product.product.price}</span>
                            <input type="hidden" name="product_price[]" id="product_price" value="${product.product.price}">
                        </td>
                        <td>
                            <input type="number" class="form-control quantity" value="${product.quantity}" name="quantity[]" min="1" max="${product.product.stock}"  onchange="updateTotal()">
                            <input type="hidden" name="product_id[]" value="${product.product_id}">
                        </td>
                        <td style="text-align: center;">
                            <button type="button" onclick="removeProd(event); calculateTotal();" class="btn btn-sm btn-soft-danger">
                                <i class="mdi mdi-delete-outline"></i>
                            </button>
                        </td>
                    </tr>`;
                    $("#productRender").append(list);
                    updateTotal();
                });
                saleReturnAddForm(2);
            },
            error: function(data) {
                if (data.responseJSON?.permissionMessage) {
                    alertMessage(data.responseJSON.permissionMessage, "warning");
                }
            }
        });

    }

    // function checkStock(input) {
    //     let maxStock = parseInt(input.max);
    //     let currentValue = parseInt(input.value);
    //     console.log(maxStock, currentValue);

    //     if (currentValue < maxStock) {
    //         Swal.fire(
    //             'Warning!',
    //             'You have reached the maximum stock limit of products',
    //             'warning'
    //         );
    //     }
    //     updateTotal();
    // }

    function deleteSaleReturn(id) {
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
                let route = "{{ route('admin.sale-returns.delete', ':id') }}?_token={{ csrf_token() }}"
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
                        $('#saleReturnTable').DataTable().ajax.reload();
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
