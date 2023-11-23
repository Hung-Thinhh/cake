<?php
include('function.php');

// Check login status
$result = check_login();

if ($result) {
    $user = mysqli_fetch_assoc($result);

    if ($user['quyen'] == 1) {
        // Redirect to admin page
        header('location: ./index.php');
    }
} else {
    // Redirect to index page if not logged in
    header('location: ./index.php');
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./src/css/admin.css" />
    <link rel="stylesheet" href="./src/css/editsp.css" />

</head>

<body>
    <div class="main">
        <div class="bg_top">
            <div class="text">Quản lý hệ thống bán hàng</div>
            <div class="bang"></div>
            <div class="co1"></div>
            <div class="co2"></div>
        </div>
        <div class="menu">
            <div class="menu_left">
                <div class="menu_item"><a href="/cake-1/web%20cake">Trang chủ</a></div>
                <div class="menu_item"><a href="?blocks=themsanpham">Thêm sản phẩm</a></div>
                <div class="menu_item"><a href="?blocks=capnhatsanpham">Cập nhật sản phẩm</a></div>
                <div class="menu_item"><a href="?blocks=duyetdonhang">Duyệt đơn hàng</a></div>
            </div>

            <div class="menu_right">
                <div class="username">
                    <p>Xin chào: <span><?php echo $_COOKIE['user'] ?></span></p>
                </div>
                <a href="?dangxuat=true">Thoát</a>
            </div>
        </div>
        <div class="container">
            <?php
            if (isset($_GET['blocks'])) { // kiểm tra đường link có blocks
                if ($_GET['blocks'] == 'themsanpham') {
                    include('./view/admin/themsp.php');
                } elseif ($_GET['blocks'] == 'capnhatsanpham') {
                    include('./view/admin/capnhatsp.php');
                } elseif ($_GET['blocks'] == 'suasanpham') {
                    include('./view/admin/editsp.php');
                } elseif ($_GET['blocks'] == 'duyetdonhang') {
                    include('./view/admin/duyetdonhang.php');
                    if (isset($_GET['tinhtrang'])) {
                        if ($_GET['tinhtrang'] == 'duyet') {
                            duyetdonhang($_GET['id_hd']);
                        } elseif ($_GET['tinhtrang'] == 'xoa') {
                            xoaHd($_GET['id_hd']);
                            xoacthd($_GET['id_hd']);
                        }
                    }
                } elseif ($_GET['blocks'] == 'xemsanpham') {
                    $detail_news = lay1sp($_GET['idsp']);
                    $ten = $detail_news['ten_sp'];
                    $gia = $detail_news['gia'];
                    $mota = $detail_news['mota'];
                    $hinh = $detail_news['anh'];
                    $luotban = $detail_news['luot_ban'];
                    $formatGia = number_format($gia, 0, ',', '.');
                    echo "<div class='detail_news'>
                        <div class='img'>
                            <img src='./src/img/{$hinh}' alt='Hình sản phẩm'>
                        </div>
                        <div class='info'>
                            <p class='tensp'>{$ten}</p>
                            <p>{$mota}</p>
                            <p>{$formatGia} VND</p>
                            <p>lượt bán: {$luotban}</p>
                        </div>
                    </div>";
                } elseif ($_GET['blocks'] == 'xoasanpham') {
                    if (xoaSp($_GET['idsp'])) {
                        echo "Xoá sản phẩm thành công!";
                    } else {
                        echo "Không thể xoá sản phẩm này!";
                    }
                }
            } elseif (isset($_GET['dangxuat'])) {
                if (isset($_COOKIE['user'])) {
                    setcookie('user', '', time() - 3600, '/');
                    header('location:./index.php');
                } else {
                    header('location:./admin.php');
                }
            } else {
                echo '<div class="logo">
                <img src="./src/img/title.png" alt="" style="width: 100%;">
                </div>';
            }

            ?>
        </div>
    </div>
</body>

</html>