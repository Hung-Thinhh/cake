<?php include('conn.php') ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../src/css/giohang.css" />
    <title>home</title>

</head>
<?php
$ok = lay();
?>



<body>
    
    <?php
    
    while ($row = mysqli_fetch_assoc($ok)) {
    ?>
        <div><?php echo  $row['mota'] ?></div>
    <?php } ?>
</body>


</html>