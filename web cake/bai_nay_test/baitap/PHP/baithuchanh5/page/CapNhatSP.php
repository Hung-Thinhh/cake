<table class="product-table">
    <thead>
        <tr>
            <th class="stt">STT</th>
            <th class="tensp">Tên sản phẩm</th>
            <th class="hanhdong">Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // Gọi hàm laySanPhamMoi() để lấy 10 sản phẩm mới
        $products = laySanPhamMoi(10);

        foreach ($products as $index => $product) {
            $id = $product['id'];
            $tenSanPham = $product['ten'];
            ?>
            <tr>
                <td class="product-id"><?php echo $id; ?></td>
                <td class="product-name"><?php echo $tenSanPham; ?></td>
                <td class="actions">
                    <a href="?CapNhatSP=1&xem=<?php echo $id; ?>" class="btn view-btn">Xem</a>
                    <a href="?CapNhatSP=1&sua=<?php echo $id; ?>" class="btn edit-btn">Sửa</a>
                    <a href="?CapNhatSP=1&xoa=<?php echo $id; ?>" class="btn delete-btn">Xóa</a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>
