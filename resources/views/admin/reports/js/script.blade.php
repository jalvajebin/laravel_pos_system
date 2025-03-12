<script>
    $(document).ready(function() {
        dataTable();
        dataTable1();
        dataTable2();
        dataTable3();

        $('#exportSalesBtn').click(function(e) {
            e.preventDefault();

            var paymentStatus = $('#paymentStatusFilter').val();
            var format = $('#export').val();
          
            window.location.href = "{{ route('sales.export') }}?payment_status=" + paymentStatus + "&format=" + format;
        });

        $('#exportSalesReturnBtn').click(function(e) {
            e.preventDefault();

            var paymentStatus = $('#paymentFilter').val();
            var format = $('#exportSaleReturn').val();

            window.location.href = "{{ route('sale-return.export') }}?payment_status=" + paymentStatus + "&format=" + format;
        });

        $('#exportPurchaseBtn').click(function(e) {
            e.preventDefault();

            var paymentStatus = $('#purchaseFilter').val();
            var format = $('#exportPurchase').val();

            window.location.href = "{{ route('purchase.export') }}?payment_status=" + paymentStatus + "&format=" + format;
        });

        $('#exportPurchaseReturnBtn').click(function(e) {
            e.preventDefault();

            var paymentStatus = $('#purchaseReturnFilter').val();
            var format = $('#exportPurchaseReturn').val();


            window.location.href = "{{ route('purchase-return.export') }}?payment_status=" + paymentStatus + "&format=" + format ;
        });


        $('#paymentStatusFilter').change(function() {
            $('#saleTable').DataTable().ajax.reload();
        });

        $('#paymentFilter').change(function() {
            $('#saleReturnTable').DataTable().ajax.reload();
        });

        $('#paymentStatusPurchaseFilter').change(function() {
            $('#purchaseTable').DataTable().ajax.reload();
        });

        $('#purchaseReturnFilter').change(function() {
            $('#purchaseReturnTable').DataTable().ajax.reload();
        });
    });

    function saleAddForm(value) {
        $(".error-validation").html('');
        if (value == 1) {
            $("#id").val('');
            $("#saleForm")[0].reset();
            $("#saleModal").modal('show');
            $("#saleModal .heading").text("Export Sale");
            var currentDate = moment().format('DD-MM-YYYY');
            $(".date").val(currentDate);
        } else {
            $("#saleModal").modal('hide');
        }

    }

    function saleReturnAddForm(value) {
        $(".error-validation").html('');
        if (value == 1) {
            $("#id").val('');
            $("#saleReturnForm")[0].reset();
            $("#saleReturnModal").modal('show');
            $("#saleReturnModal .heading").text("Export Sale Return");
            var currentDate = moment().format('DD-MM-YYYY');
            $(".date").val(currentDate);
        } else {
            $("#saleReturnModal").modal('hide');
        }

    }

    function purchaseForm(value) {
        $(".error-validation").html('');
        if (value == 1) {
            $("#id").val('');
            $("#purchaseForm")[0].reset();
            $("#purchaseModal").modal('show');
            $("#purchaseModal .heading").text("Export Purchase");
            var currentDate = moment().format('DD-MM-YYYY');
            $(".date").val(currentDate);
        } else {
            $("#purchaseModal").modal('hide');
        }
    }

    function purchaseReturnForm(value) {
        $(".error-validation").html('');
        if (value == 1) {
            $("#id").val('');
            $("#purchaseReturnForm")[0].reset();
            $("#purchaseReturnModal").modal('show');
            $("#purchaseReturnModal .heading").text("Export Purchase Return");
            var currentDate = moment().format('DD-MM-YYYY');
            $(".date").val(currentDate);
        } else {
            $("#purchaseReturnModal").modal('hide');
        }
    }
    
</script>