
<?php include('../../../web cake/function.php') ;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
 
  $id = $_POST['id'];
  $count = $_POST['count'];
  $result = themvaogiohang($id, $count,$conn);
  if($result && mysqli_affected_rows($conn) > 0){
    echo 'hahaha';
  }else{
    echo 'huhuhu';
  }
};
?>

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
        $sp = mysqli_fetch_assoc($sps);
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
                $size = $sp['ten_size'];
            ?>
    <div class="sanpham_info">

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
         <form id="myForm">
         <div class="count_sanpham">
            <button type="button" class="_plus"><i class="fa-solid fa-minus"></i></button>
            <input class="count_input" type="text" name="count" value="1" />
            <button type="button" class="plus"><i class="fa-solid fa-plus"></i></button>
          </div>
          <input type="hidden" id="id" name="id" value="<?php echo $productId?>">
          <div class="add_cart">
            <input type="submit" class="add_cart_title" value="Thêm vào giỏ">
          </div>
         </form>
          <div class="painted_sanpham">
            <p class="painted_sanpham_head">Mô tả</p>
            <div class="painted_sanpham_content">
            <?php echo $mota?>
            </div>
          </div>
        </div>
      </div>
               <!-- html space -->

         
            
     
      <div class="splienquan_info_bot">
        <div class="splienquan_container">
          <p class="splienquan_head">Sản Phẩm Liên Quan</p>
          <div class="splienquan_wrap">

            <?php $all= laysptheoloai(1,10)?>
            <?php while ($row = $all->fetch_assoc()){?>

              <!-- item -->
            <div class="splienquan_item">
              <div class="pic_container">
                <img src="../../src/img/<?php echo $row['anh']?>" alt="" />
              </div>
              <div class="namecake">
                <a href="sanpham.php?id_sp=<?php echo $row['id']?>"><?php echo $row['ten_sp']?></a>
                <p><?php echo $row['gia']?></p>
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
    <?php include('..//page//footer.php');?>
    <script src="../../src/js/sanpham.js"></script>
  </body>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  $(document).ready(function() {
  $('#myForm').submit(function(event) {
    event.preventDefault(); // Ngăn chặn hành vi mặc định của form

    var formData = $(this).serialize(); // Lấy dữ liệu từ form

    $.ajax({
      type: 'POST',
      url: 'sanpham.php', // Đường dẫn đến tệp PHP xử lý yêu cầu
      data: formData,
      success: function(response, textStatus, jqXHR) {
        console.log(response); // In nội dung phản hồi từ server
        console.log(jqXHR.status); // In mã trạng thái

        if (jqXHR.status === 200) {
          
            alert('Thêm vào giỏ hàng thành công');
         
        } else {
          alert('Thêm vào giỏ hàng thất bại');
          // Xử lý khi có lỗi server (mã trạng thái không phải 200)
        }
      },
      error: function(jqXHR, textStatus, errorThrown) {
        // Xử lý lỗi (nếu có)
        console.log(jqXHR.status); // In mã trạng thái lỗi
        console.log(textStatus); // In thông báo lỗi
        console.log(errorThrown); // In thông báo lỗi chi tiết

        $('#result').html('Có lỗi xảy ra trong quá trình gửi yêu cầu.');
      }
    });
  });
});
</script>
</html>