<?php
require_once "../../../web cake/function.php";
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../../src/css/admin.css" />
    <link rel="stylesheet" href="../../src/css/editsp.css" />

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
                <div class="menu_item"><a href="./admin.php">Trang chủ</a></div>
                <div class="menu_item"><a href="?blocks=themsanpham">Thêm sản phẩm</a></div>
                <div class="menu_item"><a href="?blocks=capnhatsanpham">Cập nhật sản phẩm</a></div>
                <div class="menu_item"><a href="?blocks=duyetdonhang">duyệt đơn hàng</a></div>
            </div>
            
            <div class="menu_right">
                <div class="username">
                    <p>Xin chào: <span><?php echo $_COOKIE['user'] ?></span></p>
                </div>
                <a href="?logout=true">Thoát</a>
            </div>
        </div>
        <div class="container">
            <?php
            if (isset($_GET['blocks'])) {
                if ($_GET['blocks'] == 'themsanpham') {
                    require 'themsp.php';
                } elseif ($_GET['blocks'] == 'capnhatsanpham') {
                    require 'capnhatsp.php';
                }elseif ($_GET['blocks'] == 'suasanpham') {
                    require 'editsp.php';
                } elseif ($_GET['blocks'] == 'duyetdonhang') {
                    require 'xemsp.php';
                } 
            } else {
                echo '<div class="logo"></div>';
            }
            
            ?>
        </div>
    </div>
</body>

</html>