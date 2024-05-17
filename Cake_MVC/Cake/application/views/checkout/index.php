<link rel="stylesheet" href="../../../public/css/cliend/checkout.css">
<div>
    <section class="breadcrumb__area include-bg pt-100 pb-50" style="background-color: rgb(239, 241, 245);">
        <div class="container">
            <div class="row">
                <div class="col-xxl-12">
                    <div class="breadcrumb__content p-relative z-index-1 false">
                        <h3 class="breadcrumb__title">Checkout</h3>
                        <div class="breadcrumb__list"><span><a href="/" class="">Home</a></span><span>Checkout</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="tp-checkout-area pb-120" style="background-color: rgb(239, 241, 245);">
        <div class="container">
            <div class="row">
                <form novalidate="">
                    <div class="row">
                        <div class="col-lg-7">
                            <div class="tp-checkout-bill-area">
                                <h3 class="tp-checkout-bill-title">Billing Details</h3>
                                <div class="tp-checkout-bill-form">
                                    <div class="tp-checkout-bill-inner">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="tp-checkout-input"><label>First Name
                                                        <span>*</span></label><input placeholder="First Name"
                                                        type="text" name="firstName"><!----></div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="tp-checkout-input"><label>Last Name
                                                        <span>*</span></label><input placeholder="Last Name" type="text"
                                                        name="lastName"><!----></div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="tp-checkout-input"><label>Company name
                                                        (optional)</label><input placeholder="Example LTD." type="text"
                                                        name="company"></div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="tp-checkout-input"><label>Country / Region </label><input
                                                        placeholder="United States (US)" type="text"
                                                        name="country"><!----></div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="tp-checkout-input"><label>Street address</label><input
                                                        placeholder="House number and street name" type="text"
                                                        name="address"><!----></div>
                                                <div class="tp-checkout-input"><input type="text"
                                                        placeholder="Apartment, suite, unit, etc. (optional)"></div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="tp-checkout-input"><label>Town / City</label><input
                                                        placeholder="City" type="text" name="city"><!----></div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="tp-checkout-input"><label>State / County</label>
                                                    <div class="nice-select undefined" tabindex="0" role="button"><span
                                                            class="current">New York US</span>
                                                        <ul class="list" role="menubar">
                                                            <li class="option selected focus" role="menuitem">New York
                                                                US</li>
                                                            <li class="option" role="menuitem">Berlin Germany</li>
                                                            <li class="option" role="menuitem">Paris France</li>
                                                            <li class="option" role="menuitem">Tokiyo Japan</li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="tp-checkout-input"><label>Postcode ZIP</label><input
                                                        placeholder="zipCode" type="text" name="zipCode"><!----></div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="tp-checkout-input"><label>Phone <span>*</span></label><input
                                                        placeholder="Phone" type="text" name="phone"><!----></div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="tp-checkout-input"><label>Email address
                                                        <span>*</span></label><input placeholder="Email" type="text"
                                                        name="email"><!----></div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="tp-checkout-input"><label>Order notes
                                                        (optional)</label><textarea name="orderNote" id="orderNote"
                                                        placeholder="Notes about your order, e.g. special notes for delivery."></textarea>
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
                                        <li class="tp-order-info-list-desc">
                                            <p>Grapefruit fun facts <span> x 1</span></p><span>$35.00</span>
                                        </li>
                                        <li class="tp-order-info-list-subtotal"><span>Subtotal</span><span>$34.83</span>
                                        </li>
                                        <li class="tp-order-info-list-shipping"><span>Shipping</span>
                                            <div
                                                class="tp-order-info-list-shipping-item d-flex flex-column align-items-end">
                                                <span><input id="flat_rate" type="radio" name="shipping"><label
                                                        for="flat_rate">Flat rate:
                                                        <span>$20.00</span></label></span><span><input id="local_pickup"
                                                        type="radio" name="shipping"><label for="local_pickup">Local
                                                        pickup: <span>$25.00</span></label></span><span><input
                                                        id="free_shipping" type="radio" name="shipping"><label
                                                        for="free_shipping">Free shipping</label></span></div>
                                        </li>
                                        <li class="tp-order-info-list-total"><span>Total</span><span>$34.83</span></li>
                                    </ul>
                                </div>
                                <div class="tp-checkout-payment">
                                    <div class="tp-checkout-payment-item"><input type="radio" id="back_transfer"
                                            name="payment"><label for="back_transfer"
                                            data-bs-toggle="direct-bank-transfer">Direct Bank Transfer</label><!---->
                                    </div>
                                    <div class="tp-checkout-payment-item"><input type="radio" id="cheque_payment"
                                            name="payment"><label for="cheque_payment">Cheque Payment</label><!---->
                                    </div>
                                </div>
                                <div class="tp-checkout-agree">
                                    <div class="tp-checkout-option"><input id="read_all" type="checkbox"><label
                                            for="read_all">I have read and agree to the website.</label></div>
                                </div>
                                <div class="tp-checkout-btn-wrapper"><button type="submit"
                                        class="tp-checkout-btn w-100">Place Order</button></div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>