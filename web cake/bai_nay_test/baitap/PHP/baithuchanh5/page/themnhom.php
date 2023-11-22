<?php
// Xử lý khi form được gửi đi
if (isset($_POST['themNhom'])) {
    $tenNhom = $_POST['tenNhom'];
    $thuTu = $_POST['thuTu'];
    $noiBat = isset($_POST['noiBat']) ? 1 : 0; // Kiểm tra checkbox Nổi Bật

    // Kiểm tra xem thứ tự nhập vào lớn hơn thứ tự lớn nhất
    $thuTuNhap = intval($thuTu);
    $thuTuLonNhat = layThuTuLonNhat($conn);

    if ($thuTuNhap > $thuTuLonNhat) {
        // Thực hiện thêm nhóm mới
        $result = themLoaiMoi($conn, $noiBat, $tenNhom, $thuTuNhap);
        if ($result) {
            echo "Thêm nhóm thành công.";
        } else {
            echo "Lỗi khi thêm nhóm.";
        }
    } else {
        echo "Thứ tự nhập phải lớn hơn thứ tự lớn nhất hiện có.";
    }
}

?>



<form class="add_community_form" method="post" action="">
    <h3 class="add_community_title">THÊM NHÓM</h3>
    <div class="add_community1">
        <div class="add_community1_item community_name">
            <label for="tenNhom">Tên Nhóm</label>
            <input name="tenNhom" class="community_nam_input" type="text" placeholder="Nhập Tên Nhóm">
        </div>
        <div class="add_community1_item community_order">
            <label for="thuTu">Thứ Tự</label>
            <input name="thuTu" class="community_order_input" type="text" placeholder="Nhập Thứ Tự">
        </div>
    </div>
    <div class="add_community2">
        <input type="checkbox" name="noiBat" id="noiBat">
        Nổi Bật
    </div>
    <div class="add_community3">
        <button type="submit" name="themNhom" class="add_community_btn">Thêm</button>
    </div>
</form>
