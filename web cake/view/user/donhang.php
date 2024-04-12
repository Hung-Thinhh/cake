
<link rel="stylesheet" href="./src/css/donhang.css">

<div class="main2" style="margin-top: 230px;">
<h1>Đơn hàng của bạn</h1>
    <table>
        <thead>
            <th>Mã đơn</th>
            <th>Ngày đặt</th>
            <th>Tổng tiền</th>
            <th>Tình trạng</th>
          
        </thead>
        <tbody>
            <?php $result = laydonhanguser() ?>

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
                </tr>

            <?php } ?>
        </tbody>

    </table>
</div>