$(document).ready(function () {

    // 1. Load Cart Count on Page Load
    loadcart();

    function loadcart() {
        $.ajax({
            method: "GET",
            url: "/load-cart-data",
            success: function (response) {
                $(".cart-count").html("");
                $(".cart-count").html(response.count);
            },
        });
    }

    // 2. Add to Cart Logic
    $(".addToCartBtn").click(function (e) {
        e.preventDefault();

        var product_id = $(this).closest(".product_data").find(".prod_id").val();
        var product_qty = $(this).closest(".product_data").find(".qty-input").val();

        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });

        $.ajax({
            method: "POST",
            url: "/add-to-cart",
            data: {
                product_id: product_id,
                product_qty: product_qty,
            },
            success: function (response) {
                alert(response.status);
                loadcart(); // Cart count update hobe sathe sathe
            },
        });
    });

    // 3. Increment Quantity
    $(".increment-btn").click(function (e) {
        e.preventDefault();

        var inc_value = $(this).closest(".product_data").find(".qty-input").val();
        var value = parseInt(inc_value, 10);
        value = isNaN(value) ? 0 : value;

        if (value < 10) {
            value++;
            $(this).closest(".product_data").find(".qty-input").val(value);
        }
    });

    // 4. Decrement Quantity
    $(".decrement-btn").click(function (e) {
        e.preventDefault();

        var dec_value = $(this).closest(".product_data").find(".qty-input").val();
        var value = parseInt(dec_value, 10);
        value = isNaN(value) ? 0 : value;

        if (value > 1) {
            value--;
            $(this).closest(".product_data").find(".qty-input").val(value);
        }
    });

    // 5. Delete Cart Item
    $(".delete-cart-item").click(function (e) {
        e.preventDefault();

        var prod_id = $(this).closest(".product_data").find(".prod_id").val();

        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });

        $.ajax({
            method: "POST",
            url: "delete-cart-item",
            data: {
                prod_id: prod_id,
            },
            success: function (response) {
                // Page Reload to update cart items and total price
                window.location.reload();
                alert(response.status);
            },
        });
    });

    // 6. Update Cart Quantity (Ajax Call when clicked + or -)
    $(".changeQuantity").click(function (e) {
        e.preventDefault();

        // Ektu wait kore value nibo jate increment/decrement age kaj kore
        var thisClick = $(this);

        setTimeout(function() {
            var prod_id = thisClick.closest(".product_data").find(".prod_id").val();
            var qty = thisClick.closest(".product_data").find(".qty-input").val();

            data = {
                prod_id: prod_id,
                prod_qty: qty,
            };

            $.ajaxSetup({
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                },
            });

            $.ajax({
                method: "POST",
                url: "update-cart",
                data: data,
                success: function (response) {
                    // PROBLEM SOLUTION: Ei line ta comment kora chilo, tai update hoto na
                    window.location.reload();
                },
            });
        }, 200); // 200ms delay to ensure input value is updated first
    });

});
