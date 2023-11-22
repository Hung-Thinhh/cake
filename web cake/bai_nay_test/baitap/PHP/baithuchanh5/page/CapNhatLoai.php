<table class="category-table">
    <thead>
        <tr>
            <th style="width: 5%;">Thứ tự</th>
            <th>Tên loại</th>
            <th>Nổi bật</th>
            <th style="width: 15%;"></th>
        </tr>
    </thead>
    <tbody>
        <?php
        $categorys = layhetloai(10);

        foreach ($categorys as $index => $category) {
            $thutu = $category['thuTu'];
            $tenSanPham = $category['ten'];
            $noiBat = $category['noiBat'];
            $id = $category['id'];
            ?>
            <!-- Loop through categories here -->
            <tr>
                <td>
                    <?php echo $thutu; ?>
                </td>
                <td>
                    <?php echo $tenSanPham; ?>
                </td>
                <td>
                    <?php
                    if ($noiBat == 1) {
                        echo 'có';
                    } else {
                        echo 'không';
                    }
                    ?>
                </td>
                <td class="actions">
                    <a href="?CapNhatLoai=1&xemloai=<?php echo $id; ?>" class="edit-btn">xem</a>
                    <a href="?CapNhatLoai=1&sualoai=<?php echo $id; ?>" class="edit-btn">Sửa</a>
                    <a href="?CapNhatLoai=1&xoaloai=<?php echo $id; ?>" class="delete-btn">Xóa</a>
                </td>
            </tr>
            <!-- Repeat the structure for other categories -->
        <?php } ?>
    </tbody>
</table>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['category_change_thutu'], $_POST['category_change_ten'])) {
        $update_ten = $_POST['category_change_ten'];
        $thutu = $_POST['category_change_thutu'];

        // Kiểm tra nếu tồn tại $_POST['category_change_noibat'], gán giá trị tương ứng
        $noibat = isset($_POST['category_change_noibat']) ? 1 : 0;

        // Tiếp tục xử lý và cập nhật dữ liệu...
    }
}
?>

<div class="bottom_container">
    <?php
    if (isset($_GET['xemloai'])) {
        $loai = layLoaiTheoID($conn, $_GET['xemloai']);
        ?>
        <div class="show_category">
            <h4 class="show_title">Thông Tin Loại</h4>
            <div class="show_ten">Loại Sản Phẩm:
                <?php echo $loai["ten"]; ?>
            </div>
            <div class="noibat">
                Nổi bật:
                <?php echo $loai["noiBat"] ? 'Có' : 'Không'; ?>
            </div>
        </div>
        <?php
    } elseif (isset($_GET['sualoai'])) {
        $loai = layLoaiTheoID($conn, $_GET['sualoai']);
        ?>
        <div class="bottom_container">

            <form enctype="multipart/form-data" method="post" class="edit-category-form"
                action="<?php echo $_SERVER['PHP_SELF'] . "?CapNhatLoai=1&sualoai=" . $_GET['sualoai']; ?>">
                <h4 class="add_community_title">THÊM NHÓM</h4>
                <div class="add_community1">
                    <div class="add_community1_item community_name">
                        <label for="">Tên Nhóm</label>
                        <input name="category_change_ten" class="community_nam_input" type="text"
                            placeholder="Nhập Tên Sản Phẩm">
                    </div>
                    <div class="add_community1_item community_order">
                        <label for="">Thứ Tự</label>
                        <input name="category_change_thutu" class="community_order_input" type="number"
                            placeholder="thứ tự Sản Phẩm">
                    </div>
                </div>
                <div class="add_community2">
                    <input name="category_change_noibat" type="checkbox" value="1">
                    Nổi Bật
                </div>
                <div class="add_community3">
                    <button type="submit" class="add_community_btn">Thêm</button>
                </div>
            </form>


            <div class="show_category">
                <h4 class="show_title">Thông Tin Loại</h4>
                <?php $loai = layLoaiTheoID($conn, $_GET['sualoai']) ?>
                <div class="show_ten">Loại Sản Phẩm:
                    <?php echo $loai["ten"]; ?>
                </div>
                <div class="noibat">
                    nổi bật:
                    <?php
                    $noiBat = $loai["noiBat"];
                    if ($noiBat == 1) {
                        echo 'có';
                    } else {
                        echo 'không';
                    } ?>
                </div>
            </div>


        </div>
        <?php
    }
    ?>
</div>