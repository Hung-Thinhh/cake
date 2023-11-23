<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $id = $_POST['id'];
  $result = xoagiohang($id);
  if ($result && mysqli_affected_rows($conn) > 0) {
    echo 'hahaha';
  } else {
    echo 'huhuhu';
  }
} else {
  echo 'sahjdkjashdkjashkdjhsad';
}

?>

<link rel="stylesheet" href="./src/css/giohang.css">
<?php
  if(check_login()){
    $giohang = laysptronggiohang();
    $count = mysqli_num_rows($giohang);
    ?>
<div class="cart_container">
  <div class="cart_one">
    <h1>Giỏ hàng của bạn</h1>
    <p>Có <?php echo $count ?> sản phẩm trong giỏ hàng</p>
  </div>
  <div class="menu_cart">
    <div class="cart_two">

      <?php while ($row = $giohang->fetch_assoc()) { ?>


        <div class="cart_namecake" id="<?php echo $row['id']?>">
          <div class="pic_cart_namecake">
            <div class="pic_cart_img">
              <img src="./src/img/<?php echo $row['anh'] ?>" alt="" />
            </div>
            <div class="name_price_cake">
              <div class="name_price_cake_child1">
                <p class="cake_cart_name">
                  <?php echo $row['ten_sp'] ?>
                </p>
                <p class="cake_cart_price">
                  <?php echo number_format($row['gia']) . ' VND' ?>
                </p>
                <div class="add_cart_cake_menu">
                  <button class="_plus"><i class="fa-solid fa-minus"></i></button>
                  <input type="text" class="add_item" value="<?php echo $row['soluong'] ?>" />
                  <button class="plus"><i class="fa-solid fa-plus"></i></button>
                </div>
              </div>
              <div class="name_price_cake_child2">
                <form id="myForm" action="GET">
                  <input type="hidden" name="id" value="<?php echo $row['id'] ?>">
                  <button type="submit" class="drop_item">
                    <i class="fa-solid fa-xmark"></i>
                  </button>
                </form>
                <p class="total_price_item">
                  <?php $amount = $row['gia'] * $row['soluong'];
                  echo number_format($amount) . ' VND'
                  ?>
                </p>
              </div>
            </div>
          </div>
        </div>


      <?php
      }
      ?>
      <div class="price_cake">
        <div class="ghichu_big">
          <div class="ghichu_big_child">
            <div class="ghichudon">Ghi chú đơn hàng</div>
            <div class="ghichu_small">
              <textarea placeholder="Ghi chú"></textarea>
            </div>
          </div>
        </div>

        <div class="ghichu_right">
          <div class="ghichu_big_head">Chính sách mua hàng</div>
          <div>
            <p>
              - Vui lòng kiểm tra kỹ sản phẩm và số lượng trước khi nhận hàng
              thanh toán
            </p>
            <p>- Liên hệ hotline 0332949096 để được tư vấn chi tiết</p>
            <p>
              - Sản phẩm sale Bánh của tháng chỉ áp dụng khi mua tại cửa hàng
            </p>
          </div>
        </div>
      </div>
    </div>
    <div class="cart_three">
      <h1>Thông tin đơn hàng</h1>
      <hr />
      <div class="tongtien">
        <p>Tổng tiền :</p>
        <div class="money">Giá tiền</div>
      </div>
      <hr />
      <div class="cart_ghichu">
        <p>Phí vận chuyển sẽ được tính ở trang thanh toán.</p>
        <p>Bạn cũng có thể nhập mã giảm giá ở trang thanh toán.</p>
        <button type="submit" class="abate">THANH TOÁN</button>
        <div class="back">
          <a href="">
            <i class="fa-solid fa-reply"></i>
            Tiếp tục mua hàng
          </a>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
<script>
  const countInputs = document.querySelectorAll('.add_item');
  const _plusButtons = document.querySelectorAll('._plus');
  const plusButtons = document.querySelectorAll('.plus');
  const total_price_item = document.querySelectorAll('.total_price_item');
  const total_price = document.querySelector('.money');
  const cake_cart_price = document.querySelectorAll('.cake_cart_price');
  let total = 0;
  const thanh_toan = document.querySelector('.abate');

  const del_btn = document.querySelectorAll('#myForm');

  function updateTotal() {
    total = 0;
    total_price_item.forEach((item, index) => {
      const quantity = parseFloat(countInputs[index].value.replace(/[^0-9.-]+/g, ""));
      const price = parseFloat(cake_cart_price[index].innerText.replace(/[^0-9.-]+/g, ""));
      const subtotal = quantity * price;
      total += subtotal;
      item.innerText = subtotal.toLocaleString() + ' VND';
    });
    total_price.innerText = total.toLocaleString() + ' VND';;
  }

  countInputs.forEach((countInput, index) => {
    countInput.addEventListener("input", function() {
      if (parseInt(this.value) <= 1) {
        _plusButtons[index].style.display = "none";
      } else {
        _plusButtons[index].style.display = "block";
      }
      updateTotal();
    });

    plusButtons[index].addEventListener('click', function() {
      const current = Number(countInput.value);
      countInput.value = current + 1;
      _plusButtons[index].style.display = 'block';
      updateTotal();
    });

    _plusButtons[index].addEventListener('click', function() {
      const current = Number(countInput.value);
      if (current > 1) {
        countInput.value = current - 1;
      } else {
        _plusButtons[index].style.display = 'none';
      }
      updateTotal();
    });
  });

  updateTotal();
  thanh_toan.onclick = function() {
    const items = document.querySelectorAll('.cart_namecake')
    


    if (items.length < 1) {
      alert('Không có sản phẩm');
    } else {
      let html = '';
      const add_item = document.querySelectorAll('.add_item')
    let count = [];
    add_item.forEach(item => {
      count.push(item.value);
    });
    localStorage.setItem('count', count);

      items.forEach((item) => {
        html += item.outerHTML;
      });
      localStorage.setItem('mylistItem', html);
      console.log("mới click")
      window.location.href = 'index.php?blocks=thanhtoan';
    }
  }

  for (const del of del_btn) {
    del.addEventListener('submit', function(event) {
      event.preventDefault(); // Ngăn chặn hành vi mặc định của form

      var formData = new FormData(this); // Lấy dữ liệu từ form
      var xhr = new XMLHttpRequest();
      xhr.open('POST', 'index.php?blocks=giohang', true);

      xhr.onload = function() {
        if (xhr.status === 200) {
          console.log(xhr.responseText); // In nội dung phản hồi từ server
          console.log(xhr.status); // In mã trạng thái

          alert('Xoá giỏ hàng thành công');
          document.querySelector('.cart_two').removeChild(del.parentElement.parentElement.parentElement.parentElement);
        } else {
          alert('Không xoá được');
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
    });
  }
</script>
    <?php
  }

  else{
    ?>
    <div class="cart_container">
    <div class="cart_one">
    <h1>Bạn chưa có giỏ hàng</h1>
    <p>Hãy đăng nhập</p>
  </div>
    </div>
    <?php
  }
?>




</html>