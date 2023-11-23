<?php 

$value;
$naruto;
$head;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
if (isset($_GET['fill']) && $_GET['fill']) {
   
    $value = $_GET['fill'];
    switch ($value) {
        case 'sanphammoi':
            $naruto = laySpnew($page,20);
            $head = 'Sản phẩm mới';
            break;
        case 'sanphamnoibat':
            $naruto = laySpnoibat($page,20);
            $head = 'Sản phẩm nổi bật';

            break;
        case 'tatcasanpham':
            $naruto = layHetSp($page,20);
            $head = 'Tất cả sản phẩm';

            break;
            case 'banhsinhnhat':
                $naruto = laybanhsn($page,20);
                $head = 'Bánh sinh nhật';
    
                break;
                case 'phukien':
                    $naruto = layphukien($page,20);
                    $head = 'Phụ kiện';
        
                    break;

        default:
            echo 'ngu';
    }?>
    

    <link rel="stylesheet" href="./src/css/newsanpham.css">
    <link rel="stylesheet" href="./src/css/menusp.css">

    
    <div class="menusp">
        <div class="menusp-con">
            <div class="menusp-left">
                <div class="menusp-left-tag">
                    <a href="index.php?blocks=menusp&fill=sanphammoi">Sản phẩm mới</a>
                    <a href="index.php?blocks=menusp&fill=sanphamnoibat">Sản phẩm nổi bật</a>
                    <a href="index.php?blocks=menusp&fill=tatcasanpham">Tất cả sản phẩm</a>
                </div>
               
            </div>
            <div class="menusp-right">
                <div class="menusp-right-head">
                    <h3><?php echo $head ?></h3>

                </div>
                <div class="newsanpham_main">
                    <div class="newsanpham_container">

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
                                        <a href="index.php?blocks=sanpham&id_sp=<?php echo $productId ?>"><?php echo $productName ?></a>
                                        <p><?php echo $productGia ?>đ</p>
                                    </div>
                                    <input type="hidden" value="<?php echo $productId ?>">
                                </div>

                            <?php
                            }
                            ?>
                        </div>
                    </div>




                </div>
                <?php
                panigation(20,$naruto[1])
                ?>
    <link rel="stylesheet" href="./src/css/panigation.css">

            </div>
        </div>
    </div>
   

<?php
} 

else {
    echo 'Không tìm thấy trang';
}

?>


