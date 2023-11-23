<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tensp = $_POST["tensp"];
    $gia = $_POST["gia"];
    $loai = $_POST["loai"];
    $mota = $_POST["mota"];
    $anh = $_FILES["customFile"]['name'];

    $target_dir = "C:/xampp/htdocs/TH4/uploads/";
    $target_file = $target_dir . basename($anh);
    move_uploaded_file($_FILES["customFile"]["tmp_name"], $target_file);


    if (updateSp($tensp, $gia, $loai, $mota, $anh,$_GET['idsp'] )) {
        echo "Sửa sản phẩm mới thành công!";
    } else {
        echo "Không thể sửa sản phẩm mới!";
    }
} 
?>



<form action="" menthod="post">
    <div class="container">
        <h1>SỬA SẢN PHẨM</h1>
        <div class="form">
            <form action="">
                <div class="chung">
                    <div class="chung_item">
                        <label for="name">Tên sản phẩm:</label>
                        <input type="text" id="name" name="name" placeholder="Nhập tên sản phẩm">
                    </div>
                    <div class="chung_item">
                        <label for="gia">Giá:</label>
                        <input type="text" id="gia" name="gia" placeholder="Nhập giá">
                    </div>
                </div>
                <div>
                    <label for="anh">Hình ảnh sản phẩm:</label>
                    <input type="file" id="anh" name="anh" placeholder="Chọn ảnh ">
                    <div class="picf">
                        <img src="https://statics.vincom.com.vn/xu-huong/anh_thumbnail/image12-1670493799.png" alt="">
                    </div>
                </div>
                <div class="chung">
                    <div class="chung_item">
                        <label for="mota">Mô tả sản phẩm:</label>
                        <input type="text" id="mota" name="mota" placeholder="Mô tả sản phẩm">
                    </div>
                    <div class="chung_item">
                        <label for="loai">Loại sản phẩm:</label>
                        <select name="loai" id="loai">
                            <option value="0">Bánh sinh nhật</option>
                            <option value="1">Phụ kiện</option>
                        </select>
                    </div>
                </div>
                <div class="chung_item">
                    <label for="trangthai">Trạng thái sản phẩm:</label>
                    <select name="trangthai" id="trangthai">
                        <option value="0">Có sẳn tại cửa hàng</option>
                        <option value="1">Đặt trước</option>
                    </select>
                </div>
                <div class="them">
                    <input type="submit" value="SỬA">
                </div>
            </form>
        </div>

    </div>

</form>