
<link rel="stylesheet" href="./src/css/giohang.css">
  <div class="cart_container">
    <div class="cart_one">
      <h1>Giỏ hàng của bạn</h1>
      <p>Có x sản phẩm trong giỏ hàng</p>
    </div>
    <div class="menu_cart">
      <div class="cart_two">
        <?php $giohang = laysptronggiohang() ;
        ?>
        <?php while ($row = $giohang->fetch_assoc()) { ?>

         
          <div class="cart_namecake">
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
                  <button type="button" class="drop_item">
                    <i class="fa-solid fa-xmark"></i>
                  </button>
                  <p class="total_price_item">
                  <?php $amount = $row['gia'] * $row['soluong'] ;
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

  function updateTotal() {
    total = 0;
    total_price_item.forEach((item, index) => {
      const quantity = parseInt(countInputs[index].value);
      const price = parseInt(cake_cart_price[index].innerText);
      const subtotal = quantity * price;
      total += subtotal;
      item.innerText = subtotal;
    });
    total_price.innerText = total;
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
    console.log("mới click")
    fetch('thanhtoan.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'searchValue=' + encodeURIComponent(searchValue),
      })
      .then(response => response.text())
      .catch(error => console.error('Error:', error));

  }
</script>


</html>