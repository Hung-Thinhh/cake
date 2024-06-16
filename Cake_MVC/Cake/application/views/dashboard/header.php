<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet" />
    <!-- MDB -->
    <link rel="stylesheet" type="text/css" href="../../MDB/css/mdb.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('/') ?>/public/css/dashboard/header.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
          .logo{
    text-align: center;
    flex: 0 0 auto;
    width: 16.66666667%;
}
.logo a{
    display: block;
    width: 100%;

}
img {
    width: 60%;
}
.tieude{
    height: 100px;
}
    </style>
</head>



<body>
    <script src="MDB/js/mdb.umd.min.js"></script>

    <!--Main Navigation-->
    <header>

        <nav id="sidebarMenu" class="d-lg-block sidebar bg-white collapse " data-mdb-collapse-initialized="true"
            style="margin-top: 50px;">
            <div class="position-sticky">
                <div class="list-group list-group-flush mx-3 mt-4">
                    <a href="/dashboard" class="list-group-item list-group-item-action py-2 <?php echo $this->uri->segment(1) == 'dashboard' ? 'active':''?>"
                        data-mdb-ripple-init="" aria-current="true">
                        <i class="fas fa-tachometer-alt fa-fw me-3"></i><span>Trang Chủ</span>
                    </a>
                    <a href="/product" class="list-group-item list-group-item-action py-2 <?php echo $this->uri->segment(1) == 'product' ? 'active':''?>" data-mdb-ripple-init=""
                                    aria-current="true">
                                    <i class="fas fa-tachometer-alt fa-fw me-3"></i><span>Sản Phẩm</span>
                                </a>
                    <!-- <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                            <div data-mdb-collapse-init class="accordion-button collapsed" data-mdb-toggle="collapse"
                                data-mdb-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                <a href="/product" class="list-group-item list-group-item-action py-2 <?php echo $this->uri->segment(1) == 'product' ? 'active':''?>" data-mdb-ripple-init=""
                                    aria-current="true">
                                    <i class="fas fa-tachometer-alt fa-fw me-3"></i><span>Product</span>
                                </a>
                            </div>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                            data-mdb-parent="#accordionExample">
                            <a href="/product" class="list-group-item list-group-item-action py-2 "
                                data-mdb-ripple-init="">
                                <i class="fas fa-chart-area fa-fw me-3"></i><span></span>
                                Bánh
                            </a>
                        </div>
                    </div> -->
                    <a href="/loai" class="list-group-item list-group-item-action py-2 <?php echo $this->uri->segment(1) == 'loai' ? 'active':''?> " data-mdb-ripple-init="">
                        <i class="fas fa-chart-area fa-fw me-3"></i><span>Loại </span>
                    </a>
                    <!-- <a href="#" class="list-group-item list-group-item-action py-2" data-mdb-ripple-init="" style=""><i
                            class="fas fa-lock fa-fw me-3"></i><span>Password</span></a>
                    <a href="#" class="list-group-item list-group-item-action py-2" data-mdb-ripple-init="" style=""><i
                            class="fas fa-chart-line fa-fw me-3"></i><span>Analytics</span></a>
                    <a href="#" class="list-group-item list-group-item-action py-2 ripple-surface"
                        data-mdb-ripple-init="" style="min-width: 208px;">
                        <i class="fas fa-chart-pie fa-fw me-3"></i><span>SEO</span>
                        <div class="ripple-wave active"
                            style="left: -19.2085px; top: -100.209px; height: 230.417px; width: 230.417px; transition-delay: 0s, 250ms; transition-duration: 500ms, 250ms;">
                        </div>
                        <div class="ripple-wave active"
                            style="left: -31.2765px; top: -107.277px; height: 242.553px; width: 242.553px; transition-delay: 0s, 250ms; transition-duration: 500ms, 250ms;">
                        </div>
                    </a> -->
                    <a href="/donhang" class="list-group-item list-group-item-action py-2 ripple-surface <?php echo $this->uri->segment(1) == 'donhang' ? 'active':''?>"
                        data-mdb-ripple-init="" style="min-width: 208px;"><i
                            class="fas fa-chart-bar fa-fw me-3"></i><span>Đơn Hàng</span>
                        <div class="ripple-wave active"
                            style="left: -119.906px; top: -147.906px; height: 329.812px; width: 329.812px; transition-delay: 0s, 250ms; transition-duration: 500ms, 250ms;">
                        </div>
                    </a>
                    <!-- <a href="#" class="list-group-item list-group-item-action py-2 ripple-surface"
                        data-mdb-ripple-init="" style="min-width: 208px;"><i
                            class="fas fa-globe fa-fw me-3"></i><span>International</span>
                        <div class="ripple-wave active"
                            style="left: -107.878px; top: -152.878px; height: 319.756px; width: 319.756px; transition-delay: 0s, 250ms; transition-duration: 500ms, 250ms;">
                        </div>
                    </a>
                    <a href="#" class="list-group-item list-group-item-action py-2" data-mdb-ripple-init="" style=""><i
                            class="fas fa-building fa-fw me-3"></i><span>Partners</span></a>
                    <a href="#" class="list-group-item list-group-item-action py-2" data-mdb-ripple-init="" style=""><i
                            class="fas fa-calendar fa-fw me-3"></i><span>Calendar</span></a> -->
                    <a href="user" class="list-group-item list-group-item-action py-2 <?php echo $this->uri->segment(1) == 'user' ? 'active':''?>" data-mdb-ripple-init="" style=""><i
                            class="fas fa-users fa-fw me-3"></i><span>Người dùng</span></a>
                    <!-- <a href="#" class="list-group-item list-group-item-action py-2" data-mdb-ripple-init="" style=""><i
                            class="fas fa-money-bill fa-fw me-3"></i><span>Sales</span></a> -->
                </div>
            </div>
        </nav>
        <!-- Navbar -->
        <nav id="main-navbar" class="navbar navbar-expand-lg navbar-light bg-white fixed-top tieude">
            <!-- Container wrapper -->
            <div class="container-fluid px-5">
                <!-- Toggle button -->
                <button class="navbar-toggler" type="button" data-mdb-collapse-init data-mdb-target="#sidebarMenu"
                    aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="fas fa-bars"></i>
                </button>

                <!-- Brand -->
                <div class="logo">
          <a href="<?php echo base_url('/') ?>">
            <img src="<?php echo base_url('/') ?>/public/img/img/logo.png" alt="">
          </a>
        </div>
                <!-- Search form -->
                <!-- <form class="d-none d-md-flex input-group w-auto my-auto">
                    <input autocomplete="off" type="search" class="form-control rounded"
                        placeholder='' style="min-width: 225px" />
                    <span class="input-group-text border-0"><i class="fas fa-search"></i></span>
                </form> -->

                <!-- Right links -->
                <ul class="navbar-nav ms-auto d-flex flex-row">
                    <!-- Notification dropdown -->
                    <!-- <li class="nav-item dropdown">
                        <a class="nav-link me-3 me-lg-0 dropdown-toggle hidden-arrow" href="#"
                            id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-bell"></i>
                            <span class="badge rounded-pill badge-notification bg-danger">1</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdownMenuLink">
                            <li><a class="dropdown-item" href="#">Some news</a></li>
                            <li><a class="dropdown-item" href="#">Another news</a></li>
                            <li>
                                <a class="dropdown-item" href="#">Something else</a>
                            </li>
                        </ul>
                    </li> -->


                    <!-- <li class="nav-item">
                    <div class="dropdown ">
                        <a class=" dropdown-toggle hidden-arrow" id="dropdownMenuButton" data-mdb-dropdown-init data-mdb-ripple-init aria-expanded="false">
                            <p>
                            <img src="https://mdbootstrap.com/img/Photos/Avatars/img (31).jpg" class="rounded-circle" height="22" alt="" loading="lazy" />
                            <span><?php echo $this->session->userdata('user')['username']; ?></span>
                            </p>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdownMenuLink">
                            <li><a class="dropdown-item" href="#">My profile</a></li>
                            <li><a class="dropdown-item" href="#">Settings</a></li>
                            <li><a class="dropdown-item" href="<?php echo base_url('logout') ?>">Logout</a></li>
                        </ul>
                    </div>
                    </li> -->
                    <!-- Avatar -->
                    <li class="nav-item ">
                        <div class="dropdown">
                            <a class="nav-link dropdown-toggle hidden-arrow  d-flex align-items-center"
                                id="dropdownMenuButton" data-mdb-dropdown-init data-mdb-ripple-init
                                aria-expanded="false">
                                <img src="https://mdbootstrap.com/img/Photos/Avatars/img (31).jpg"
                                    class="rounded-circle" height="22" alt="" loading="lazy" />
                                <span><?php echo $this->session->userdata('user')['username']; ?></span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdownMenuLink">
                                <li><a class="dropdown-item" href="<?php echo base_url('profile') ?>">My profile</a></li>
                                <li><a class="dropdown-item" href="<?php echo base_url('profile/changepass') ?>">Change Password</a></li>
                                <li><a class="dropdown-item" href="<?php echo base_url('logout') ?>">Logout</a></li>
                            </ul>
                        </div>
                    </li>


                </ul>
            </div>
            <!-- Container wrapper -->
        </nav>
        <!-- Navbar -->
    </header>

</body>
<script>
    if(<?php echo $this->uri->segment(1) == 'product'?>){
        console.log('ok');
    }
</script>

</html>