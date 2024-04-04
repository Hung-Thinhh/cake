<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $action = isset($_POST['action']) ? $_POST['action'] : '';

  if ($action === 'login') {
    // Xử lý đăng nhập
    if (login($conn)) {
      // header('location:./index.php');
    }
  } elseif ($action === 'register') {
    // Xử lý đăng ký
    register($conn);
  }
}
?>

<link rel="stylesheet" href="http://localhost/cake/web%20cake/src/css/header.css">
<script src="https://kit.fontawesome.com/2f8f4ab12a.js" crossorigin="anonymous"></script>
<div class="banhkem fix">
  <!-- <div class="cc">
    <p>CAKE&CREAM - Hotline: 0332949096</p>
  </div> -->
  <div>
    <div class="tim">
      <div class="logo">
        <a href="./">
          <img src="src/img/logo.png" alt="">
        </a>
      </div>
      <form action="index.php">
        <div class="kiem">
          <input type="hidden" name="blocks" value="search">
          <input class="timkim timkim-input" type="text" name="search" placeholder="Tìm kiếm sản phẩm..." />
          <button class="timkim timkim-btn">
            <i class="fa-solid fa-magnifying-glass"></i>
          </button>
        </div>
      </form>
      <?php
      if (check_login()) {
        $result = check_login();

        if (mysqli_fetch_assoc($result)['quyen'] == 1) {
          echo $_COOKIE['user'];
          echo '<div class="logout">
          <a href="index.php?blocks=donhang" class="logout_big">Đơn hàng</a>
            <a href="index.php?dangxuat=1" class="logout_big">Đăng Xuất</a>
            </div>';
        } else {
          header('location:./admin.php');
        }
      } else {
        echo '
            <div class="dk">
          <p>
            <i class="fa-solid fa-user"></i>
            <a href="" class="dangnhap"> Đăng nhập</a>/<a href="" class="dangky">Đăng ký</a>
          </p>
          <div class="login">
            <div class="signup_wrap">
              <h3>Đăng nhập tài khoản</h3>
              <p>Nhập email và mật khẩu của bạn:</p>
              <form action="index.php" method="post">
                <input type="text" name="username" placeholder=" Tên Đăng Nhập">
                <input name="password" type="password" placeholder="Mật Khẩu" require />
                <input type="hidden" name="action" value="login">
                <input class="login_btn" type="submit" name="register" value="Đăng Nhập">
          
              </form>
            </div>
          </div>
          <div class="signup">
            <div class="signup_wrap">
              <h3>Đăng ký tài khoản</h3>
              <p>Nhập email và mật khẩu của bạn:</p>
              <form action="index.php" method="post">
                <input name="username" type="text" placeholder="Tên Tài Khoản">
                <input name="email" type="email" placeholder="Email" require />
                <input name="password" type="password" placeholder="Mật khẩu" require />
                <input type="hidden" name="action" value="register">

                <input class="signup_btn" type="submit" value="Đăng Ký" />

              </form>
            </div>
          </div>
        </div>
            ';
      }
      ?>
      <div class="cart">
        <a href="index.php?blocks=giohang" class="show_cart"><i class="fa-solid fa-cart-plus"></i> Giỏ hàng</a>
      </div>

    </div>
    <div class="menu">
      <div class="menu_item">
        <a href="index.php"> Trang chủ</a>
      </div>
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
  </div>
</div>

<script src="http://localhost/cake/web%20cake/src/js/header.js"></script>