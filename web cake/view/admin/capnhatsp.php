<div class="main2">
    <table>
        <thead>
            <th>ID</th>
            <th>Tên sản phẩm</th>
            <th>Thao tác</th>
        </thead>
        <tbody>

            <?php
            $page = isset($_GET['page']) ? $_GET['page'] : 1;
            $result = layHetSp($page, 20); ?>

            <?php foreach ($result[0] as $sp) {
                $productId = $sp['id'];
                $productName = $sp['ten_sp'];
               
            ?>
                <tr>
                    <td>
                        <?php echo $productId; ?>
                    </td>
                    <td>
                        <?php echo $productName; ?>
                    </td>
                    <td>
                        <button><a href="?blocks=xemsanpham&idsp=<?php echo $productId; ?>">Xem</a></button>
                        <button><a href="?blocks=suasanpham&idsp=<?php echo $productId; ?>">Sửa</a></button>
                        <button><a href="?blocks=xoasanpham&idsp=<?php echo $productId; ?>">Xoá</a></button>
                    </td>
                </tr>

            <?php } ?>
        </tbody>

    </table>

    <?php
    panigation(20, $result[1])
    ?>
</div>