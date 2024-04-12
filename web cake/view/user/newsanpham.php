<link rel="stylesheet" href="./src/css/newsanpham.css">

<?php $sps = laySpnew(1,6); ?>
<div class="newsanpham">
    <div class="newsanpham_container">
        <p class="newsanpham_head">Sản phẩm mới</p>
        <div class="newsanpham_wrap">


            <?php foreach ($sps[0] as $sp) {
                $productId = $sp['id'];
                $productName = $sp['ten_sp'];
                $productGia = $sp['gia'];
                $producTen = $sp['anh'];
            ?>

                <div class="newsanpham_item" id="<?php echo $productId?>">
                   <div class="newsanpham_item_wrap">
                   <div class="hinh_container">
                        <img src="./src/img/<?php echo $producTen?>" alt="">
                    </div>
                    <div class="content">
                        <a href="?blocks=sanpham&id_sp=<?php echo $productId?>"><?php echo $productName?></a>
                        <p><?php echo number_format($productGia) . ' VND'?></p>
                    </div>
                    <input type="hidden" value="<?php echo $productId?>">
                   </div>
                </div>

                <?php
            }
        ?>
        </div>
        <div class="newsanpham_btn">
            <a href="./index.php?blocks=menusp&fill=sanphammoi">Xem Thêm</a>
        </div>
    </div>
</div>

<?php $spnb = laySpnoibat(1,6); ?>

<div class="newsanpham">
    <div class="newsanpham_container">
        <p class="newsanpham_head">Sản phẩm nổi bật</p>
        <div class="newsanpham_wrap">
            <?php foreach ($spnb[0] as $sp) {
                $productId = $sp['id'];
                $productName = $sp['ten_sp'];
                $productGia = $sp['gia'];
                $producTen = $sp['anh'];
            ?>

                <div class="newsanpham_item">
                    <div class="hinh_container">
                        <img src="../web cake//src/img/<?php echo $producTen?>" alt="">
                    </div>
                    <div class="content">
                        <a href="?blocks=sanpham&id_sp=<?php echo $productId?>"><?php echo $productName?></a>
                        <p><?php echo number_format($productGia) . ' VND'?></p>
                    </div>
                    <input type="hidden" value="<?php echo $productId?>">
                </div>

                <?php
            }
        ?>
        </div>
        <div class="newsanpham_btn">
            <a href="./index.php?blocks=menusp&fill=sanphamnoibat">Xem Thêm</a>
        </div>
    </div>
</div>