<?php
session_start();

define('DBHOST', 'localhost');
define('DBUSER', 'root');
define('DBPW', '');
define('DBNAME', 'cake');
$conn = mysqli_connect(DBHOST, DBUSER, DBPW, DBNAME);
if (!$conn) {
    echo "Kết nối thất bại";
    die();
}

function _query($sql)
{
    global $conn;
    return mysqli_query($conn, $sql);
}

function check_login()
{
    if (isset($_SESSION['user'])) {
        return;
    } else {
        header("Location: login.php");
    }
}

function lay()
{
    $sql = "SELECT * FROM sanpham";
    return _query($sql);
}

function check($conn)
{
    if (isset($_POST['username']) && isset($_POST['password'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];


        $query = "SELECT * FROM taiKhoan WHERE user = ? AND pass = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, 'ss', $username, $password);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) == 1) {

            $_SESSION['user'] = $username;
            header("Location: admin.php");
            $row = mysqli_fetch_assoc($result);
            $hovaten = $row['ho'] . ' ' . $row['ten'];
            $_SESSION['hovaten'] = $hovaten;
            exit;
        } else {
            echo "Thông tin đăng nhập không chính xác.";
        }
    }
}

if (isset($_POST['register'])) {
    $password = $_POST['password'];
    $email = $_POST['email'];

    $sql = "INSERT INTO taiKhoan (pass, email) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'sssss', $username, $password, $hovaten, $email);
    mysqli_stmt_execute($stmt);

    if (mysqli_affected_rows($conn) == 1) {
        echo "Đăng ký thành công.";
    } else {
        echo "Đăng ký thất bại.";
    }
}
?>
