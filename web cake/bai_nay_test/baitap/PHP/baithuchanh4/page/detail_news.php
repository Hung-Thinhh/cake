<?php
// Gọi hàm chiTiet với id tin tức cần hiển thị thông tin
$tinTucId = $_GET['idnew']; ; // Đặt id tin tức cần hiển thị
$thongTinTinTuc = chiTiet($tinTucId);

if ($thongTinTinTuc) {
    $tieuDeTinTuc = $thongTinTinTuc['tieude'];
    $noiDungTinTuc = $thongTinTinTuc['noidung'];
} else {
    // Xử lý khi không tìm thấy tin tức
    $tieuDeTinTuc = "Tin tức không tồn tại";
    $noiDungTinTuc = "Không có nội dung cho tin tức này"; // Hoặc hiển thị thông báo lỗi
}
?>

<section class="new_detail_container">
    <div class="new_detail_container_title">
        <h2><?php echo $tieuDeTinTuc; ?></h2>
    </div>
    <div class="new_detail_container_content">
        <p><?php echo $noiDungTinTuc; ?></p>
    </div>
</section>
