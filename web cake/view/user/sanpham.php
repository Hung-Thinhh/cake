<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $id = $_POST['id'];
  $count = $_POST['count'];
  echo $id, $count;
  $result = themvaogiohang($id, $count);
  if ($result && mysqli_affected_rows($conn) > 0) {
    echo 'hahaha';
  } else {
    echo 'huhuhu';
  }
};
?>
<?php
if (isset($_GET['id_sp'])) {
  $id = $_GET['id_sp'];
  $sp = lay1Sp($_GET['id_sp']);
} else {
  header("Location:index.php");
}
?>


<?php
$productId = $sp['id'];
$productName = $sp['ten_sp'];
$productGia = $sp['gia'];
$producTen = $sp['anh'];
$mota = $sp['mota'];

?>
<link rel="stylesheet" href="./src/css/sanpham.css">
<div class="sanpham_info">

  <!-- html space -->


  <div class="sanpham_info_top">
    <div class="info_top_image">
      <div class="info_top_image_list">
        <img src="./src/img/<?php echo $producTen ?>" alt="" />
      </div>
      <div class="info_top_image_full">
        <img src="./src/img/<?php echo $producTen ?>" alt="" />

      </div>
    </div>
    <div class="info_top_right">
      <h2 class="name_sanpham"><?php echo $productName ?></h2>
      <hr />
      <p class="price_sanpham"><?php echo number_format($productGia) . ' VND' ?></p>
      <hr />
      <form id="myForm">
        <div class="count_sanpham">
          <button type="button" class="_plus"><i class="fa-solid fa-minus"></i></button>
          <input class="count_input" type="text" name="count" value="1" />
          <button type="button" class="plus"><i class="fa-solid fa-plus"></i></button>
        </div>
        <input type="hidden" id="id" name="id" value="<?php echo $productId ?>">
        <div class="add_cart">
          <?php
          if (check_login()) { ?>
            <input class='them' type="submit" class="add_cart_title" value="Thêm vào giỏ">
          <?php
          } else { ?>

            <input class='themloii' type="button" class="add_cart_title" value="Thêm vào giỏ">
            <script>
              const themloi = document.querySelector('.themloii');

              themloi.addEventListener('click', () => {
                alert('Hãy đăng nhập để tiếp tục mua sắm !!!');
              })
            </script>
          <?php
          } ?>
        </div>
      </form>
      <div class="painted_sanpham">
        <p class="painted_sanpham_head">Mô tả</p>
        <div class="painted_sanpham_content">
          <?php echo $mota ?>
        </div>
      </div>
    </div>
  </div>
  <!-- html space -->




  <div class="splienquan_info_bot">
    <div class="splienquan_container">
      <p class="splienquan_head">Sản Phẩm Liên Quan</p>
      <div class="splienquan_wrap">

        <?php $all = laysptheoloai(1, 10) ?>
        <?php while ($row = $all->fetch_assoc()) { ?>

          <!-- item -->
          <div class="splienquan_item">
            <div class="pic_container">
              <img src="./src/img/<?php echo $row['anh'] ?>" alt="" />
            </div>
            <div class="namecake">
              <a href="index.php?blocks=sanpham&id_sp=<?php echo $row['id'] ?>"><?php echo $row['ten_sp'] ?></a>
              <p><?php echo $row['gia'] ?></p>
            </div>
          </div>
          <!-- item -->

        <?php
        }
        ?>


      </div>
    </div>
  </div>
</div>

<script src="./src/js/sanpham.js"></script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const myForm = document.getElementById('myForm');
    myForm.addEventListener('submit', function(event) {
      event.preventDefault(); // Ngăn chặn hành vi mặc định của form

      const formData = new FormData(myForm); // Lấy dữ liệu từ form

      fetch('index.php?blocks=sanpham', {
          method: 'POST',
          body: formData
        })
        .then(function(response) {
          if (response.ok) {
            alert('Thêm vào giỏ hàng thành công');
          } else {
            throw new Error('Thêm vào giỏ hàng thất bại');
          }
        })
        .catch(function(error) {
          alert('Có lỗi xảy ra trong quá trình gửi yêu cầu.');
        });
    });
  });
</script>