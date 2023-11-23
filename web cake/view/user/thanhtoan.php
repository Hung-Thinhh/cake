<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $hoten = $_POST['hoten'];
  $sdt = $_POST['sdt'];
  $diachi = $_POST['diachi'];
  $tongcong = $_POST['tongcong'];
  $info_item = $_POST['info_item'];
  $result = thanhtoan($diachi, $sdt, $tongtien, $info_item, $hoten);
  echo $result;
  // if ($result && mysqli_affected_rows($conn) > 0) {
  //   echo 'hahaha';
  // } else {
  //   echo 'huhuhu';
  // }
} else {
  echo 'sahjdkjashdkjashkdjhsad';
}

?>

<link rel="stylesheet" href="./src/css/giohang.css" />
<link rel="stylesheet" href="./src/css/thanhtoan.css" />
<?php $sp ?>
<div class='main'>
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
          
        </div>
        <form>
          <input type="text" name="hoten" id="hoten" placeholder="Họ và tên" require />
          <div class="group">
            <input type="email" name="email" id="email" placeholder="Email" require />
            <input type="number" name="sdt" id="sdt" placeholder="Số điện thoại" require />
          </div>
          <input type="text" name="diachi" id="diachi" placeholder="Nhập Địa chỉ của bạn" require />
        </form>
        <div class="thanhtoan-btn">
          <a href="index.php?blocks=giohang">Giỏ hàng</a>
          <button type="button" class="thanhtoan">Tiếp tục đến phương thức thanh toán</button>
        </div>
      </div>
      <div class="thanhtoan-right">


      </div>
    </div>
  </form>
</div>
<script>
  const thanhtoan = document.querySelector('.thanhtoan');
  const thanhtoan_right = document.querySelector('.thanhtoan-right')
  const mylistItem = localStorage.getItem('mylistItem')
  let info_item_Arr = [];

  document.addEventListener('DOMContentLoaded', function() {
    const add_cart_cake_menu = document.querySelectorAll('.cart_namecake');
    const count = localStorage.getItem('count').split(',');
    const total_price = document.querySelector('.total_S')
    let info_item = {};
    add_cart_cake_menu.forEach((element, index) => {
      info_item = {
        id: element.id,
        count: count[index]
      };
      console.log(info_item)
      element.querySelector('.add_cart_cake_menu').innerHTML = `<p>Số lượng: ${count[index]}</p>`;
      info_item_Arr.push(info_item);

    });
    console.log(info_item_Arr)
    total = 0;
    const total_price_item = document.querySelectorAll('.total_price_item')
    total_price_item.forEach((item, index) => {

      const subtotal = parseInt(item.innerHTML.replace(/\D/g, ''), 10)
      console.log(subtotal)
      total += subtotal;
    });
    total_price.innerText = total.toLocaleString() + ' VND';;
  });

  console.log(mylistItem)
  thanhtoan_right.innerHTML = mylistItem + `<hr>
      <div class="product-tongcong">
        <p>Tổng cộng</p>
        <p class='total_S'></p>
        <input name="tongcong" type="hidden" id="tongcong" value="">
      </div>`
  thanhtoan.onclick = function() {
    const formData = new URLSearchParams(); // Lấy dữ liệu từ form

    const hoten = document.getElementById('hoten').value
    const sdt = document.getElementById('sdt').value
    const diachi = document.getElementById('diachi').value
    if (hoten == '' || sdt == '' || diachi == '') {
      alert('Nhập đủ thông tin');
    } else {
      formData.append('hoten', hoten);
      formData.append('sdt', sdt);
      formData.append('diachi', diachi);
      formData.append('tongcong', parseInt(document.querySelector('.total_S').innerHTML.replace(/\D/g, ''), 10));
      formData.append('info_item', JSON.stringify(info_item_Arr));
     
      event.preventDefault(); // Ngăn chặn hành vi mặc định của form

      var xhr = new XMLHttpRequest();
      xhr.open('POST', 'index.php?blocks=thanhtoan', true);

      xhr.onload = function() {
        if (xhr.status === 200) {
          console.log(xhr.responseText); // In nội dung phản hồi từ server
          console.log(xhr.status); // In mã trạng thái

          alert('Đã đặt hàng thành công');
        } else {
          alert('Đặt hàng lỗi!!!');
          // Xử lý khi có lỗi server (mã trạng thái không phải 200)
        }
      };

      xhr.onerror = function() {
        // Xử lý lỗi (nếu có)
        console.log(xhr.status); // In mã trạng thái lỗi
        console.log(xhr.statusText); // In thông báo lỗi

        document.getElementById('result').innerHTML = 'Có lỗi xảy ra trong quá trình gửi yêu cầu.';
      };

      xhr.send(formData);
      }
  }
</script>