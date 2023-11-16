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

        $query = "SELECT * FROM user WHERE ten = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_assoc($result);
            if (password_verify($password, $row['pass'])) {
                $_SESSION['user'] = $username;
                $_SESSION['ten'] = $row['ten'];
                header("Location: index.php");
                exit;
            } else {
                echo "Thông tin đăng nhập không chính xác.";
            }
        } else {
            echo "Thông tin đăng nhập không chính xác.";
        }
    }
}

function create_func($username, $password, $email) {
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO taikhoan (id, ten, pass, email) VALUES (2, '$username', '$hashed_password', '$email')";
    $result = _query($sql);

    if ($result) {
        return true;
    } else {
        return false;
    }
}
?>
