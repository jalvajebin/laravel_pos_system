<script>
    $(document).ready(function() {

    });

    function productAddForm(value) {
        if (value == 1) {
            $(".product_list").hide();
            $(".product_form").show();
        } else {
            $(".product_form").hide();
            $(".product_list").show();
        }
    }
</script>
