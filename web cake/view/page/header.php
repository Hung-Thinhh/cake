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

<link rel="stylesheet" href="./src/css/header.css">

<div class="banhkem fix">
  <div class="cc">
    <p>CAKE&CREAM - Hotline: 0332949096</p>
  </div>
  <div>
    <div class="tim">
      <div class="logo">
        <a href="">
          <img src="src/img/logo.jpg" alt="">
        </a>
      </div>
      <div class="kiem">
        <input class="timkim timkim-input" type="text" placeholder="Tìm kiếm sản phẩm..." />
        <button class="timkim timkim-btn">
          <i class="fa-solid fa-magnifying-glass"></i>
        </button>
      </div>
      <?php
      if (check_login()) {
        echo '
              Thằng chó rách
            ';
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
        <a href="" class="show_cart"><i class="fa-solid fa-cart-plus"></i> Giỏ hàng</a>
        <div class="cart_container">
          <div class="cart_container_title">
            <p>Giỏ hàng</p>
          </div>
          <?php
          if (!check_login()) {
            echo '
              <div class="cart_state">
              <i class="fa-solid fa-cart-shopping"></i>
              <p>Hiện chưa có sản phẩm</p>
            </div>
              ';
          } else {
            $cart = laysptronggiohang();
            if (mysqli_num_rows($cart) < 1) {
              echo '
              <div class="cart_state">
              <i class="fa-solid fa-cart-shopping"></i>
              <p>Hiện chưa có sản phẩm</p>
            </div>
              ';
            } else {
               ?>
              <?php while ($row = $cart->fetch_assoc()) { ?>
                <!-- item -->
                <div class="have_cart">
                  <div class="cart_img_container">
                    <img src="./src/img/<?php echo $row['anh'] ?>" alt="" />
                  </div>
                  <div class="current_cake">
                    <div class="current_cake_info">
                      <p class="current_cake_name"><?php echo $row['ten_sp'] ?></p>
                      <button class="current_cake_delete"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                    <div>
                      <div class="current_cake_weight">
                        <p><?php echo $row['ten_size'] ?>g</p>
                      </div>
                      <div class="current_cake_count">
                        <p class="cake_count"><?php echo $row['soluong'] ?></p>
                        <p class="current_cake_price"><?php echo $row['gia'] ?></p>
                      </div>

                    </div>

                  </div>
                </div>
                <!-- item -->
              <?php
              }
              ?>
            <?php
            }
            ?>


          <?php
          }
          ?>
          <hr>
          <div class="cart_container_bot">
            <div class="Tong_pay">
              <p class="total_price">Tổng tiền:</p>
              <p class="total_price_Funds">Giá tiền</p>
            </div>
            <div class="cart_btn_container">
              <a class="cart_btn cart_btn_view">Xem giỏ hàng</a>
              <a class="cart_btn cart_btn_pay">Thanh toán</a>
            </div>
          </div>
        </div>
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

<script src="./src/js/header.js"></script>