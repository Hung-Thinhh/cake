<?php include('../web cake/function.php') ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://kit.fontawesome.com/2f8f4ab12a.js" crossorigin="anonymous"></script>
    <title>home</title>

</head>
<?php
$ok = lay();
?>


<?php
    require_once '../web cake/function.php';
    
    $message = ""; 

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_POST["username"];
        $email = $_POST["email"];
        $password = $_POST["password"];
  
        if (create_func($username, $password, $email)) {
            $message = "Tạo tài khoản thành công!";
        } else {
            $message = "Không thể tạo tài khoản!";
        }
    }
?>
<body>
    
    <?php
    include('../web cake//view//page//header.php');
    include('../web cake//view//user//slider.php');
    include('../web cake//view//user//newsanpham.php');
    include('../web cake//view//page//footer.php');
    
    while ($row = mysqli_fetch_assoc($ok)) {
    ?>
        <div><?php echo  $row['mota'] ?></div>
    <?php } ?>
</body>


</html>