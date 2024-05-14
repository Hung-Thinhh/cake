<link rel="stylesheet" href="../../../public/css/cliend/newsp.css">
<link rel="stylesheet" href="../../../public/css/cliend/home.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
<div class="slider" style="margin-top: 100px;">
    <img src="../../../public/img/title.png" alt="" style="width: 100%;">
</div>
<div class="popular">
    <div class="popular_container">
        <p>Popular on the Cake&Cream</p>
    </div>
    <div class="popular_big">
        <div class="popular_item">
            <img src="https://shofi-grocery.vercel.app/images/category/5/category-3.jpg" alt="">
            <div class="popular_small">
                <h3>Bánh kem</h3>
                <span>3 items</span>
            </div>
        </div>
        <div class="popular_item">
            <img src="https://shofi-grocery.vercel.app/images/category/5/category-2.jpg" alt="">
            <div class="popular_small">
                <h3>Bánh kem</h3>
                <span>3 items</span>
            </div>
        </div>
        <div class="popular_item">
            <img src="https://shofi-grocery.vercel.app/images/category/5/category-1.jpg" alt="">
            <div class="popular_small">
                <h3>Bánh kem</h3>
                <span>3 items</span>
            </div>
        </div>
        <div class="popular_item">
            <img src="https://shofi-grocery.vercel.app/images/category/5/category-4.jpg" alt="">
            <div class="popular_small">
                <h3>Bánh kem</h3>
                <span>3 items</span>
            </div>
        </div>
        <div class="popular_item">
            <img src="https://shofi-grocery.vercel.app/images/category/5/category-5.jpg" alt="">
            <div class="popular_small">
                <h3>Bánh kem</h3>
                <span>3 items</span>
            </div>
        </div>
    </div>
</div>
<main class="newsanpham">
    <div class="newsanpham_container container">
        <p class="newsanpham_head">New Products</p>
        <div class="newsanpham_wrap">

            <?php foreach ($getnewsp['result'] as $sp) {
                $productId = $sp->id;
                $productName = $sp->ten_sp;
                $productGia = $sp->gia;
                $producTen = $sp->anh;
            ?>

                <div class="newsanpham_item" id="<?php echo $productId ?>">
                    <div class="newsanpham_item_wrap mb-5">
                        <div class="hinh_container">
                            <img src="../../../public/img/img/<?php echo $producTen ?>" alt="">
                        </div>
                        <div class="content">
                            <a href="./chitietsp/<?php echo $productId ?>"><?php echo $productName ?></a>
                            <div class="star">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-solid fa-star-half-stroke"></i>
                            </div>
                            <p><?php echo number_format($productGia) . ' VND' ?></p>
                        </div>
                        <input type="hidden" value="<?php echo $productId ?>">
                    </div>
                </div>

            <?php
            }
            ?>
        </div>
        <div class="newsanpham_btn">
            <a href="./index.php?blocks=menusp&fill=sanphammoi">Xem Thêm</a>
        </div>
    </div>

