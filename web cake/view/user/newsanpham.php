<link rel="stylesheet" href="../web cake//src//css//newsanpham.css">

<?php $sps = laySpnew(6); ?>
<div class="newsanpham">
    <div class="newsanpham_container">
        <p class="newsanpham_head">Sản phẩm mới</p>
        <div class="newsanpham_wrap">


            <?php foreach ($sps as $sp) {
                $productId = $sp['id'];
                $productName = $sp['ten_sp'];
                $productGia = $sp['gia'];
                $producTen = $sp['anh'];
            ?>

                <div class="newsanpham_item" id="<?php echo $productId?>">
                    <div class="hinh_container">
                        <img src="../web cake//src/img/<?php echo $producTen?>" alt="">
                    </div>
                    <div class="content">
                        <a href="view/user/sanpham.php?id_sp=<?php echo $productId?>"><?php echo $productName?></a>
                        <p><?php echo $productGia?>đ</p>
                    </div>
                    <input type="hidden" value="<?php echo $productId?>">
                </div>

                <?php
            }
        ?>
        </div>
    </div>
</div>

<?php $spnb = laySpnoibat(6); ?>

<div class="newsanpham">
    <div class="newsanpham_container">
        <p class="newsanpham_head">Sản phẩm nổi bật</p>
        <div class="newsanpham_wrap">
            <?php foreach ($spnb as $sp) {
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
                        <a href="view/user/sanpham.php?id_sp=<?php echo $productId?>"><?php echo $productName?></a>
                        <p><?php echo $productGia?>đ</p>
                    </div>
                    <input type="hidden" value="<?php echo $productId?>">
                </div>

                <?php
            }
        ?>
        </div>
    </div>
</div>