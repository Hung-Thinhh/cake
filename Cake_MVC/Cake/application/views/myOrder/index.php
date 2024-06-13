<link rel="stylesheet" href="<?php echo base_url('/') ?>/public/css/cliend/profile.css">
<section class="profile__area pt-120 pb-120"></section>
<div class="container">
    <div class="profile__inner p-relative">
        <div class="profile__shape"><img class="profile__shape-1" src="/images/login/laptop.png" alt=""><img
                class="profile__shape-2" src="/images/login/man.png" alt=""><img class="profile__shape-3"
                src="/images/login/shape-1.png" alt=""><img class="profile__shape-4" src="/images/login/shape-2.png"
                alt=""><img class="profile__shape-5" src="/images/login/shape-3.png" alt=""><img
                class="profile__shape-6" src="/images/login/shape-4.png" alt=""></div>
        <div class="row">
            <div class="col-xxl-4 col-lg-4">
                <div class="profile__tab mr-40">
                    <nav>
                        <div class="nav nav-tabs tp-tab-menu flex-column" id="profile-tab" role="tablist">
                            <button class="nav-link " id="nav-profile-tab" data-bs-toggle="tab"
                                data-bs-target="#nav-profile" type="button" role="tab" aria-controls="nav-profile"
                                aria-selected="true">
                                <a href="/profile"> <span>
                                        <i class="fa-regular fa-user"></i>
                                    </span>
                                    Profile</a>
                            </button>
                            <button class="nav-link active" id="nav-order-tab" data-bs-toggle="tab"
                                data-bs-target="#nav-order" type="button" role="tab" aria-controls="nav-order"
                                aria-selected="false" tabindex="-1">
                                <a href="/myOrders"><span><i class="fa-regular fa-clipboard"></i></span> My Orders</a>
                            </button>
                            <button class="nav-link" id="nav-password-tab" data-bs-toggle="tab"
                                data-bs-target="#nav-password" type="button" role="tab" aria-controls="nav-password"
                                aria-selected="false" tabindex="-1">
                                <a href="/changepass"><span><i class="fa-solid fa-lock"></i></span> Change Password</a>
                            </button>
                        </div>
                    </nav>
                </div>
            </div>
            <div class="col-xxl-8 col-lg-8">
                <div class="profile__tab-content">
                    <div class="tab-content" id="profile-tabContent">

                        <div class="tab-pane fade active show" id="nav-order" role="tabpanel"
                            aria-labelledby="nav-order-tab">
                            <div class="profile__ticket table-responsive">
                                <?php if ($user) { ?>
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th scope="col">Order Id</th>
                                                <th scope="col">Sản phẩm</th>
                                                <th scope="col">Tổng giá</th>
                                                <th scope="col">Số lượng</th>
                                                <th scope="col">Trạng thái</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php

                                            foreach ($user as $order) {
                                                $orderId = $order['id'];
                                                if (count($order['items']) <= 1) {
                                                    foreach ($order['items'] as $item) {
                                                        $productName = $item['ten_sp'];
                                                        $productGia = $item['Tongtien'];
                                                        $soluong = $item['soluong'];
                                                        $tinhtrang = $item['tinhtrang'];
                                                        ?>

                                                        <tr>
                                                            <th scope="row"> <?php echo $orderId ?></th>
                                                            <td data-info="title"><?php echo $productName ?></td>
                                                            <td data-info="title"><?php echo number_format($productGia) . ' VND' ?>
                                                            </td>
                                                            <td data-info="status pending"><?php echo $soluong ?></td>
                                                            <td><a href="#" class="tp-logout-btn"><?php echo $tinhtrang ?></a></td>
                                                        </tr>


                                                        <?php
                                                    }
                                                } else {
                                                    ?>
                                                    <tr>

                                                        <th scope="row"> <?php echo $orderId ?></th>
                                                        <td data-info="title"><?php
                                                        foreach ($order['items'] as $item) {
                                                            $productName = $item['ten_sp'];
                                                            echo '<div>' . $productName . '</div>';
                                                        }
                                                        ?>
                                                        </td>
                                                        <td data-info="title">
                                                        <?php echo number_format($order['items'][0]['Tongtien']).' VND' ?>
                                                
                                                        </td>
                                                        <td data-info="status pending"><?php
                                                        foreach ($order['items'] as $item) {
                                                            $soluong = $item['soluong'];

                                                            echo '<div>' . $soluong . '</div>';
                                                        }
                                                        ?></td>
                                                        <td><a href="#" class="tp-logout-btn">
                                                                <?php echo $order['items'][0]['tinhtrang'] ?>
                                                                
                                                            </a></td>
                                                    </tr>
                                                    <?php

                                                }
                                            }
                                            ?>


                                        </tbody>
                                    </table>
                                <?php } else { ?>
                                    <h3>Không có đơn hàng</h3> <?php } ?>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="nav-notification" role="tabpanel"
                            aria-labelledby="nav-notification-tab">
                            <div class="profile__notification">
                                <div class="profile__notification-top mb-30">
                                    <h3 class="profile__notification-title">My activity settings</h3>
                                    <p>Stay up to date with notification on activity that involves you including
                                        mentions, messages, replies to your bids, new items, sale and administrative
                                        updates </p>
                                </div>
                                <div class="profile__notification-wrapper">
                                    <div class="profile__notification-item mb-20">
                                        <div class="form-check form-switch d-flex align-items-center"><input
                                                class="form-check-input" type="checkbox" role="switch" id="like"><label
                                                class="form-check-label" for="like">Like &amp; Follows
                                                Notifications</label></div>
                                    </div>
                                    <div class="profile__notification-item mb-20">
                                        <div class="form-check form-switch d-flex align-items-center"><input
                                                class="form-check-input" type="checkbox" role="switch" id="post"><label
                                                class="form-check-label" for="post">Post, Comments &amp; Replies
                                                Notifications</label></div>
                                    </div>
                                    <div class="profile__notification-item mb-20">
                                        <div class="form-check form-switch d-flex align-items-center"><input
                                                class="form-check-input" type="checkbox" role="switch" id="new"><label
                                                class="form-check-label" for="new">New Product Notifications</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</section>