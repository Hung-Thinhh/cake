<?php include('../../../web cake/function.php');
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  if (isset($_POST['tongcong'])) {
    $tongcong = $_POST['tongcong'];
    $SDT = $_POST['sdt'];
    $diachi = $_POST['diachi'];
    $ngaythang = date("Y-m-d");
    $result = thanhtoan($diachi, $ngaythang, $SDT, $tongcong, $conn, 24);
    if($result){
      echo 'heheheh';
      $clear=tha();
      if ($clear) {
        echo 'success';
      } else {
          echo 'Xóa giỏ hàng thất bại';
      }
    }else {
      echo 'Xóa được con cặt';
    }
  } else {
    echo "Error eo co tong cong";
  }
};
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Document</title>
  <link rel="stylesheet" href="../../src/css/thanhtoan.css" />
  <script src="https://kit.fontawesome.com/2f8f4ab12a.js" crossorigin="anonymous"></script>
</head>
<form method="post">
  <div class="thanhtoan-con">
    <div class="thanhtoan-main">
      <div class="thanhtoan-head">
        <h1>CAKE&CREAM</h1>
      </div>
      <div class="thanhtoan-tag">
        <a href="###">Giỏ hàng</a>
        <i class="fa-solid fa-chevron-right"></i>
        <span>Thông tin giao hàng</span>
        <i class="fa-solid fa-chevron-right"></i>
        <span>Phương thức thanh toán</span>
      </div>
      <div class="thanhtoan-title">
        <p class="thanhtoan-title-top">Thông tin giao hàng</p>
        <div class="thanhtoan-login">
          <p>Bạn đã có tài khoản?</p>
          <a href="###">Đăng nhập</a>
        </div>
      </div>
      <form>
        <input type="text" name="hoten" id="hoten" placeholder="Họ và tên" require/>
        <div class="group">
          <input type="email" name="email" id="email" placeholder="Email" require/>
          <input type="number" name="sdt" id="sdt" placeholder="Số điện thoại" require/>
        </div>
        <input type="text" name="diachi" id="diachi" placeholder="Nhập Địa chỉ của bạn" require/>
      </form>
      <div class="thanhtoan-btn">
        <a href="###">Giỏ hàng</a>
        <button type="button" class="thanhtoan">Tiếp tục đến phương thức thanh toán</button>
      </div>
    </div>
    <div class="thanhtoan-right">
      <?php $result = laysptronggiohang(); ?>
      <?php
      $total = 0;
      while ($row = $result->fetch_assoc()) {
        $total += $row['gia'] * $row['soluong'];
      ?>

        <div class="thanhtoan-right-top">
          <div class="thanhtoan-product">
            <div class="thanhtoan-product-img">
              <div class="soluong">
                <span><?php echo $row['soluong'] ?></span>
              </div>
            </div>
            <div class="product-name">
              <p><?php echo $row['ten_sp'] ?></p>
              <p><?php echo $row['ten_size'] ?></p>
            </div>
          </div>
          <div class="product-gia">
            <p><?php echo $row['gia'] * $row['soluong'] ?></p>
          </div>
        </div>
      <?php } ?>
      <hr>
      <div class="product-tongcong">
        <p>Tổng cộng</p>
        <p><span><?php echo $total ?></span></p>
        <input name="tongcong" type="hidden" id="tongcong" value="<?php echo $total ?>">
      </div>
    </div>
  </div>
</form>
<script>
  const thanhtoan = document.querySelector('.thanhtoan');
thanhtoan.onclick = function() {
    const formData = new URLSearchParams();
    formData.append('hoten', document.getElementById('hoten').value);
    formData.append('sdt', document.getElementById('sdt').value);
    formData.append('diachi', document.getElementById('diachi').value);
    formData.append('tongcong', document.getElementById('tongcong').value);

    fetch('thanhtoan.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: formData,
        })
        .then(response => response.text())
        .then(data => {
            if (data === 'success') {
                alert('Thanh toán thành công!');
            } else {
                alert('Thanh toán thất bại!');
            }
        })
        .catch(error => console.error('Error:', error));
}

</script>

</html>