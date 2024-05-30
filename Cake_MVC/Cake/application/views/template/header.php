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
            <p>Cake&Cream <i class="fa-solid fa-chevron-down"></i></p>
            <div class="cake_more">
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
            </div>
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
        <div class="search">
          <form action="index.php">
            <div class="kiem">
              <input type="hidden" name="blocks" value="search">
              <input class="timkim timkim-input" type="text" name="search" placeholder="Tìm kiếm sản phẩm..." />
              <button class="timkim timkim-btn">
                <i class="fa-solid fa-magnifying-glass"></i>
              </button>
            </div>
          </form>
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
                <a class="nav-link dropdown-toggle hidden-arrow  d-flex align-items-center" id="dropdownMenuButton" data-mdb-dropdown-init data-mdb-ripple-init aria-expanded="false">
                 
                  <span><?php echo $this->session->userdata('user')['username']; ?></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdownMenuLink">
                  <li><a class="dropdown-item" href="#">My profile</a></li>
                  <li><a class="dropdown-item" href="#">Settings</a></li>
                  <li><a class="dropdown-item" href="<?php echo base_url('logout') ?>">Logout</a></li>
                </ul>
              </div>
            
               
              </div>
              <div class="cart">
            <a href="<?php echo base_url('cart') ?>" class="show_cart"><i class="fa-solid fa-cart-plus"></i></a>
          </div>
            <?php
          } else {
            header('location:./admin.php');
          }
        } else {
            ?>
            <div class="dk">
              <div class="group_auth">
                <p>
                  <i class="fa-solid fa-user"></i>
                </p>

                <div class="right_auth">
                  <span class="">Hello</span>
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
</body>

</html>