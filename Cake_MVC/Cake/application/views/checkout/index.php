<link rel="stylesheet" href="<?php echo base_url('/') ?>/public/css/cliend/checkout.css">
<div class="checkout_container">
    <section class="breadcrumb__area include-bg pt-5 pb-5" style="background-color: rgb(239, 241, 245);">
        <div class="container">
            <div class="row">
                <div class="col-xxl-12">
                    <div class="breadcrumb__content p-relative z-index-1 false">
                        <h3 class="breadcrumb__title">Checkout</h3>
                    </div>
                </div>
            </div>
        </div>
</div>
</section>
<section class="tp-checkout-area pb-120" style="background-color: rgb(239, 241, 245);">
    <div class="container">
        <div class="row">
            <form>
                <div class="row">
                    <div class="col-lg-7">
                        <div class="tp-checkout-bill-area">
                            <h3 class="tp-checkout-bill-title">Billing Details</h3>
                            <div class="tp-checkout-bill-form">
                                <div class="tp-checkout-bill-inner">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="tp-checkout-input">
                                                <label>Full name
                                                    <span>*</span>
                                                </label>
                                                <input placeholder="Full Name" type="text" id="fullname" value="<?php echo isset( $Info->hoten) ?$Info->hoten:"" ?>">
                                            </div>
                                        </div>


                                        <div class="col-md-12">
                                            <div class="tp-checkout-input">
                                                <label>Phone <span>*</span></label>
                                                <input placeholder="Phone" type="tel" id="phone" value="<?php echo isset($Info->SDT)?$Info->SDT:"" ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="tp-checkout-input">
                                                <label>Address <span>*</span></label>
                                                <input placeholder="Address" type="text" id="address" value="<?php echo isset($Info->diachi) ?$Info->diachi:"" ?>">
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="tp-checkout-input">
                                                <label>Order notes(optional)
                                                </label>
                                                <textarea name="orderNote" id="orderNote" placeholder="Notes about your order, e.g. special notes for delivery."></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="tp-checkout-place white-bg">
                            <h3 class="tp-checkout-place-title">Your Order</h3>
                            <div class="tp-order-info-list">
                                <ul>
                                    <li class="tp-order-info-list-header">
                                        <h4>Product</h4>
                                        <h4>Total</h4>
                                    </li>
                                    <div class="list-product">
                                        <li class="tp-order-info-list-desc">
                                            <p>Grapefruit fun facts <span> x 1</span></p><span>$35.00</span>
                                        </li>
                                    </div>
                                    <li class="tp-order-info-list-subtotal"><span>Subtotal</span><span class="subtotal">$34.83</span>
                                    </li>
                                    <li class="tp-order-info-list-shipping"><span>Shipping</span>
                                        <div class="tp-order-info-list-shipping-item d-flex flex-column align-items-end">
                                            <!-- <span>
                                                <input id="flat_rate" type="radio" name="shipping">
                                                <label for="flat_rate">Flat rate:
                                                    <span>$20.00</span>
                                                </label>
                                            </span>
                                            <span>
                                                <input id="local_pickup" type="radio" name="shipping">
                                                <label for="local_pickup">Local pickup: <span>$25.00</span>
                                                </label>
                                            </span> -->
                                            <span>
                                                <input id="free_shipping" type="radio" name="shipping">
                                                <label for="free_shipping">Free shipping</label>
                                            </span>
                                        </div>
                                    </li>
                                    <li class="tp-order-info-list-total"><span>Total</span><span class="total">$34.83</span></li>
                                </ul>
                            </div>
                            <!-- <div class="tp-checkout-payment">
                                    <div class="tp-checkout-payment-item"><input type="radio" id="back_transfer"
                                            name="payment"><label for="back_transfer"
                                            data-bs-toggle="direct-bank-transfer">Direct Bank Transfer</label>
                                    </div>
                                    <div class="tp-checkout-payment-item"><input type="radio" id="cheque_payment"
                                            name="payment"><label for="cheque_payment">Cheque Payment</label>
                                    </div>
                                </div>
                                <div class="tp-checkout-agree">
                                    <div class="tp-checkout-option"><input id="read_all" type="checkbox"><label
                                            for="read_all">I have read and agree to the website.</label></div>
                                </div> -->
                            <div class="tp-checkout-btn-wrapper"><button style="background-color:#fddee6; color:black"type="submit" class="tp-checkout-btn w-100">Place Order</button></div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
<script>
    const listPr = document.querySelector('.list-product')
    const checkout = JSON.parse(localStorage.getItem('checkout'));
    console.log(checkout.listProduct);
    let html = ''
    checkout.listProduct.forEach((item, index) => {
        const product = `
            <div class="list-product">
                <li class="tp-order-info-list-desc">
                    <p>${item.name} <span> x ${item.count}</span></p><span>${item.price}</span>
                </li>
            </div>
            `
        html += product
    })
    listPr.innerHTML = html;
    document.querySelector('.subtotal').innerHTML = checkout.total
    document.querySelector('.total').innerHTML = checkout.total

    const phoneInput = document.getElementById('phone')
    const hoten = document.getElementById('fullname').value
    const sdt = phoneInput.value
    const diachi = document.getElementById('address').value
    const them = document.getElementById('orderNote').value
    const thanhtoan = document.querySelector('.tp-checkout-btn')

    // Sử dụng sự kiện oninput để kiểm tra và hạn chế việc nhập liệu
    phoneInput.addEventListener('input', function() {

        if (!isNaN(sdt)) {} else {
            // Xóa ký tự không hợp lệ từ trường input
            phoneInput.value = sdt.slice(0, -1);
        }
    });

    thanhtoan.onclick = function(e) {
        e.preventDefault();
        const hoten = document.getElementById('fullname').value
        const sdt = phoneInput.value
        const diachi = document.getElementById('address').value
        const them = document.getElementById('orderNote').value
        const formData = new URLSearchParams(); //
        console.log(hoten, sdt, diachi)
        if (hoten == '' || sdt == '' || diachi == '') {
            alert('Nhập chưa đủ thông tin');
        } else {
            formData.append('hoten', hoten);
            formData.append('sdt', sdt);
            formData.append('diachi', diachi);
            formData.append('tongcong', parseInt(checkout.total.replace(/\D/g, ''), 10));
            formData.append('info_item', JSON.stringify(checkout.listProduct));

            // Ngăn chặn hành vi mặc định của form

            fetch('<?php echo base_url('checkout/order') ?>', {
                    method: 'POST',
                    body: formData
                })
                .then(function(response) {
                    return response.json(); // Chuyển đổi phản hồi thành đối tượng JSON
                })
                .then(function(data) {
                    if (data.status === 'success') {
                        console.log(data.message);
                        console.log(data.id);
                        alert(data.message);
                        document.location ='<?php echo base_url('checkout/succsess');?>'
                    } else {
                        console.log(data.message);
                        console.log(data.id);
                        alert(data.message);

                    }
                })
                .catch(function(error) {
                    console.log(error); // In thông báo lỗi

                    document.getElementById('result').innerHTML = 'Có lỗi xảy ra trong quá trình gửi yêu cầu.';
                });
        }
    }
</script>
</div>