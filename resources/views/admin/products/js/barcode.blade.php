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
        const product_id = $("#barcodeModal #product_id").val();
        const show_product = document.getElementById('showProduct').checked;
        const show_price = document.getElementById('showPrice').checked;
        let route = "{{ route('get.barcodedata', ':id') }}";
        route = route.replace(':id', product_id);
        const quantity = $("#barcodeModal #quantity").val();

        $.ajax({
            type: 'GET',
            url: route,
            data: {
                count: quantity,
                show_price: show_price === true ? 1 : 0,
                show_product: show_product === true ? 1 : 0,
            },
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
                $("#productRender").html(data.view);
            },
            error: function(data) {
                if (data.responseJSON?.permissionMessage) {
                    alertMessage(data.responseJSON.permissionMessage, "warning");
                }
            }
        });
    }

    function debounce(fn, delay) {
        let timeoutID;
        return function(...args) {
            clearTimeout(timeoutID);
            timeoutID = setTimeout(() => fn.apply(this, args), delay);
        };
    }
</script>
