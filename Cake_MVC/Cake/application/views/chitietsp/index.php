


<?php
$productId = $product->id;
$productName = $product->ten_sp;
$productGia = $product->gia;
$producTen = $product->anh;
$mota = $product->mota;

?>
<link rel="stylesheet" href="../../../public/css/cliend/chitietsp.css">
<div class="container">
    <div class="sanpham_info">

<!-- html space -->


<div class="sanpham_info_top">
    <div class="info_top_image">
        <div class="info_top_image_list">
            <img src="../../../public/img/img/<?php echo $producTen ?>" alt="" />
        </div>
        <div class="info_top_image_full">
            <img src="../../../public/img/img/<?php echo $producTen ?>" alt="" />

        </div>
    </div>
    <div class="info_top_right">
        <h2 class="name_sanpham"><?php echo $productName ?></h2>
        <div class="rating d-flex">
            <div class="stt">In stock</div>
            <div class="star">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-solid fa-star-half-stroke"></i>
                        </div>
                    <span>2 Đánh giá</span></div>
        <p class="price_sanpham"><?php echo number_format($productGia) . ' VND' ?></p>
        <form id="myForm">
            <div class="soluong">
                <p>Số Lượng</p>
            <div class="group-btn d-flex">
            <div class="count_sanpham">
                <button type="button" class="_plus"><i class="fa-solid fa-minus"></i></button>
                <input class="count_input" type="text" name="count" value="1" />
                <button type="button" class="plus"><i class="fa-solid fa-plus"></i></button>
            </div>
            <div class="add_cart">
                <?php
                if (isset($_COOKIE['user'])) { ?>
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
            </div>
            </div>
            <div class="mua">
                Mua Ngay
            </div>
            
            <input type="hidden" id="id" name="id" value="<?php echo $productId ?>">
            
        </form>
        <div class="painted_sanpham">
            <p class="painted_sanpham_head">Mô tả</p>
            <div class="painted_sanpham_content">
                <?php echo $mota ?>
            </div>
        </div>
    </div>
</div>
<!-- Tabs navs -->
<ul class="nav nav-tabs nav-justified mb-3" id="ex1" role="tablist">
  <li class="nav-item" role="presentation">
    <a
      data-mdb-tab-init
      class="nav-link active"
      id="ex3-tab-1"
      href="#ex3-tabs-1"
      role="tab"
      aria-controls="ex3-tabs-1"
      aria-selected="true"
      >Mô Tả</a
    >
  </li>
  <li class="nav-item" role="presentation">
    <a
      data-mdb-tab-init
      class="nav-link"
      id="ex3-tab-2"
      href="#ex3-tabs-2"
      role="tab"
      aria-controls="ex3-tabs-2"
      aria-selected="false"
      >Thông Tin </a
    >
  </li>
  <li class="nav-item" role="presentation">
    <a
      data-mdb-tab-init
      class="nav-link"
      id="ex3-tab-3"
      href="#ex3-tabs-3"
      role="tab"
      aria-controls="ex3-tabs-3"
      aria-selected="false"
      >Đánh giá</a
    >
  </li>
</ul>
<!-- Tabs navs -->

<!-- Tabs content -->
<div class="tab-content" id="ex2-content">
  <div
    class="tab-pane fade show active"
    id="ex3-tabs-1"
    role="tabpanel"
    aria-labelledby="ex3-tab-1"
  >
 <p> Mô tả</p>
 <?php echo $mota ?>
  </div>
  <div
    class="tab-pane fade"
    id="ex3-tabs-2"
    role="tabpanel"
    aria-labelledby="ex3-tab-2"
  >
  <table class="table table-bordered">
  
  <tbody>
    <tr>
      <th scope="row">Weight</th>
      <td>Mark</td>
    </tr>
    <tr>
      <th scope="row">Dimensions</th>
      <td>Jacob</td>
    </tr>
    
  </tbody>
</table>
  </div>
  <div
    class="tab-pane fade"
    id="ex3-tabs-3"
    role="tabpanel"
    aria-labelledby="ex3-tab-3"
  >
    Tab 3 content
  </div>
</div>
<!-- Tabs content -->
<!-- html space -->





</div></div>

<script src="./src/js/sanpham.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const myForm = document.getElementById('myForm');
        myForm.addEventListener('submit', function (event) {
            event.preventDefault(); // Ngăn chặn hành vi mặc định của form

            const formData = new FormData(myForm); // Lấy dữ liệu từ form

            fetch('index.php?blocks=sanpham', {
                method: 'POST',
                body: formData
            })
                .then(function (response) {
                    if (response.ok) {
                        alert('Thêm vào giỏ hàng thành công');
                    } else {
                        throw new Error('Thêm vào giỏ hàng thất bại');
                    }
                })
                .catch(function (error) {
                    alert('Có lỗi xảy ra trong quá trình gửi yêu cầu.');
                });
        });
    });
</script>