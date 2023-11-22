<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="sanphammoitieude.css">
    <title>Document</title>
</head>

<body>
    <div class="new_item_container">

        <?php
        // Gọi hàm laySanPhamMoi để lấy danh sách sản phẩm mới
        $soLuongSanPham = 5; // Đặt số lượng sản phẩm mới cần hiển thị
        $sanPhamMoi = laySanPhamMoi($soLuongSanPham);

        if ($sanPhamMoi) {
            foreach ($sanPhamMoi as $sanPham) {
                $productId = $sanPham['id'];
                $productName = $sanPham['ten'];
                $productGia = $sanPham['gia'];
                $producTen = $sanPham['hinh'];
                ?>

                <div class="item">
                    <div class="img_container">
                        <img src='<?php echo $producTen ?>' alt="">
                    </div>
                    <div class="content_itrm">
                        <h3 class='name'>
                            <a href='?id=<?php echo $productId; ?>'>
                                <?php echo $productName; ?>
                            </a>
                        </h3>
                        <div class='giaban'>
                            <?php echo $productGia; ?>
                        </div>
                        <button class='mua'><i class='fa-solid fa-cart-shopping'></i></button>
                    </div>
                </div>

                <?php
            }
        } else {
            // Xử lý khi không tìm thấy sản phẩm mới
            echo "Không có sản phẩm mới.";
        }
        ?>


    </div>
</body>

</html>