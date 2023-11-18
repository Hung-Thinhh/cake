<?php include('../../../web cake/function.php') ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link href='https://fonts.googleapis.com/css?family=Quicksand' rel='stylesheet'>
    <link rel="stylesheet" href="../../src/css/sanpham.css" />
    <link rel="stylesheet" href="../../src/css/footer.css" />
    <link rel="stylesheet" href="../../src/css/header.css" />
    <script
      src="https://kit.fontawesome.com/2f8f4ab12a.js"
      crossorigin="anonymous"></script>
  </head>
  <body>
    <?php include('..//page//header.php');?>

    
    <?php 
    if (isset($_GET['id_sp'])) {
        $id = $_GET['id_sp'];
        $sps = lay1Sp($_GET['id_sp']); 
    } else {
        header("Location:index.php");
    }
?>


    <div class="sanpham_info">
    <?php foreach ($sps as $sp) {
                $productId = $sp['id'];
                $productName = $sp['ten_sp'];
                $productGia = $sp['gia'];
                $producTen = $sp['anh'];
                $mota = $sp['mota'];
                $size = $sp['ten_size'];
            ?>

               <!-- html space -->

              
               <div class="sanpham_info_top">
        <div class="info_top_image">
          <div class="info_top_image_list">
            <img src="../../src/img/<?php echo $producTen?>" alt="" />
          </div>
          <div class="info_top_image_full">
            <img src="../../src/img/<?php echo $producTen?>" alt="" />

            <i class="fa-solid fa-expand"></i>
          </div>
        </div>
        <div class="info_top_right">
          <h2 class="name_sanpham"><?php echo $productName?></h2>
          <hr />
          <p class="price_sanpham"><?php echo $productGia?>đ</p>
          <hr />
          <div class="sizecake">
            <div><?php echo $size?></div>
          </div>
          <div class="count_sanpham">
            <button><i class="fa-solid fa-minus"></i></button>
            <input type="text" value="1" />
            <button><i class="fa-solid fa-plus"></i></button>
          </div>
          <div class="add_cart">
            <span class="add_cart_title">Thêm vào giỏ</span>
          </div>
          <div class="painted_sanpham">
            <p class="painted_sanpham_head">Mô tả</p>
            <div class="painted_sanpham_content">
            <?php echo $mota?>
            </div>
          </div>
        </div>
      </div>
               <!-- html space -->

            <?php
            }
        ?>
      <div class="splienquan_info_bot">
        <div class="splienquan_container">
          <p class="splienquan_head">Sản Phẩm Liên Quan</p>
          <div class="splienquan_wrap">
            <div class="splienquan_item">
              <div class="pic_container">
                <img src="../../src/img/banh10.png" alt="" />
              </div>
              <div class="namecake">
                <a href="###">tên bánh</a>
                <p>Giá bánh</p>
              </div>
            </div>
            <div class="splienquan_item">
              <div class="pic_container">
                <img src="../../src/img/banh10.png" alt="" />
              </div>
              <div class="namecake">
                <a href="###">tên bánh</a>
                <p>Giá bánh</p>
              </div>
            </div>
            <div class="splienquan_item">
              <div class="pic_container">
                <img src="../../src/img/banh10.png" alt="" />
              </div>
              <div class="namecake">
                <a href="###">tên bánh</a>
                <p>Giá bánh</p>
              </div>
            </div>
            <div class="splienquan_item">
              <div class="pic_container">
                <img src="../../src/img/banh10.png" alt="" />
              </div>
              <div class="namecake">
                <a href="###">tên bánh</a>
                <p>Giá bánh</p>
              </div>
            </div>
            <div class="splienquan_item">
              <div class="pic_container">
                <img src="../../src/img/banh10.png" alt="" />
              </div>
              <div class="namecake">
                <a href="###">tên bánh</a>
                <p>Giá bánh</p>
              </div>
            </div>
            <div class="splienquan_item">
              <div class="pic_container">
                <img src="../../src/img/banh10.png" alt="" />
              </div>
              <div class="namecake">
                <a href="###">tên bánh</a>
                <p>Giá bánh</p>
              </div>
            </div>
            <div class="splienquan_item">
              <div class="pic_container">
                <img src="../../src/img/banh10.png" alt="" />
              </div>
              <div class="namecake">
                <a href="###">tên bánh</a>
                <p>Giá bánh</p>
              </div>
            </div>
            <div class="splienquan_item">
              <div class="pic_container">
                <img src="../../src/img/banh10.png" alt="" />
              </div>
              <div class="namecake">
                <a href="###">tên bánh</a>
                <p>Giá bánh</p>
              </div>
            </div>
            <div class="splienquan_item">
              <div class="pic_container">
                <img src="../../src/img/banh10.png" alt="" />
              </div>
              <div class="namecake">
                <a href="###">tên bánh</a>
                <p>Giá bánh</p>
              </div>
            </div>
            <div class="splienquan_item">
              <div class="pic_container">
                <img src="../../src/img/banh10.png" alt="" />
              </div>
              <div class="namecake">
                <a href="###">tên bánh</a>
                <p>Giá bánh</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php include('..//page//footer.php');?>
  </body>
</html>
