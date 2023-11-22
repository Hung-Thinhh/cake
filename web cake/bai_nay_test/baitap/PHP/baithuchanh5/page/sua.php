<?php
if (isset($_GET['sua'])) {
    $productID = $_GET['sua']; // ID sản phẩm cần lấy thông tin

    $result = lay1SanPham($productID);
    if ($result) {
        $row = mysqli_fetch_assoc($result); // Lấy dữ liệu của sản phẩm
    } else {
        echo "Truy vấn không thành công";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['update_id'], $_POST['update_name'], $_POST['update_describe'], $_POST['update_price'], $_POST['update_loai'])) {
        $update_id = $_POST['update_id'];
        $update_name = $_POST['update_name'];
        $update_describe = $_POST['update_describe'];
        $update_price = $_POST['update_price'];
        $update_loai = $_POST['update_loai'];

        $target_dir = "../src/img/"; // Đường dẫn tương đối mới
        $target_file = $target_dir . basename($_FILES['update_img']['name']);
        $uploadOk = 1;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Kiểm tra và di chuyển tệp hình ảnh tải lên vào thư mục cụ thể
        if (move_uploaded_file($_FILES['update_img']['tmp_name'], $target_file)) {
            // Gọi hàm updateSp để cập nhật thông tin sản phẩm trong CSDL
            updateSp($update_name, $update_price, $update_loai, $update_describe, $target_file, $update_id);
            echo "Hình ảnh đã được tải lên và thông tin sản phẩm đã được cập nhật.";
        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    }
}
?>



<form enctype="multipart/form-data" method="post" class="add_sanpham"
    action="<?php echo $_SERVER['PHP_SELF'] . "?CapNhatSP=1&sua=" . $_GET['sua']; ?>">
    <h2 class="add_sanpham_title">Thêm Sản Phẩm</h2>
    <lable class="name_products_lable lable_product">Tên Sản Phẩm</lable>
    <input name="update_name" type="text" value="<?php echo $row['ten']; ?>" class="name_products_input products_input">
    <lable class="describe_products_lable lable_product">Mô Tả Sản Phẩm</lable>
    <textarea name="update_describe"
        class="describe_products_input products_input"><?php echo $row['moTa']; ?></textarea>
    <lable class="price_products_lable lable_product">GiÁ</lable>
    <input name="update_price" type="number" value="<?php echo $row['gia']; ?>"
        class="price_products_input products_input">
    <lable class="img_products_lable lable_product">Chọn Hình Ảnh</lable>
    <img src="../src/img/<?php echo $row['hinh']; ?>" alt="">
    <input name="update_img" type="file" class="img_products_input products_input">
    <lable class="select_products_lable lable_product">Chọn Hình Ảnh</lable>
    <select name="update_loai" class="select_products">
        <option value="1">điện thoại </option>
        <option value="2">phụ kiện</option>
        <option value="3">laptop</option>
        <option value="4">máy in</option>
    </select>
    <input name="update_id" type="hidden" value="<?php echo $row['id']; ?>">
    <button type="submit" class="add_sanpham_btn">Sửa Sản Phẩm</button>
</form>