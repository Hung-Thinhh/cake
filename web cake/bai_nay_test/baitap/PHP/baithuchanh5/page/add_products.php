
<form enctype="multipart/form-data" method="get" class="add_sanpham">
    <h2 class="add_sanpham_title">Thêm Sản Phẩm</h2>
    <lable class="name_products_lable lable_product">Tên Sản Phẩm</lable>
    <input name="product_name" type="text" class="name_products_input products_input">
    <lable class="describe_products_lable lable_product">Mô Tả Sản Phẩm</lable>
    <textarea name="product_describe" class="describe_products_input products_input"></textarea>
    <lable class="price_products_lable lable_product">GiÁ</lable>
    <input name="product_price" type="number" class="price_products_input products_input">
    <lable class="img_products_lable lable_product">Chọn Hình Ảnh</lable>
    <input name="product_img" type="file" class="img_products_input products_input">
    <lable class="select_products_lable lable_product">Chọn Hình Ảnh</lable>
    <select name="loai"class="select_products">
        <option value="1">điện thoại </option>
        <option value="2">phụ kiện</option>
        <option value="3">laptop</option>
        <option value="4">máy in</option>
    </select>
    <button class="add_sanpham_btn">Thêm Sản Phẩm</button>
</form>
