<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="sanphammoitieude.css">
    <title>Document</title>
</head>
<body>
    <div class="hopchua">
        <img src="" alt="">
            <?php 
                $products = laySanPhamNoiBatMoi(6); 

                foreach ($products as $product) {
                    $productId = $product['id'];
                    $productName = $product['ten'];
                    $productGia = $product['gia'];
                    $productHinh = $product['hinh'];
                    
                    echo "<div class='khunghinh'>
                            <img src='$productHinh' alt='img'>
                            <h3 class='name'>
                                <a href='?id=$productId'>$productName</a>
                            </h3>
                            <div class='giaban'>
                                $productGia          
                            </div>
                            <button class='mua'><i class='fa-solid fa-cart-shopping'></i></button>
                        </div>";
                }
            ?>
        
    </div>
</body>
</html>