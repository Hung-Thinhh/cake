<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../../src/css/themsp.css">
</head>

<body>
    <div class="main">
        <div class="container">
            <h1>Thêm sản phẩm</h1>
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
                            <input type="submit" value="Thêm">
                        </div>
                </form>
            </div>

        </div>
    </div>
</body>

</html>