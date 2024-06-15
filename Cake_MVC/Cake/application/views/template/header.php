<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <script src="https://kit.fontawesome.com/0a44fda8eb.js" crossorigin="anonymous"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet" />
  <!-- MDB -->
  <link rel="stylesheet" type="text/css" href="<?php echo base_url('/') ?>/MDB/css/mdb.min.css">
  <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> -->
  <link rel="stylesheet" type="text/css" href="<?php echo base_url('/') ?>/public/css/cliend/header.css">
  <link rel="stylesheet" type="text/css" href="<?php echo base_url('/') ?>/public/css/cliend/main.css">
  <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> -->
</head>

<body>
  <div class="banhkem fix">


    <div>
      <div class="tim">
        <div class="logo">
          <a href="<?php echo base_url('/') ?>">
            <img src="<?php echo base_url('/') ?>/public/img/img/logo.png" alt="">
          </a>
        </div>
        <div class="menu">
          <div class="menu_item cake">
            <a href="<?php echo base_url('collection')?>">Cake&Cream </a>
            <!-- <div class="cake_more">
              <div class="cake-bd bb">
                <a href="index.php?blocks=menusp&fill=banhsinhnhat">Bánh sinh nhật</a>

              </div>
              <div class="bb">
                <a href="index.php?blocks=menusp&fill=phukien">Phụ kiện sinh nhật</a>
              </div>
              <div class="bb">
                <a href="index.php?blocks=menusp&fill=sanphamnoibat">Sản phẩm nổi bật</a>
              </div>
              <div class="bb">
                <a href="index.php?blocks=menusp&fill=tatcasanpham">Tất cả sản phẩm</a>
              </div>
            </div> -->
          </div>
          <div class="menu_item">
            <a href="index.php?blocks=thongtin">Tin tức & Khuyến mãi</a>
          </div>
          <div class="menu_item">
            <a href="index.php?blocks=thongtin">Liên hệ</a>
          </div>
          <div class="menu_item">
            <a href="index.php?blocks=thongtin">Tuyển dụng</a>
          </div>
        </div>
        <div class="col-xxl-4 d-none d-xxl-block">
          <div class="tp-header-search-5">
            <form  action="<?php echo base_url('/search') ?>" method="GET">
              <div class="tp-header-search-input-box-5">
                <div class="tp-header-search-input-5"><input type="text" placeholder="Search for products keywords ..."
                    value="" name="keyword"><span class="tp-header-search-icon-5"><svg width="18" height="18" viewBox="0 0 18 18"
                      fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path
                        d="M8.11111 15.2222C12.0385 15.2222 15.2222 12.0385 15.2222 8.11111C15.2222 4.18375 12.0385 1 8.11111 1C4.18375 1 1 4.18375 1 8.11111C1 12.0385 4.18375 15.2222 8.11111 15.2222Z"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path d="M16.9995 17L13.1328 13.1333" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg></span></div><button type="submit">Search</button>
              </div>
            </form>
          </div>
        </div>
        <?php
        if ($this->session->userdata('user')) {


          // if (mysqli_fetch_assoc($result)['quyen'] == 1) {
          if (true) {
            ?>


            


            <div class="dk">
              <div class="group_auth">
                <p>
                  <i class="fa-solid fa-user"></i>
                </p>
                <div class="dropdown group_auth">
                  <a class="nav-link dropdown-toggle hidden-arrow  d-flex align-items-center" id="dropdownMenuButton"
                    data-mdb-dropdown-init data-mdb-ripple-init aria-expanded="false">

                    <span><?php echo $this->session->userdata('user')['username']; ?></span>
                  </a>
                  <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdownMenuLink">
                    <li><a class="dropdown-item" href="<?php echo base_url('profile') ?>">My profile</a></li>
                    <li><a class="dropdown-item" href="<?php echo base_url('profile/changepass') ?>">Change Password</a></li>
                    <?php if($this->session->userdata('user')['quyen'] == '0'){?>

                      <li><a class="dropdown-item" href="<?php echo base_url('dashboard') ?>">Admin</a></li>
                    <?php } ?>
                    <li><a class="dropdown-item" href="<?php echo base_url('logout') ?>">Logout</a></li>
                  </ul>
                </div>


              </div>
              <div class="cart">
                <a href="<?php echo base_url('cart') ?>" class="show_cart"><i class="fa-solid fa-cart-plus"></i></a>
              </div>
              <?php
              
            // header('location:./admin.php');
          }
        } else {
          ?>
          
            <div class="dk">
              <div class="group_auth">
                <p>
                  <i class="fa-solid fa-user"></i>
                </p>

                <div class="right_auth">
                  <a href="/login" class="dangnhap">Đăng nhập</a>
                </div>
              </div>

            </div>
            <?php
           
        }
        ?>

        </div>
        

        </div>

      </div>
    </div>
  </div>
  </div>
</body>

</html>