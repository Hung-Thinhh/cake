<link rel="stylesheet" href="../../../public/css/cliend/newsp.css">
<div class="slider" style="margin-top: 100px;">
		<img src="../../../public/img/title.png" alt="" style="width: 100%;">
</div>
<main class="newsanpham">
    <div class="newsanpham_container">
        <p class="newsanpham_head">Sản phẩm mới</p>
        <div class="newsanpham_wrap">

            <?php foreach ($getnewsp['result'] as $sp) {
                $productId = $sp->id;
                $productName = $sp->ten_sp;
                $productGia = $sp->gia;
                $producTen = $sp->anh;
                ?>

                <div class="newsanpham_item" id="<?php echo $productId ?>">
                    <div class="newsanpham_item_wrap">
                        <div class="hinh_container">
                            <img src="../../../../../web cake/src/img/<?php echo $producTen ?>" alt="">
                        </div>
                        <div class="content">
                            <a href="?blocks=sanpham&id_sp=<?php echo $productId ?>"><?php echo $productName ?></a>
                            <div class="star">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-solid fa-star-half-stroke"></i>
                            </div>
                            <p><?php echo number_format($productGia) . ' VND' ?></p>
                        </div>
                        <input type="hidden" value="<?php echo $productId ?>">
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
</main>