<!-- <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $id = $_POST['id'];
            $result = xoagiohang($id);
            if ($result && mysqli_affected_rows($conn) > 0) {
                echo 'hahaha';
            } else {
                echo 'huhuhu';
            }
        } else {
            //   echo 'sahjdkjashdkjashkdjhsad';
        }

        ?> -->

<link rel="stylesheet" href="<?php echo base_url('/') ?>/public/css/cliend/cart.css">

<div class="cart_container container">
    <div class="cart_one">
        <h1>Giỏ hàng của bạn</h1>
    </div>
    <?php if ($cartItem) { ?>
        <section class="tp-cart-area pb-120">
            <div class="container">
                <div class="row">
                    <div class="col-xl-9 col-lg-8">
                        <div class="tp-cart-list mb-25 mr-30">
                            <table>
                                <thead>
                                    <tr>
                                        <th colspan="2" class="tp-cart-header-product">Product</th>
                                        <th class="tp-cart-header-price">Price</th>
                                        <th class="tp-cart-header-quantity">Quantity</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($cartItem as $sp) {
                                        $productId = $sp->id;
                                        $productName = $sp->ten_sp;
                                        $productGia = $sp->gia;
                                        $producImg = $sp->anh;
                                        $producSoluong = $sp->soluong;
                                    ?>
                                        <tr id='<?php echo $productId ?>'>
                                            <td class="tp-cart-img"><a href="/product-details/13" class="" style="background-color: rgb(242, 243, 245); display: block;"><img src="<?php echo base_url('/') ?>/public/img/img/<?php echo $producImg ?>" alt=""></a></td>
                                            <td class="tp-cart-title"><a href="/product-details/13" class=""> <?php echo $productName ?></a></td>
                                            <td class="tp-cart-price"><span><?php echo number_format($productGia) . ' VND' ?></span></td>
                                            <td class="tp-cart-quantity">
                                                <div class="tp-product-quantity ">
                                                    <span class="tp-cart-minus">
                                                        <svg width="10" height="2" viewBox="0 0 10 2" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M1 1H9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                        </svg>
                                                    </span>
                                                    <input class="tp-cart-input" type="text" v-model="7" id='<?php echo $productId ?>' value="<?php echo $producSoluong ?>">
                                                    <span class="tp-cart-plus">
                                                        <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M5 1V9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                            <path d="M1 5H9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                        </svg>
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="tp-cart-action"><button class="tp-cart-action-btn" id='<?php echo $productId ?>'><svg-remove></svg-remove><span>Remove</span></button></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="tp-cart-bottom mr-30">
                            <div class="row align-items-end">
                                <div class="col-xl-6 col-md-8">
                                    <div class="tp-cart-coupon">

                                    </div>
                                </div>
                                <div class="col-xl-6 col-md-4">
                                    <div class="tp-cart-update text-md-end"><button type="button" class="tp-cart-update-btn">Clear Cart</button></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="tp-cart-checkout-wrapper">
                            <div class="tp-cart-checkout-top d-flex align-items-center justify-content-between"><span class="tp-cart-checkout-top-title">Subtotal</span><span class="tp-cart-checkout-top-price"> $580.83</span></div>
                            <div class="tp-cart-checkout-shipping">
                                <h4 class="tp-cart-checkout-shipping-title">Shipping</h4>
                                <div class="tp-cart-checkout-shipping-option-wrapper">
                                    <div class="tp-cart-checkout-shipping-option"><input id="flat_rate" type="radio" name="shipping"><label for="flat_rate">Flat rate: <span>$20.00</span></label></div>
                                    <div class="tp-cart-checkout-shipping-option"><input id="local_pickup" type="radio" name="shipping"><label for="local_pickup">Local pickup: <span> $25.00</span></label></div>
                                    <div class="tp-cart-checkout-shipping-option"><input id="free_shipping" type="radio" name="shipping"><label for="free_shipping">Free shipping</label></div>
                                </div>
                            </div>
                            <div class="tp-cart-checkout-total d-flex align-items-center justify-content-between"><span>Total</span><span class="total-span">$580.83</span></div>
                            <div class="tp-cart-checkout-proceed"><a href="/checkout" class="tp-cart-checkout-btn w-100">Proceed to Checkout</a></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php } else { ?>
        <section class="tp-cart-area pb-120 mb-5">
            <h3>Bạn chưa có sản phẩm nào</h3>
            <a href="/" class="tp-cart-checkout-btn back mt-3">Tiếp tục mua sắm</a>
        </section>
    <?php
    }
    ?>


</div>
<script>
    const countInputs = document.querySelectorAll('.tp-cart-input');
    const _plusButtons = document.querySelectorAll('.tp-cart-minus');
    const plusButtons = document.querySelectorAll('.tp-cart-plus');
    const total_price_item = document.querySelectorAll('.tp-cart-price span');
    const total_price = document.querySelector('.tp-cart-checkout-top-price');
    const cake_cart_price = document.querySelectorAll('.tp-cart-price span');
    const total_span = document.querySelector('.total-span');
    let total = 0;
    const thanh_toan = document.querySelector('.tp-cart-checkout-btn');

    const del_btn = document.querySelectorAll('.tp-cart-action-btn');

    function updateTotal() {
        total = 0;
        total_price_item.forEach((item, index) => {
            console.log(countInputs[index].value)
            const quantity = parseFloat(countInputs[index].value.replace(/[^0-9.-]+/g, ""));
            const price = parseFloat(cake_cart_price[index].innerText.replace(/[^0-9.-]+/g, ""));
            const subtotal = quantity * price;
            console.log(price, subtotal);
            total += subtotal;
            // item.innerText = subtotal.toLocaleString() + ' VND';
        });
        total_price.innerText = total.toLocaleString() + ' VND';
        total_span.innerHTML = total.toLocaleString() + ' VND';
        console.log(total_span);
    }
    updateTotal()

    countInputs.forEach((countInput, index) => {
        countInput.addEventListener("input", function() {
            if (parseInt(this.value) <= 1) {
                _plusButtons[index].style.display = "none";
            } else {
                _plusButtons[index].style.display = "block";
            }
            updateTotal();
        });

        plusButtons[index].addEventListener('click', function() {
            const current = Number(countInput.value);
            countInput.value = current + 1;
            updateTotal();
        });

        _plusButtons[index].addEventListener('click', function() {
            const current = Number(countInput.value);
            if (current > 1) {
                countInput.value = current - 1;
            }
            updateTotal();
        });
    });

    // updateTotal();
    thanh_toan.onclick = function(e) {
        e.preventDefault();
        const items = document.querySelectorAll('.tp-cart-list tbody tr')

        if (items.length < 1) {
            alert('Không có sản phẩm');
        } else {
            let html = {};
            const add_item = document.querySelectorAll('.add_item')
            let count = [];
            add_item.forEach(item => {
                count.push(item.value);
            });
            localStorage.setItem('count', count);
            let listProduct = []
            items.forEach((item) => {
                const id = item.id;
                const name = item.querySelector('.tp-cart-title a').innerHTML;
                const price = item.querySelector('.tp-cart-price span').innerHTML;
                const count = item.querySelector('.tp-cart-input').value;
                const product = {
                    id,
                    name,
                    price,
                    count
                }
                console.log(product)
                listProduct.push(product)
                console.log(listProduct)
            });
            html = {
                listProduct: listProduct,
                total: total_span.innerHTML
            }
            console.log(html)
            localStorage.setItem('checkout', JSON.stringify(html));
            console.log("mới click")
            window.location.href = '<?php echo base_url('checkout') ?>';
        }
    }
    //xoá sản phẩm trong giỏ hàng
    del_btn.forEach((del, index) => {
        del.addEventListener('click', function(event) {
            event.preventDefault(); // Ngăn chặn hành vi mặc định của form
            fetch(`<?php echo base_url('cart/remove/') ?>${del.id}`, {
                    method: 'POST',
                })
                .then(function(response) {
                    return response.json(); // Chuyển đổi phản hồi thành đối tượng JSON
                })
                .then(function(data) {
                    if (data.status === 'success') {
                        console.log(data.message);
                        console.log(data.id);
                        alert(data.message);
                        if(del_btn.length<=1){
                            document.querySelector('.tp-cart-area').innerHTML = `<h3>Bạn chưa có sản phẩm nào</h3>
                            <a href="/" class="tp-cart-checkout-btn back mt-3">Tiếp tục mua sắm</a>
                            `
                        }else{

                            document.querySelector('tbody').removeChild(del.parentElement.parentElement);
                        }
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
        });
    })

    // xoá tất cả sp trong giỏ hàng
    const del_all = document.querySelector('.tp-cart-update-btn')
    del_all.addEventListener('click', function(event) {
        event.preventDefault(); // Ngăn chặn hành vi mặc định của form
        fetch(`<?php echo base_url('cart/removeAll') ?>`, {
                method: 'POST',
            })
            .then(function(response) {
                return response.json(); // Chuyển đổi phản hồi thành đối tượng JSON
            })
            .then(function(data) {
                if (data.status === 'success') {
                    console.log(data.message);
                    console.log(data.id);
                    alert(data.message);
                    window.location.reload();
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
    });
</script>





</html>