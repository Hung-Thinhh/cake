<div class="px-5 py-3" style=" margin: 140px auto; width:60%; box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;">
    
<div>
        <span>Ngày đặt hàng :</span>
        <span><?php echo $donhang[0]['Ngaydathang'] ?></span>
    </div>
    <div>
        <span>tên khách hàng :</span>
        <span><?php echo $donhang[0]['hoten'] ?></span>
    </div>
    <div>
        <span>Địa chỉ :</span>
        <span><?php echo $donhang[0]['diachi'] ?></span>
    </div>
    <div>
        <span>Số điện thoại :</span>
        <span><?php echo $donhang[0]['SDT'] ?></span>
    </div>
    <div>
        <span>Tổng tiền :</span>
        <span><?php echo number_format($donhang[0]['Tongtien']) . ' VND'  ?></span>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th scope="col">Ảnh</th>
                <th scope="col">tên sản phẩm</th>
                <th scope="col">Giá</th>
                <th scope="col">Số lượng</th>
            </tr>
        </thead>
        <tbody>
            <?php  foreach ($donhang as $donhangs) {
                foreach ($donhangs['items'] as $item) { ?>
                <tr>
                    <td><img style="width: 70px;" src="<?php echo base_url('/') ?>/public/img/img/<?php echo $item['anh'] ?>" alt=""></td>
                    <td><?php echo $item['ten_sp']?></td>
                    <td><?php echo number_format($item['gia']) . ' VND' ?></td>
                    <td><?php echo $item['soluong']?></td>
                <tr>
                <?php }} ?>

        </tbody>
    </table>

</div>
<script src="<?php echo base_url('/') ?>/MDB/js/mdb.umd.min.js"></script>