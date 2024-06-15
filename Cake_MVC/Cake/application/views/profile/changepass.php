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
                            <button class="nav-link " id="nav-order-tab" data-bs-toggle="tab"
                                data-bs-target="#nav-order" type="button" role="tab" aria-controls="nav-order"
                                aria-selected="false" tabindex="-1">
                                <a href="/myOrders"><span><i class="fa-regular fa-clipboard"></i></span> My Orders</a>
                            </button>
                            <button class="nav-link active" id="nav-password-tab" data-bs-toggle="tab"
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

                        <?php
                        $message = $this->session->flashdata('message');
                        if ($message) {
                            echo '<h3>'.$message.'</h3>';
                        }
                        ?>

                        <div class="tab-pane fade active show" id="nav-password" role="tabpanel"
                            aria-labelledby="nav-password-tab">
                            <div class="profile__password">
                                <form action="<?php echo base_url('changepass') ?>" method="POST">
                                    <div class="row">
                                        <div class="col-xxl-12">
                                            <div class="tp-profile-input-box">
                                                <div class="tp-contact-input"><input name="old_pass" id="old_pass"
                                                        type="password" require></div>
                                                <div class="tp-profile-input-title"><label for="old_pass">Old
                                                        Password</label></div>
                                            </div>
                                        </div>
                                        <div class="col-xxl-6 col-md-6">
                                            <div class="tp-profile-input-box">
                                                <div class="tp-profile-input"><input name="new_pass" id="new_pass"
                                                        type="password" require></div>
                                                <div class="tp-profile-input-title"><label for="new_pass">New
                                                        Password</label></div>
                                            </div>
                                        </div>
                                        <div class="col-xxl-6 col-md-6">
                                            <div class="tp-profile-input-box">
                                                <div class="tp-profile-input"><input name="con_new_pass"
                                                        id="con_new_pass" type="password" require></div>
                                                <div class="tp-profile-input-title"><label for="con_new_pass">Confirm
                                                        Password</label></div>
                                            </div>
                                        </div>
                                        <div class="col-xxl-6 col-md-6">
                                            <div class="profile__btn"><button type="submit"
                                                    class="tp-btn">Update</button></div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</section>