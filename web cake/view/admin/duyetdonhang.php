<div class="main2">
    <table>
        <thead>
            <th>mã đơn</th>
            <th>ngày đặt</th>
            <th>tổng tiền</th>
            <th>tình trạng</th>
            <th>thao tác</th>
        </thead>
        <tbody>
            <?php $result = laydonhang() ?>

            <?php foreach ($result as $sp) {
                $productId = $sp['id'];
                $productName = $sp['Ngaydathang'];
                $productGia = $sp['tong_tien'];
                $tinhtrang = $sp['tinhtrang'];
            ?>
                <tr>
                    <td>
                        <?php echo $productId; ?>
                    </td>
                    <td>
                        <?php echo $productName; ?>
                    </td>
                    <td>
                        <?php echo number_format($productGia) . ' VND'; ?>
                    </td>
                    <td>
                        <?php echo $tinhtrang; ?>
                    </td>
                    <td>
                        <button><a href="?blocks=duyetdonhang&amp;id_hd=<?php echo $productId;?>&tinhtrang=duyet">duyệt hoá đơn</a></button>
                    </td>
                </tr>

            <?php } ?>
        </tbody>

    </table>
</div>