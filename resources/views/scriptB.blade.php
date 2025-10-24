<script type="text/javascript">
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
</script>
<script type="text/javascript">
    // apply coupon
    function applyCoupon() {
        var couponcode = $('#couponcode').val();
        $.ajax({
            type: "POST",
            dataType: "json",
            data: { couponcode : couponcode },
            url: "/coupon/customer/apply",
            success: function (data) {
                if (data.validity == true) {
                    $('#couponField').hide();
                }
                if ($.isEmptyObject(data.error)) {
                    toastr.success(data.success, 'Success');
                } else {
                    toastr.error(data.error, 'Success');
                }
            }
        });
    }
// coupon calculate
function couponCalculation() {
    $.ajax({
        type: "GET",
        url: "/coupon-calculation",
        dataType: "json",
        success: function (data) {
            if (data.total) {
                $('#couponCalField').html(
                    `
                    <div class="cart_subtotal">
                        <p>Total Without Coupon</p>
                        <p class="cart_amount">৳ ${data.total}</p>
                    </div>
                    `
                );
            } else {
                $('#couponCalField').html(
                    `
                    <div class="cart_subtotal">
                        <p>Coupon Name</p>
                        <p class="cart_amount">৳ ${data.couponcode}</p>
                    </div>
                    <div class="cart_subtotal ">
                        <p>Coupon Discount</p>
                        <p class="cart_amount">৳ ${data.offertype}</p>
                    </div>
                    <div class="cart_subtotal ">
                        <p>Discount Amount</p>
                        <p class="cart_amount">৳ ${data.discount_amount}</p>
                    </div>
                    <div class="quicktech-total  cart_subtotal">
                        <p>Total After Coupon</p>
                        <p class="cart_amount">৳ ${data.total_amount}</p>
                    </div>
                    `
                );
            }
        }
    });
}
couponCalculation();
</script>
