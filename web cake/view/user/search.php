<?php 
$value;
$page = isset($_GET['page']) ? $_GET['page'] : 1;

if (isset($_GET['search']) && $_GET['search']) {
    echo 'ok';
    $value = $_GET['search'];
    $naruto = laySearch($value, $page, 20);
}

?>
    <link rel="stylesheet" href="./src/css/newsanpham.css">
    <link rel="stylesheet" href="./src/css/search.css">
    <div class="search">
        <div class="newsanpham_container">
            <h1>Tìm kiếm</h1>
            <p class="newsanpham_head">Có <?php echo $naruto[1] ?> sản phẩm được tìm thấy</p>
            <div class="newsanpham_wrap">
                <?php foreach ($naruto[0] as $sp) {
                    $productId = $sp['id'];
                    $productName = $sp['ten_sp'];
                    $productGia = $sp['gia'];
                    $producTen = $sp['anh'];
                ?>

                    <div class="newsanpham_item">
                        <div class="hinh_container">
                            <img src="./src/img/<?php echo $producTen ?>" alt="">
                        </div>
                        <div class="content">
                            <a href="./sanpham.php?id_sp=<?php echo $productId ?>"><?php echo $productName ?></a>
                            <p><?php echo $productGia ?>đ</p>
                        </div>
                        <input type="hidden" value="<?php echo $productId ?>">
                    </div>

                <?php
                }
                ?>

            </div>
            <?php
            panigation(20,$naruto[1])
            ?>
        </div>
    </div>