</main>
<section class="tp-product-sm-area pt-5 pb-5">
    <div class="container">
        <div class="row">
            <div class="col-xl-4 col-lg-4 col-md-6">
                <div class="tp-product-side-banner text-center mb-5" style="background-color:#eeebe4;" data-bg-color="#EEEBE4">
                    <div class="tp-product-side-banner-content">
                        <div class="tp-product-side-banner-subtitle mb-3"><img src="https://shofi-grocery.vercel.app/images/product/side/pre-title.png" alt=""></div>
                        <h3 class="tp-product-side-banner-title"> Get Up to 26% Off Vegetables </h3>
                        <div class="tp-product-side-banner-btn mb-4"><a href="/shop" class="tp-btn-green tp-btn-green-sm"> Shop Now <svg width="17" height="15" viewBox="0 0 17 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M16 7.49976L1 7.49976" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M9.9502 1.47541L16.0002 7.49941L9.9502 13.5244" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg></a></div>
                        <div class="tp-product-side-banner-thumb"><img src="https://shofi-grocery.vercel.app/images/product/side/side-1.png" alt=""></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-lg-4 col-md-6">
                <div class="tp-product-sm-wrapper-5 mb-5">
                    <h3 class="tp-product-sm-section-title"> Top Selling Products <svg width="82" height="22" viewBox="0 0 82 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M81 14.5798C0.890564 -8.05914 -5.81154 0.0503902 5.00322 21" stroke="currentColor" stroke-opacity="0.3" stroke-width="2" stroke-miterlimit="3.8637" stroke-linecap="round"></path>
                        </svg></h3>
                    <div class="tp-product-sm-item-wrapper-5 is-translate-24 ms-3"><!--[-->
                        <div class="tp-product-sm-item-5 d-flex align-items-center">
                            <div class="tp-product-sm-thumb-5 "><a href="/product-details/1" class=""><img src="https://shofi-grocery.vercel.app/images/product/product-1.jpg" alt="product-image"></a></div>
                            <div class="tp-product-sm-content-5">
                                <div class="tp-product-sm-tag-5"><span><a href="#">Baby Food</a></span></div>
                                <h4 class="tp-product-sm-title-5"><a href="/product-details/1" class="">Ergonomic Linen Pants</a></h4>
                                <div class="tp-product-sm-rating-5"><span><i class="fa-solid fa-star"></i></span><span><i class="fa-solid fa-star"></i></span><span><i class="fa-solid fa-star"></i></span><span><i class="fa-solid fa-star"></i></span><span><i class="fa-solid fa-star-half-stroke"></i></span></div>
                                <div class="tp-product-sm-price-wrapper-5"><span class="tp-product-sm-price-5"> $25</span></div>
                            </div>
                        </div>
                        <div class="tp-product-sm-item-5 d-flex align-items-center">
                            <div class="tp-product-sm-thumb-5 "><a href="/product-details/3" class=""><img src="https://shofi-grocery.vercel.app/images/product/product-3.jpg" alt="product-image"></a></div>
                            <div class="tp-product-sm-content-5">
                                <div class="tp-product-sm-tag-5"><span><a href="#">Meat</a></span></div>
                                <h4 class="tp-product-sm-title-5"><a href="/product-details/3" class="">Marshmallow Candy White</a></h4>
                                <div class="tp-product-sm-rating-5"><span><i class="fa-solid fa-star"></i></span><span><i class="fa-solid fa-star"></i></span><span><i class="fa-solid fa-star"></i></span><span><i class="fa-solid fa-star"></i></span><span><i class="fa-solid fa-star-half-stroke"></i></span></div>
                                <div class="tp-product-sm-price-wrapper-5"><span class="tp-product-sm-price-5"> $50</span></div>
                            </div>
                        </div>
                        <div class="tp-product-sm-item-5 d-flex align-items-center">
                            <div class="tp-product-sm-thumb-5 "><a href="/product-details/5" class=""><img src="https://shofi-grocery.vercel.app/images/product/product-5.jpg" alt="product-image"></a></div>
                            <div class="tp-product-sm-content-5">
                                <div class="tp-product-sm-tag-5"><span><a href="#">Milk</a></span></div>
                                <h4 class="tp-product-sm-title-5"><a href="/product-details/5" class="">Chocolate Protein Booster</a></h4>
                                <div class="tp-product-sm-rating-5"><span><i class="fa-solid fa-star"></i></span><span><i class="fa-solid fa-star"></i></span><span><i class="fa-solid fa-star"></i></span><span><i class="fa-solid fa-star"></i></span><span><i class="fa-solid fa-star-half-stroke"></i></span></div>
                                <div class="tp-product-sm-price-wrapper-5"><span class="tp-product-sm-price-5"> $65</span></div>
                            </div>
                        </div><!--]-->
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-lg-4 col-md-6">
                <div class="tp-product-sm-wrapper-5 mb-60">
                    <h3 class="tp-product-sm-section-title"> Top Rated Products <svg width="82" height="22" viewBox="0 0 82 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M81 14.5798C0.890564 -8.05914 -5.81154 0.0503902 5.00322 21" stroke="currentColor" stroke-opacity="0.3" stroke-width="2" stroke-miterlimit="3.8637" stroke-linecap="round"></path>
                        </svg></h3>
                    <div class="tp-product-sm-item-wrapper-5"><!--[-->
                        <div class="tp-product-sm-item-5 d-flex align-items-center">
                            <div class="tp-product-sm-thumb-5 "><a href="/product-details/17" class=""><img src="https://shofi-grocery.vercel.app/images/product/product-17.jpg" alt="product-image"></a></div>
                            <div class="tp-product-sm-content-5">
                                <div class="tp-product-sm-tag-5"><span><a href="#">Seafood</a></span></div>
                                <h4 class="tp-product-sm-title-5"><a href="/product-details/17" class="">Frozen Spinach</a></h4>
                                <div class="tp-product-sm-rating-5"><span><i class="fa-solid fa-star"></i></span><span><i class="fa-solid fa-star"></i></span><span><i class="fa-solid fa-star"></i></span><span><i class="fa-solid fa-star"></i></span><span><i class="fa-solid fa-star-half-stroke"></i></span></div>
                                <div class="tp-product-sm-price-wrapper-5"><span class="tp-product-sm-price-5"> $60</span></div>
                            </div>
                        </div>
                        <div class="tp-product-sm-item-5 d-flex align-items-center">
                            <div class="tp-product-sm-thumb-5 "><a href="/product-details/13" class=""><img src="https://shofi-grocery.vercel.app/images/product/product-13.jpg" alt="product-image"></a></div>
                            <div class="tp-product-sm-content-5">
                                <div class="tp-product-sm-tag-5"><span><a href="#">Strawberry</a></span></div>
                                <h4 class="tp-product-sm-title-5"><a href="/product-details/13" class="">Mangosteen Organic</a></h4>
                                <div class="tp-product-sm-rating-5"><span><i class="fa-solid fa-star"></i></span><span><i class="fa-solid fa-star"></i></span><span><i class="fa-solid fa-star"></i></span><span><i class="fa-solid fa-star"></i></span><span><i class="fa-solid fa-star-half-stroke"></i></span></div>
                                <div class="tp-product-sm-price-wrapper-5"><span class="tp-product-sm-price-5"> $78</span></div>
                            </div>
                        </div>
                        <div class="tp-product-sm-item-5 d-flex align-items-center">
                            <div class="tp-product-sm-thumb-5 "><a href="/product-details/9" class=""><img src="https://shofi-grocery.vercel.app/images/product/product-9.jpg" alt="product-image"></a></div>
                            <div class="tp-product-sm-content-5">
                                <div class="tp-product-sm-tag-5"><span><a href="#">Tomato</a></span></div>
                                <h4 class="tp-product-sm-title-5"><a href="/product-details/9" class="">Soda Water Maker</a></h4>
                                <div class="tp-product-sm-rating-5"><span><i class="fa-solid fa-star"></i></span><span><i class="fa-solid fa-star"></i></span><span><i class="fa-solid fa-star"></i></span><span><i class="fa-solid fa-star"></i></span><span><i class="fa-solid fa-star-half-stroke"></i></span></div>
                                <div class="tp-product-sm-price-wrapper-5"><span class="tp-product-sm-price-5"> $55</span></div>
                            </div>
                        </div><!--]-->
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="tp-feature-area tp-feature-border-5 pb-55">
    <div class="container">
        <div class="tp-feature-inner-5">
            <div class="row">
                <div class="col-xl-3 col-lg-3 col-sm-6">
                    <div class="tp-feature-item-5 d-flex align-items-center">
                        <div class="tp-feature-icon-5"><span><svg width="28" height="24" viewBox="0 0 28 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M18.7273 1H1V16.8893H18.7273V1Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M18.7266 7.11133H23.4538L26.9993 10.7781V16.8894H18.7266V7.11133Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M6.3188 22.9999C7.95055 22.9999 9.27335 21.6319 9.27335 19.9443C9.27335 18.2567 7.95055 16.8887 6.3188 16.8887C4.68705 16.8887 3.36426 18.2567 3.36426 19.9443C3.36426 21.6319 4.68705 22.9999 6.3188 22.9999Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M21.6811 22.9999C23.3129 22.9999 24.6357 21.6319 24.6357 19.9443C24.6357 18.2567 23.3129 16.8887 21.6811 16.8887C20.0494 16.8887 18.7266 18.2567 18.7266 19.9443C18.7266 21.6319 20.0494 22.9999 21.6811 22.9999Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg></span></div>
                        <div class="tp-feature-content-5">
                            <h3 class="tp-feature-title-5">Flexible Delivery</h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-sm-6">
                    <div class="tp-feature-item-5 d-flex align-items-center">
                        <div class="tp-feature-icon-5"><span><svg width="16" height="28" viewBox="0 0 16 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M8 1.5V26.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M13.8333 6.0459H5.08333C4.00037 6.0459 2.96175 6.46493 2.19598 7.21081C1.43021 7.9567 1 8.96833 1 10.0232C1 11.078 1.43021 12.0896 2.19598 12.8355C2.96175 13.5814 4.00037 14.0004 5.08333 14.0004H10.9167C11.9996 14.0004 13.0382 14.4195 13.804 15.1654C14.5698 15.9112 15 16.9229 15 17.9777C15 19.0326 14.5698 20.0442 13.804 20.7901C13.0382 21.536 11.9996 21.955 10.9167 21.955H1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg></span></div>
                        <div class="tp-feature-content-5">
                            <h3 class="tp-feature-title-5">100% Money Back</h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-sm-6">
                    <div class="tp-feature-item-5 d-flex align-items-center">
                        <div class="tp-feature-icon-5"><span><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M3.12305 16.2651L16.268 3.12012" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M11.0117 18.9055L12.3317 17.5854" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M13.9727 15.9464L16.6017 13.3174" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M2.7614 10.0613L10.0654 2.75729C12.3974 0.425289 13.5634 0.414289 15.8734 2.72429L21.2744 8.12529C23.5844 10.4353 23.5734 11.6013 21.2414 13.9333L13.9374 21.2373C11.6054 23.5693 10.4394 23.5803 8.1294 21.2703L2.7284 15.8693C0.418397 13.5593 0.418397 12.4043 2.7614 10.0613Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M1 22.9971H23" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg></span></div>
                        <div class="tp-feature-content-5">
                            <h3 class="tp-feature-title-5">Secure Payment</h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-sm-6">
                    <div class="tp-feature-item-5 d-flex align-items-center">
                        <div class="tp-feature-icon-5"><span><svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 17.6673V11.0004C1 8.34811 2.05361 5.80448 3.92904 3.92904C5.80448 2.05361 8.34811 1 11.0004 1C13.6526 1 16.1963 2.05361 18.0717 3.92904C19.9471 5.80448 21.0008 8.34811 21.0008 11.0004V17.6673" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M21.0008 18.7774C21.0008 19.3668 20.7666 19.9321 20.3499 20.3489C19.9331 20.7656 19.3678 20.9997 18.7785 20.9997H17.6673C17.0779 20.9997 16.5127 20.7656 16.0959 20.3489C15.6791 19.9321 15.445 19.3668 15.445 18.7774V15.444C15.445 14.8546 15.6791 14.2893 16.0959 13.8726C16.5127 13.4558 17.0779 13.2217 17.6673 13.2217H21.0008V18.7774ZM1 18.7774C1 19.3668 1.23414 19.9321 1.6509 20.3489C2.06766 20.7656 2.63291 20.9997 3.22231 20.9997H4.33346C4.92285 20.9997 5.4881 20.7656 5.90487 20.3489C6.32163 19.9321 6.55577 19.3668 6.55577 18.7774V15.444C6.55577 14.8546 6.32163 14.2893 5.90487 13.8726C5.4881 13.4558 4.92285 13.2217 4.33346 13.2217H1V18.7774Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg></span></div>
                        <div class="tp-feature-content-5">
                            <h3 class="tp-feature-title-5">24 Hour Support</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>