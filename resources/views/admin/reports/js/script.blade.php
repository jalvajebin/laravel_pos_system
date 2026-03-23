<script>
    $(document).ready(function() {
        dataTable();
        dataTable1();
        dataTable2();
        dataTable3();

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

    function addSale(e) {
        e.preventDefault();

        var paymentStatus = $('#paymentStatusFilter').val();
        var format = $('#export').val();

        $("#loader").show();


        window.location.href = "{{ route('sales.export') }}?payment_status=" + paymentStatus +
            "&format=" + format;

        setTimeout(function() {
            $("#saleModal").modal('hide');
            $("#loader").hide();
        }, 1000);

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

    function addSaleReturn(e) {
        e.preventDefault();

        var paymentStatus = $('#paymentFilter').val();
        var format = $('#exportSaleReturn').val();

        $("#loader").show();

        window.location.href = "{{ route('sale-return.export') }}?payment_status=" + paymentStatus +
            "&format=" + format;

        setTimeout(function() {
            $("#saleReturnModal").modal('hide');
            $("#loader").hide();
        }, 1000);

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

    function addPurchase(e) {
        e.preventDefault();

        var paymentStatus = $('#purchaseFilter').val();
        var format = $('#exportPurchase').val();

        $("#loader").show();

        window.location.href = "{{ route('purchase.export') }}?payment_status=" + paymentStatus +
            "&format=" + format;

        setTimeout(function() {
            $("#purchaseModal").modal('hide');
            $("#loader").hide();
        }, 1000);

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

    function addPurchaseReturn(e) {
        e.preventDefault();

        var paymentStatus = $('#purchaseReturnFilter').val();
        var format = $('#exportPurchaseReturn').val();

        $("#loader").show();

        window.location.href = "{{ route('purchase-return.export') }}?payment_status=" +
            paymentStatus + "&format=" + format;

        setTimeout(function() {
            $("#purchaseReturnModal").modal('hide');
            $("#loader").hide();
        }, 1000);

    }
</script>

    <script>
        const monthlyData = @json($monthlyData);
        console.log(monthlyData);

        document.addEventListener('DOMContentLoaded', function() {
            var salesSparklineOptions = {
                series: [{
                    name: 'Sales',
                    data: monthlyData.sales
                }],
                chart: {
                    type: 'line',
                    width: 150,
                    height: 35,
                    sparkline: {
                        enabled: true
                    }
                },
                colors: ['#ffffff'],
                stroke: {
                    curve: 'smooth',
                    width: 3,
                },
                tooltip: {
                    fixed: {
                        enabled: false
                    },
                    x: {
                        formatter: function(index) {
                            return monthlyData.labels[index-1];
                        }
                    },
                    y: {
                        formatter: function(value) {
                            return "{{ $application_settings->Currency->currency_symbol }} " + value
                                .toLocaleString();
                        }
                    },
                    marker: {
                        show: false
                    }
                }
            };
            var salesSparkline = new ApexCharts(document.querySelector("#sales_sparkline_charts"),
                salesSparklineOptions);
            salesSparkline.render();

            var saleReturnsSparklineOptions = {
                series: [{
                    name: 'Sales Returns',
                    data: monthlyData.saleReturns
                }],
                chart: {
                    type: 'line',
                    width: 150,
                    height: 35,
                    sparkline: {
                        enabled: true
                    }
                },
                colors: ['#ffffff'],
                stroke: {
                    curve: 'smooth',
                    width: 3,
                },
                tooltip: {
                    fixed: {
                        enabled: false
                    },
                    x: {
                        formatter: function(index) {
                            return monthlyData.labels[index-1];
                        }
                    },
                    y: {
                        formatter: function(value) {
                            return "{{ $application_settings->Currency->currency_symbol }} " + value
                                .toLocaleString();
                        }
                    },
                    marker: {
                        show: false
                    }
                }
            };
            var saleReturnsSparkline = new ApexCharts(document.querySelector("#sale_returns_sparkline_charts"),
                saleReturnsSparklineOptions);
            saleReturnsSparkline.render();

            var purchaseSparklineOptions = {
                series: [{
                    name: 'Purchase',
                    data: monthlyData.purchases
                }],
                chart: {
                    type: 'line',
                    width: 150,
                    height: 35,
                    sparkline: {
                        enabled: true
                    }
                },
                colors: ['#ffffff'],
                stroke: {
                    curve: 'smooth',
                    width: 3,
                },
                tooltip: {
                    fixed: {
                        enabled: false
                    },
                    x: {
                        formatter: function(index) {
                            return monthlyData.labels[index-1];
                        }
                    },
                    y: {
                        formatter: function(value) {
                            return "{{ $application_settings->Currency->currency_symbol }} " + value
                                .toLocaleString();
                        }
                    },
                    marker: {
                        show: false
                    }
                }
            };
            var purchaseSparkline = new ApexCharts(document.querySelector("#purchase_sparkline_charts"),
                purchaseSparklineOptions);
            purchaseSparkline.render();

            var purchaseReturnSparklineOptions = {
                series: [{
                    name: 'Purchase Returns',
                    data: monthlyData.purchaseReturns
                }],
                chart: {
                    type: 'line',
                    width: 150,
                    height: 35,
                    sparkline: {
                        enabled: true
                    }
                },
                colors: ['#ffffff'],
                stroke: {
                    curve: 'smooth',
                    width: 3,
                },
                tooltip: {
                    fixed: {
                        enabled: false
                    },
                    x: {
                        formatter: function(index) {
                            return monthlyData.labels[index-1];
                        }
                    },
                    y: {
                        formatter: function(value) {
                            return "{{ $application_settings->Currency->currency_symbol }} " + value
                                .toLocaleString();
                        }
                    },
                    marker: {
                        show: false
                    }
                }
            };
            var purchaseReturnSparkline = new ApexCharts(document.querySelector(
                "#purchase_return_sparkline_charts"), purchaseReturnSparklineOptions);
            purchaseReturnSparkline.render();
        });
    </script>
