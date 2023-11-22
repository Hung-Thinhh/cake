<div class="main">     
        <ul class="list-item">
            <li>
                <i class="fa-solid fa-mobile-screen-button"></i>
                <a href="">Điện thoại</a>
            </li>
            <li>
                <i class="fa-solid fa-laptop"></i>
                <a href="">Laptop</a>
            </li>
            <li>
                <i class="fa-solid fa-table"></i>
                <a href="google.com">Tablet</a>
            </li>
            <li class="phukien">
                <i class="fa-solid fa-headphones"></i>
                <a href="google.com">Phụ kiện</a>
                <i class="fa-solid fa-caret-down"></i>
                <div class="phukien_item">
                    <?php 
                    $kinds = layLoai();
                    while ($row = mysqli_fetch_assoc($kinds)){
                    ?>
                    <a href="#">
                        <p><?php echo $row ['ten'] ?></p>
                    </a>
                    <?php }?>
                </div>
            </li>
            <li>
                <i class="fa-regular fa-clock"></i>
                <a href="">Đồng hồ thông minh</a>
            </li>
            <li>
                <i class="fa-solid fa-clock"></i>
                <a href="google.com">Đồng hồ thời trang</a>
            </li>
            <li class="PC">
                <i class="fa-solid fa-desktop"></i>
                <a href="google.com">PC,Máy</a> 
                <i class="fa-solid fa-caret-down"></i>
                <div class="PC_item">
                <?php 
                    $kinds = layLoai();
                    while ($row = mysqli_fetch_assoc($kinds)){
                    ?>
                    <a href="#">
                        <p><?php echo $row ['ten'] ?></p>
                    </a>
                    <?php }?>
                </div>
            </li>
            <li class="ancom">
                <a href="google.com">Máy cũ giá rẻ</a>
            </li>
            <li class="ancom">
                <a href="google.com">Sim, Thẻ cào Giảm 5%</a>
            </li>
            <li class="ancom">
                <a href="google.com">Trả góp, điện nước</a>
            </li>

        </ul>

    </div>