<div class="main2">
    <table>
        <thead>
            <th>STT</th>
            <th>Tên sản phẩm</th>
            <th>Thao tác</th>
        </thead>
        <tbody>
            <?php $result = layHetSp(2, 20) ?>

            <?php foreach ($result[0] as $sp) {
                $productId = $sp['id'];
                $productName = $sp['ten_sp'];
                $productGia = $sp['gia'];
                $producTen = $sp['anh'];
                ?>
                <tr>
                    <td>
                        <?php echo $productId; ?>
                    </td>
                    <td>
                        <?php echo $productName; ?>
                    </td>
                    <td>
                        <button><a href="?blocks=xemsanpham&amp;idsp=<?php echo $productId; ?>">Xem</a></button>
                        <button><a href="?blocks=suasanpham&amp;idsp=<?php echo $productId; ?>">Sửa</a></button>
                        <button><a href="?blocks=xoasanpham&amp;idsp=<?php echo $productId; ?>">Xoá</a></button>
                    </td>
                </tr>

            <?php } ?>
        </tbody>

    </table>

    <?php
    panigation(20, $result[1])
    ?>
</div>