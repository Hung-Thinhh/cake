
<div class="main2">
    <table>
        <thead>
            <th>STT</th>
            <th>Tên sản phẩm</th>
            <th>Thao tác</th>
        </thead>
        <tbody>
        <?php $result=layHetSp(2, 20)?>

        <?php foreach ($result[0] as $sp){
            $productId = $sp['id'];
            $productName = $sp['ten_sp'];
            $productGia = $sp['gia'];
            $producTen = $sp['anh'];
        ?>
            <tr>
                <td>1</td>
                <td>Bánh 1</td>
                <td>
                    <button><a href="?blocks=xemsanpham&amp;idsp=1">Xem</a></button>
                    <button><a href="?blocks=suasanpham&amp;idsp=1">Sửa</a></button>
                    <button><a href="?blocks=xoasanpham&amp;idsp=1">Xoá</a></button>
                </td>
            </tr>
        <?
        }
        ?>
        </tbody>
    </table>

    <div class="pagination">
        <a class="hien" href="?blocks=capnhatsanpham&amp;page=1">1</a>
        <a href="?blocks=capnhatsanpham&amp;page=2">2</a>
        <a href="?blocks=capnhatsanpham&amp;page=3">3</a>
        <a href="?blocks=capnhatsanpham&amp;page=4">4</a>
    </div>
</div>
