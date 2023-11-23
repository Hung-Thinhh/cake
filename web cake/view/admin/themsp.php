<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tensp = isset($_POST["name"]) ? $_POST["name"] : "";
    $gia = isset($_POST["gia"]) ? $_POST["gia"] : "";
    $loai = isset($_POST["loai"]) ? $_POST["loai"] : "";
    $mota = isset($_POST["mota"]) ? $_POST["mota"] : "";
    $anh = isset($_FILES["anh"]['name']) ? $_FILES["anh"]['name'] : "";

    // Lưu tệp hình ảnh vào thư mục
    $target_dir = "C:/xampp/htdocs/cake-1/web cake/src/img/";
    $target_file = $target_dir . basename($anh);

    // Kiểm tra nếu có lỗi trong quá trình upload
    if (move_uploaded_file($_FILES["anh"]["tmp_name"], $target_file)) {
        // Hình ảnh đã được upload thành công
        if (themsp($tensp, $gia, $loai, $mota, $anh)) {
            echo "Tạo sản phẩm thành công";
        } else {
            echo "Không thể tạo sản phẩm mới!";
        }
    } else {
        echo "Có lỗi khi up ảnh";
    }
}
?>


<div class="main">
    <div class="container">
        <h1>Thêm sản phẩm</h1>
        <div class="form">
            <form method="POST" action="<?php echo $_SERVER["PHP_SELF"] . "?blocks=themsanpham"?>" enctype="multipart/form-data">
                <div class="chung">
                    <div class="chung_item">
                        <label for="name">Tên sản phẩm:</label>
                        <input type="text" id="name" name="name" placeholder="Nhập tên sản phẩm" require>
                    </div>
                    <div class="chung_item">
                        <label for="gia">Giá:</label>
                        <input type="text" id="gia" name="gia" placeholder="Nhập giá" require>
                    </div>
                </div>
                <div>
                    <label for="anh">Hình ảnh sản phẩm:</label>
                    <input type="file" id="anh" name="anh" placeholder="Chọn ảnh ">
                </div>
                <div class="chung">
                    <div class="chung_item">
                        <label for="mota">Mô tả sản phẩm:</label>
                        <input type="text" id="mota" name="mota" placeholder="Mô tả sản phẩm" require>
                    </div>
                    <div class="chung_item">
                        <label for="loai">Loại sản phẩm:</label>
                        <select name="loai" id="loai">
                            <option value="1">Bánh sinh nhật</option>
                            <option value="2">Phụ kiện</option>
                        </select>
                    </div>
                </div>
              
                <div class="them">
                    <input type="submit" value="Thêm">
                </div>
            </form>
        </div>
    </div>
</div>
