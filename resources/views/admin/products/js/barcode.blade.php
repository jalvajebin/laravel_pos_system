<script>
    function barcodeForm(e, product_id) {
        e.preventDefault();
        e.stopPropagation();
        // let url = "{{ route('get.barcodedata', ':product_id') }}";
        // url = url.replace(":product_id", product_id)

        // $("#barcodeModal #printUrl").attr('href', url);
        $("#barcodeModal #product_id").val(product_id);
        $("#barcodeModal").modal('show');
    }

    function generateBarcode(e) {
        e.preventDefault();
        e.stopPropagation();
        if ($("#productRender tr").length === 1) {
            Swal.fire(
                'Something Went Wrong!',
                'No product added to list.',
                'error'
            )
            return;
        }
        var formData = new FormData($("#printForm")[0]);
        formData.append('_token', "{{ csrf_token() }}");
        $.ajax({
            type: 'post',
            url: "{{ route('get.barcodedata') }}",
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            success: function(data) {
                let printWindow = window.open('');
                printWindow.document.write(data);
                printWindow.document.close();
                printWindow.onload = function() {
                    printWindow.print();
                };
            },
            error: function(data) {
                if (data.responseJSON?.permissionMessage) {
                    alertMessage(data.responseJSON.permissionMessage, "warning");
                }
            }
        });
    }

    $("#printForm #name").on('change input', debounce(function() {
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
                        `<li onclick="selectProduct(${product.id})">${product.name}</li>`);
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
                            <td>
                                <input type="text" class="form-control quantity" value="10" name="quantity[]">
                                <input type="hidden" name="id[]" value="${data.product.id}">
                            </td>
                            <td style="text-align: center;">
                                <button type="button" onclick="removeProd(event)" class="btn btn-sm btn-soft-danger">
                                    <i class="mdi mdi-delete-outline"></i>
                                </button>
                            </td>
                        </tr>`;
                        $(".noData").hide();
                        $("#productRender").append(list);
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
        $('input[name="id[]"]').each(function() {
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
</script>
