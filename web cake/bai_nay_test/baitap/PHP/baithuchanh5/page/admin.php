<?php include("../conn.php"); ?>
<?php check_login() ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="../css/ad_product.css">
    <link rel="stylesheet" href="../css/CapNhatSP.css">
    <link rel="stylesheet" href="../css/chitietsanpham.css">
    <link rel="stylesheet" href="../css/CapNhatLoai.css">
    <script src="https://kit.fontawesome.com/c77b519096.js" crossorigin="anonymous"></script>
</head>

<body>
    <div class="main">
        <header>
            <div class="header_img">
                <img src="https://pm1.aminoapps.com/7015/0102226ac2e9bd46eec572464ee9b7ed010be3a6r1-1500-500v2_hq.jpg"
                    alt="">
            </div>
            <div class="header_menu">
                <div class="left_item">
                    <a href="/baitap/PHP/baithuchanh5/page/admin.php" class="home">Trang chủ</a>
                    <div class="more">
                        Thêm
                        <div class="more_more">
                            <a href="?them=1">thêm sản phẩm</a>
                            <a href="?themnhom=1">thêm nhóm</a>
                        </div>
                    </div>
                    <a href="?CapNhatSP=1" class="update-item">Cập Nhật Sản Phẩm</a>
                    <a href="/baitap/PHP/baithuchanh5/page/captaikhoan.php"
                        class="create-account">Cấp Tài Khoản</a>
                </div>

                <div class="right_item">
                    <label for="">Xin chào:
                        <?php echo $_SESSION['hovaten']; ?>
                    </label>
                    <a href="logout.php" class="exit">Thoát</a>
                </div>
            </div>
        </header>

        <div class="content">

            <section class="module">
               


            

                <?php
                if (isset($_GET['xem'])) {
                    $productID = $_GET['xem']; // ID sản phẩm cần lấy thông tin
                
                    $result = lay1SanPham($productID);
                    if ($result) {
                        $row = mysqli_fetch_assoc($result); // Lấy dữ liệu của sản phẩm
                    } else {
                        echo "Truy vấn không thành công";
                    }
                }
                ?>
<?php in();?>
                <div style="<?php if (isset($_GET['xem'])) {
                    echo 'display: block;';
                } else {
                    echo 'display: none;';
                } ?>" class="oppo">
                    <div>
                        <?php echo '<h2>' . $row['ten'] . '</h2>'; ?>
                        <hr>
                        <div class="giaohang">
                            <div class="km">
                                <img src="<?php echo $row['hinh']; ?>" alt="">
                                <div class="info">
                                    <div class="datmua">
                                        <div class="muangay">
                                            <?php echo '<div>' . $row['moTa'] . '</div>'; ?>
                                        </div>
                                        <?php echo '<p class="sdt">Giá: ' . $row['gia'] . '</p>'; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                
                <?php 
                if(isset($_GET['CapNhatLoai'])) {
                   include('CapNhatLoai.php');
                }?>
                <?php
                add_product($conn);
                if (isset($_GET['them'])) {
                    include("add_products.php");
                } elseif (isset($_GET['themnhom'])) {
                    include("themnhom.php");
                } elseif (isset($_GET['CapNhatSP'])) {
                    include("CapNhatSP.php");
                } 
                else {
                    return;
                }?>
                <?php if (isset($_GET['xoa'])) {
                    $id=$_GET['xoa'];
                    xoasanpham($id);
                }elseif (isset($_GET['sua'])) {
                    include("sua.php");
                }?>

            </section>
            <div class="change_btn">
                thực hiện..........
            </div>
        </div>
    </div>
</body>

</html>