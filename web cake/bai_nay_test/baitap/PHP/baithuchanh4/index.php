<?php include("index_funs.php"); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/sanphammoitieude.css">
    <link rel="stylesheet" href="css/header_menu.css">
    <script src="https://kit.fontawesome.com/c77b519096.js" crossorigin="anonymous"></script>
</head>

<body>
    <?php include("page/top.php"); ?>
    <div class="container">
        <div class="sanphammoitieude">
            <h1> Sản Phẩm Mới Nhất</h1>
        </div>
        <?php include("page/newproducts.php") ?>
        <div class="sanpham_tintuc">
            <div class="left_container">
                <?php
                if (isset($_GET['id'])) {
                    $id = $_GET['id'];
                    if ($id) {
                        include("page/detail_products.php");
                    }
                }else if (isset($_GET['idnew'])) {
                    $id = $_GET['idnew'];
                    if ($id) {
                        include("page/detail_news.php");
                    }
                    
                } else {
                    include("page/hotproducts.php");
                }
                ?>
                
            </div>
            <div class="right_container">
                <?php include("page/right.php") ?>
            </div>
        </div>
    </div>
</body>

</html>