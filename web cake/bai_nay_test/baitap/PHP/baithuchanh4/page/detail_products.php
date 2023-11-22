

<?php
// Gọi hàm chiTietsp với id sản phẩm cần hiển thị thông tin
$productId = $_GET['id']; // Đặt id sản phẩm cần hiển thị
$thongTinSanPham = chiTietsp($productId);

if ($thongTinSanPham) {
    $tenSanPham = $thongTinSanPham['ten'];
    $hinhSanPham = $thongTinSanPham['hinh'];
    $moTaSanPham = $thongTinSanPham['moTa'];
} else {
    // Xử lý khi không tìm thấy sản phẩm
    $tenSanPham = "Sản phẩm không tồn tại";
    $hinhSanPham = "no_image.jpg"; // Đặt ảnh mặc định hoặc hiển thị thông báo lỗi
    $moTaSanPham = "Liên hệ để biết giá"; // Hoặc hiển thị thông báo lỗi
}
?>

<div class="sanphamnoibat khunghinh_noibat">
    <div class="khunghinh khunghinh_tot">
        <img src="<?php echo $hinhSanPham; ?>" alt="">
    </div>
    <div class="img_content">
        <h3 class="name">
            <?php echo $tenSanPham; ?>
        </h3>
        <div class="mota">
            <?php echo $moTaSanPham; ?>
        </div>
        <button class="mua"><i class="fa-solid fa-cart-shopping"></i></button>
    </div>
</div>
