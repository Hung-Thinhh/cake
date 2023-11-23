<?php

$sanpham = lay1Sp($_GET['idsp']);


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tensp = $_POST["tensp"];
    $gia = $_POST["gia"];
    $loai = $_POST["loai"];
    $mota = $_POST["mota"];
    $anh = $_FILES["customFile"]['name'];
    // Lưu tệp hình ảnh vào thư mục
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
<div class="main2">
    <div class="header">
        <h1>Thêm nhóm</h1>
        <i class="fa-solid fa-xmark"></i>
    </div>
    <form method="POST" action="<?php echo $_SERVER["PHP_SELF"] . "?blocks=suasanpham&idsp=".$_GET['idsp']; ?>" enctype="multipart/form-data">
        <div class="form_main">
            <div class="hoten">
                <div>
                    <label for="tensp">Tên sản phẩm:</label>
                    <input required type="text" id="tensp" name="tensp" value="<?php echo $sanpham['ten_sp']; ?>" placeholder="Nhập tên nhóm sản phẩm">
                </div>
                <div>
                    <label for="gia">Giá</label>
                    <input required type="text" id="gia" name="gia" value="<?php echo $sanpham['gia']; ?>" placeholder="Nhập số thứ tự">
                </div>

            </div>
            <div>
                <p>Hình ảnh sản phẩm:</p>
                <div class="custom-file mb-3">
                    <img src="../uploads/<?php echo $sanpham['hinh'];?>" alt="">
                    <input required type="file" class="custom-file-input" id="customFile" name="customFile">
                    <label class="custom-file-label" for="customFile">Chọn ảnh đại diện...</label>
                </div>
            </div>
            <div class="hoten">
                <div>
                    <label for="mota">Mô tả sản phẩm:</label>
                    <input required type="text" id="mota" name="mota" value="<?php echo $sanpham['mota']; ?>" placeholder="Mô tả ">
                </div>
                <div>
                    <label for="loai">Loại sản phẩm:</label>
                    <select name="loai" id="loai">
                        <?php
                        $ok = loai();
                        while ($row = mysqli_fetch_assoc($ok)) {
                            if ($row['id'] == $sanpham['loai']) {
                                echo "<option value='" . $row['id'] . "' selected>" . $row['ten'] . "</option>";
                            } else {
                                echo "<option value='" . $row['id'] . "'>" . $row['ten'] . "</option>";
                            }
                        }
                        ?>
                    </select>
                </div>
            </div>

            <div class="sign_up">
                <input required type="submit" value="Thêm">

            </div>
    </form>
</div>