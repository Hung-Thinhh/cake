<?php
    require_once "../conn.php";
    
    $message = ""; // Khởi tạo thông báo trống

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_POST["username"];
        $password = $_POST["password"];
        $ho = $_POST["ho"];
        $ten = $_POST["ten"];
        $email = $_POST["email"];
        $sex = $_POST["gender"];
  
        if (create_func($username, $password, $email, $sex, $ho, $ten)) {
            $message = "Tạo tài khoản thành công!";
        } else {
            $message = "Không thể tạo tài khoản!";
        }
    }
    in();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/captaikhoan.css">
    <script src="https://kit.fontawesome.com/c77b519096.js" crossorigin="anonymous"></script>
</head>

<body>
    <div class="main">
        <div class="header">
            <h1> Đăng Ký</h1>
            <i class="fa-solid fa-xmark"></i>
        </div>
        <div class="message"><?php echo $message; ?></div> <!-- Hiển thị thông báo -->
        <form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>">
            <div class="form_main">
                <div class="hoten">
                    <div>
                        <label for="ho">Họ:</label>
                        <input type="text" id="ho" name="ho">
                    </div>
                    <div>
                        <label for="ten">Tên:</label>
                        <input type="text" id="ten" name="ten">
                    </div>
                </div>
                <p>Chọn giới tính:</p>
                <div class="gioitinh">
                    <div>
                        <input type="radio" id="0" name="gender" value="0">
                        <label for="0">Nam</label><br>
                    </div>
                    <div>
                        <input type="radio" id="1" name="gender" value="1">
                        <label for="1">Nữ</label><br>
                    </div>
                </div>
                <p>Email:</p>
                <div class="email">
                    <input type="text" id="email" placeholder="Nhập Email" name="email">
                </div>
                <div class="item">
                    <label for="quequan">Tài khoản:</label>
                    <input type="text" placeholder="Nhập tên tài khoản" id="username" name="username">
                </div>
                <div class="item">
                    <label for="PASSWORD">Mật Khẩu:</label>
                    <input type="text" placeholder="Nhập mật khẩu" id="password" name="password">
                </div>
            </div>
            <div class="sign_up">
                <input type="submit" value="Tạo">
            </div>
        </form>
    </div>
</body>

</html>
