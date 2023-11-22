<?php
session_start();

define('DBHOST', 'localhost');
define('DBUSER', 'root');
define('DBPW', '');
define('DBNAME', 'THUCHANH');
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
function add_product($conn)
{
    if (isset($_GET['product_name']) && isset($_GET['product_describe']) && isset($_GET['product_price']) && isset($_GET['product_img'])) {
        $product_name = $_GET['product_name'];
        $product_describe = $_GET['product_describe'];
        $product_price = $_GET['product_price'];
        $product_img = $_GET['product_img'];
        $loai = $_GET['loai'];


        $query_max_id = "SELECT MAX(id) AS max_id FROM sanpham";
        $result = mysqli_query($conn, $query_max_id);
        $row = mysqli_fetch_assoc($result);
        $max_id = $row['max_id'];


        if ($max_id === null) {
            $id = 1;
        } else {

            $id = $max_id + 1;
        }


        $query = "INSERT INTO sanpham (id, ten, mota, gia, hinh, loai) VALUES ('$id', '$product_name', '$product_describe', '$product_price', '$product_img', '$loai')";

        if (mysqli_query($conn, $query)) {
            echo "Dữ liệu đã được thêm vào cơ sở dữ liệu thành công.";
        } else {
            echo "Lỗi: " . $query . "<br>" . mysqli_error($conn);
        }
    }
}


function updateSp($tensp, $gia, $loai, $mota, $anh, $id)
{
    $sql = "UPDATE sanpham SET ten = '$tensp', mota = '$mota', gia = $gia, hinh = '$anh', loai = $loai WHERE id = $id";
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

function laySanPhamMoi($n)
{
    $sql = "SELECT * FROM sanpham ORDER BY id DESC LIMIT $n";
    return _query($sql);
}

function lay1SanPham($productID)
{
    $sql = "SELECT * FROM sanPham WHERE id = $productID";
    return _query($sql);
}


function xoasanpham($id)
{
    $sql = "DELETE FROM sanPham WHERE id = $id";
    return _query($sql);
}


function layThuTuLonNhat($conn) {
    $sql = "SELECT MAX(thuTu) AS max_thuTu FROM loai";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    return $row['max_thuTu'];
}
function layLoaiTheoID($conn, $id) {
    $sql = "SELECT * FROM loai WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($result);
}
function xoaLoai($conn, $id) {
    $sql = "DELETE FROM loai WHERE id = $id";
    return mysqli_query($conn, $sql);
}
function capNhatLoai($conn, $id, $noiBat, $ten, $thuTu) {
    $sql = "UPDATE loai SET noiBat = $noiBat, ten = '$ten', thuTu = $thuTu WHERE id = $id";
    return mysqli_query($conn, $sql);
}
function themLoaiMoi($conn, $noiBat, $ten, $thuTu) {
    $sql = "INSERT INTO loai (noiBat, ten, thuTu) VALUES ($noiBat, '$ten', $thuTu)";
    return mysqli_query($conn, $sql);
}

function create_func($username, $password, $email, $sex, $ho, $ten) {
    
    $sql = "INSERT INTO taikhoan (user, pass, ho, ten, gioitinh, email, quyen) VALUES ('$username', '$password', '$ho', '$ten', '$sex', '$email', '1')";
    $result = _query($sql);

    if ($result) {
        return true; // Đăng nhập thành công

    }else{

        return false;
    }
}

function layhetloai($n)
{
    $sql = "SELECT * FROM loai ORDER BY thutu Asc LIMIT $n";
    return _query($sql);
}
?>