<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $action = isset($_POST['action']) ? $_POST['action'] : '';

  if ($action === 'login') {
    // Xử lý đăng nhập
    login($conn);
  } elseif ($action === 'register') {
    // Xử lý đăng ký
    register($conn);
  }
}
?>

<link rel="stylesheet" href="http://localhost/cake-1/web%20cake/src/css/header.css">
<script src="https://kit.fontawesome.com/2f8f4ab12a.js" crossorigin="anonymous"></script>
<div class="banhkem fix">
  <div class="cc">
    <p>CAKE&CREAM - Hotline: 0332949096</p>
  </div>
  <div>
    <div class="tim">
      <div class="logo">
        <a href="./">
          <img src="src/img/logo.jpg" alt="">
        </a>
      </div>
      <form action="index.php">
        <div  class="kiem">
          <input type="hidden" name="blocks" value="search">
        <input class="timkim timkim-input" type="text" name="search" placeholder="Tìm kiếm sản phẩm..." />
        <button class="timkim timkim-btn">
          <i class="fa-solid fa-magnifying-glass"></i>
        </button>
        </div>
      </form>
      <?php
      if (check_login()) {
        echo $_COOKIE['user'];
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
                <input type="text" name="username" placeholder="Tên đăng nhập">
                <input name="password" type="text" placeholder="Mật khẩu" require />
                <input type="hidden" name="action" value="login">
                <input class="login_btn" type="submit" name="register" value="Đăng nhập">
          
              </form>
              <div class="foot_login">
                <p>Khách hàng mới? <a href="">Tạo tài khoản</a></p>
                <p>Quên mật khẩu? <a href="">Khôi phục mật khẩu</a></p>
              </div>
            </div>
          </div>
          <div class="signup">
            <div class="signup_wrap">
              <h3>Đăng ký tài khoản</h3>
              <p>Nhập email và mật khẩu của bạn:</p>
              <form action="index.php" method="post">
                <input name="username" type="text" placeholder="tên tài khoản">
                <input name="email" type="email" placeholder="Email" require />
                <input name="password" type="text" placeholder="Mật khẩu" require />
                <input type="hidden" name="action" value="register">

                <input class="signup_btn" type="submit" value="Đăng Ký" />

              </form>
              <div class="foot_login">
                <p>Khách hàng mới? <a href="">Tạo tài khoản</a></p>
                <p>Quên mật khẩu? <a href="">Khôi phục mật khẩu</a></p>
              </div>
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
        <a href="###"> Trang chủ</a>
      </div>
      <div class="menu_item cake">
        <p>Cake&Cream <i class="fa-solid fa-chevron-down"></i></p>
        <div class="cake_more">
          <div class="cake-bd bb">
            <a href="###">Bánh sinh nhật <i class="fa-solid fa-chevron-right"></i></a>
            <div class="cake-more-more">
              <div class="bb">
                <a href="###">Có sẳn tại cửa hàng</a>
              </div>
              <div class="bb">
                <a href="###">Đặt trước 24h-36h</a>
              </div>
            </div>
          </div>
          <div class="bb">
            <a href="###">Phụ kiện sinh nhật</a>
          </div>
        </div>
      </div>
      <div class="menu_item">
        <a href="###">Tin tức & Khuyến mãi</a>
      </div>
      <div class="menu_item">
        <a href="###">Liên hệ</a>
      </div>
      <div class="menu_item">
        <a href="###">Tuyển dụng</a>
      </div>
    </div>
  </div>
</div>

<script src="http://localhost/cake-1/web%20cake/src/js/header.js"></script>