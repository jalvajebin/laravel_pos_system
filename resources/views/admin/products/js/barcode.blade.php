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
                // Create a new window
                let printWindow = window.open('');
                // Write the barcode content to the new window
                printWindow.document.write(data);
                printWindow.document.close();

                // Wait for the window to load and then print
                printWindow.onload = function() {
                    printWindow.print();
                };

                // $("#barcodeModal").modal('show');
            },
            error: function(data) {
                if (data.responseJSON?.permissionMessage) {
                    alertMessage(data.responseJSON.permissionMessage, "warning");
                }
            }
        });
    }
</script>
