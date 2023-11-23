<?php include('./function.php') ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>home</title>
</head>


<body>


    <?php
    include('./view/page/header.php');
    if (isset($_GET["blocks"])) {
        $p = $_GET["blocks"]; //pages/$p.".php"
        require "view/user/" . $p . ".php";
    } elseif (isset($_GET['dangxuat'])) {
        if(isset($_COOKIE['user'])) {
            setcookie('user', '', time() - 3600, '/');
            header('location:./index.php');
        }else {
            header('location:./index.php');
        }
    } else {
        include('./view/user/slider.php');
        include('./view/user/newsanpham.php');
        include('./view/user/story.php');
    }

    include('./view/page/footer.php');
    ?>
    <link rel="stylesheet" href="./src/css/panigation.css">

</body>

</html>