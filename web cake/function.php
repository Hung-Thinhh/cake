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
};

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


function laySpnew($n)
{
    $sql = "SELECT * FROM sanpham ORDER BY id DESC  LIMIT $n ";
    return _query($sql);
}

function laySpnoibat($n)
{
    $sql = "SELECT * FROM sanpham ORDER BY luot_ban DESC LIMIT $n ";
    return _query($sql);
}
function lay1Sp($id)
{
    $sql = "SELECT anh,gia,sanpham.id,mota,ten_sp,ten_size FROM sanpham JOIN size ON sanpham.id = size.id_sp WHERE sanpham.id = $id;";
    return _query($sql);
}



function layhetnguoidung($n)
{
    $sql = "SELECT * FROM sanpham LIMIT $n";
    return _query($sql);
}

function laysptheoloai($id_loai,$n){
    $sql = "SELECT sanpham.id,ten_sp,anh,gia,id_loai FROM sanpham,loai WHERE id_loai=$id_loai AND id_loai=loai.id LIMIT $n;";
    return _query($sql);
}

function laysptronggiohang()
{
    $user = $_COOKIE['user'];
    $sql = "SELECT soluong,sanpham.anh,sanpham.id,sanpham.gia,size.ten_size,sanpham.ten_sp  FROM cart,sanpham,size,user WHERE sanpham.id=size.id_sp AND cart.id_sp=sanpham.id and ten='$user' AND user.id = cart.id_user LIMIT 4";
    return _query($sql);
}
function themvaogiohang($id,$count)
{
    $user = $_COOKIE['user'];
    $get_id = "SELECT id FROM user where user.ten = '$user'";
    $haha = _query($get_id);
    $iduser = mysqli_fetch_assoc($haha)['id'];
    $sql = "INSERT INTO cart(id_sp,soluong,id_Size,id_user) VALUES ($id  ,'$count'  ,'1' , '$iduser')";
    return _query($sql);
}
function login($conn)
{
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
            // Tạo cookie với tên người dùng
            setcookie('user', $username, time() + (86400 * 30), "/"); // Cookie tồn tại trong 30 ngày
        } else {
            echo "Thông tin đăng nhập không chính xác.";
        }
    } else {
        echo "Thông tin đăng nhập không chính xác.";
    }
}





function register($conn)
{
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $check_query = "SELECT * FROM user WHERE ten = ?";
    $check_stmt = mysqli_prepare($conn, $check_query);
    mysqli_stmt_bind_param($check_stmt, 's', $username);
    mysqli_stmt_execute($check_stmt);
    $check_result = mysqli_stmt_get_result($check_stmt);

    if (mysqli_num_rows($check_result) > 0) {
        echo "Tên người dùng đã tồn tại. Vui lòng chọn một tên khác.";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $insert_query = "INSERT INTO user (ten, email, pass) VALUES (?, ?, ?)";
        $insert_stmt = mysqli_prepare($conn, $insert_query);
        mysqli_stmt_bind_param($insert_stmt, 'sss', $username, $email, $hashed_password);

        if (mysqli_stmt_execute($insert_stmt)) {
            // Tạo cookie với tên người dùng
            // setcookie('user', $username, time() + (86400 * 30), "/"); // Cookie tồn tại trong 30 ngày
            echo "Đăng ký thành công. Bạn có thể đăng nhập ngay bây giờ.";
        } else {
            echo "Đã xảy ra lỗi trong quá trình đăng ký. Vui lòng thử lại.";
        }

    }
}
?>
