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
    if (isset($_COOKIE['user'])) {
        return true;
    } else {
       return false;
    }
}


function layHetSp()
{
    $sql = "SELECT * FROM sanpham";
    return _query($sql);
}


function laySp($n)
{
    $sql = "SELECT * FROM sanpham LIMIT $n";
    return _query($sql);
}


function layhetnguoidung($n)
{
    $sql = "SELECT * FROM sanpham LIMIT $n";
    return _query($sql);
}



function login($conn)
{
    $username = $_POST['username'];
    $password = $_POST['password'];


        $query = "SELECT * FROM user WHERE ten = ? AND pass = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, 'ss', $username, $password);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) == 1) {

            $_SESSION['user'] = $username;
            header("Location: index.php");
            $row = mysqli_fetch_assoc($result);
            $ten = $row['ten'];
            $_SESSION['ten'] = $ten;
            exit;
        } else {
            echo "Thông tin đăng nhập không chính xác.";
        }
    }
}
function create_func($username, $password, $email) {
    
    $sql = "INSERT INTO taikhoan (id,ten, pass, email) VALUES (2,'$username', '$password', '$email')";
    $result = _query($sql);

    if ($result) {
        return true; 

    }else{

        return false;
    }
}
?>
