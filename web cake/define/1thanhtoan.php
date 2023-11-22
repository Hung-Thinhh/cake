<?php
include('../function.php');



if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $searchValue = $_POST['searchValue'];
    $result = tha();

    // Kiểm tra kết quả
    if ($result) {
        echo "Đã thanh toán thành công!";
    } else {
        echo "Có lỗi xảy ra trong quá trình thanh toán.";
    }
}
