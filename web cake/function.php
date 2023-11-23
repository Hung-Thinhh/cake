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

function panigation($countPage, $S)
{
    //lấy param
    $params = $_GET;
    // Biến đổi mảng thành chuỗi param=value
    if (count($params) < 3){
        $link = http_build_query($params, '', '&');
    }else{
        // Xóa param cuối cùng khỏi mảng
        array_pop($params);
        $link = http_build_query($params, '', '&');
    }
    $totalPages = ceil($S / $countPage);
    echo "<div class='pagination'>";
    for ($i = 1; $i <= $totalPages; $i++) {
        if (isset($_GET['page']) ? $i == $_GET['page'] : $i == 1) {
            echo "<a class='hien' href='?$link&page=$i'>$i</a> ";
        } else {
            echo "<a href='?$link&page=$i'>$i</a> ";
        }
    }
    echo "</div>";
}

function layHetSp($page, $count)
{
    $S = ($page - 1) * $count;
    $sql = "SELECT * FROM sanpham LIMIT $count OFFSET $S";
    $result =  _query($sql);
    $rowCount = mysqli_num_rows(_query("SELECT * FROM sanpham"));
    return [$result, $rowCount];
}
function laySearch($value, $page, $count)
{
    $S = ($page - 1) * $count;
    $sql = "SELECT * FROM sanpham WHERE ten_sp LIKE '%$value%' LIMIT $count OFFSET $S";
    $result =  _query($sql);
    $rowCount = mysqli_num_rows(_query("SELECT * FROM sanpham WHERE ten_sp LIKE '%$value%'"));
    return [$result, $rowCount];
}

function laySpnew($page, $count)
{
    $S = ($page - 1) * $count;
    $sql = "SELECT * FROM sanpham ORDER BY id DESC  LIMIT $count OFFSET $S ";
    $result =  _query($sql);
    $rowCount = mysqli_num_rows(_query("SELECT * FROM sanpham ORDER BY id DESC"));
    return [$result, $rowCount];
}

function laySpnoibat($page, $count)
{
    $S = ($page - 1) * $count;
    $sql = "SELECT * FROM sanpham ORDER BY luot_ban DESC LIMIT $count OFFSET $S ";
    $result =  _query($sql);
    $rowCount = mysqli_num_rows(_query("SELECT * FROM sanpham ORDER BY luot_ban DESC"));
    return [$result, $rowCount];
}
function lay1Sp($id)
{
    $sql = "SELECT anh,gia,sanpham.id,mota,ten_sp,ten_size FROM sanpham JOIN size ON sanpham.id = size.id_sp WHERE sanpham.id = $id;";
    $query = _query($sql);
    if ($query){
    return mysqli_fetch_assoc($query);
    }
    else{
        return false;
    }
}



function layhetnguoidung($n)
{
    $sql = "SELECT * FROM sanpham LIMIT $n";
    return _query($sql);
}

function laysptheoloai($id_loai, $n)
{
    $sql = "SELECT sanpham.id,ten_sp,anh,gia,id_loai FROM sanpham,loai WHERE id_loai=$id_loai AND id_loai=loai.id LIMIT $n;";
    return _query($sql);
}
function loai()
{
    $sql = "SELECT * FROM loai";
    return _query($sql);
}

function tha()
{
    $user = $_COOKIE['user'];
    $sql = "DELETE FROM cart WHERE id_user = (SELECT id FROM user WHERE ten = '$user');";
    return _query($sql);
}
function thanhtoan($diachi, $ngaythang, $SDT, $tongtien, $conn, $id_sp)
{
    $user = $_COOKIE['user'];
    $sql = "INSERT INTO dondathang(diachi, id_kh, Ngaydathang, SDT, tinhtrang, Tongtien,id_sp) 
            VALUES('$diachi', (SELECT id FROM user WHERE ten = '$user'), '$ngaythang', $SDT, 'chờ duyệt', $tongtien,$id_sp)";
    $result = _query($sql);
    if (!$result) {
        echo "Lỗi SQL: " . mysqli_error($conn);

        return _query($sql);
    }
}

function laysptronggiohang()
{
    $user = $_COOKIE['user'];
    $sql = "SELECT DISTINCT soluong,sanpham.anh,sanpham.id,sanpham.gia,size.ten_size,sanpham.ten_sp  FROM cart,sanpham,size,user WHERE sanpham.id=size.id_sp AND cart.id_sp=sanpham.id and ten='$user' AND user.id = cart.id_user";
    return _query($sql);
}
function capnhatsanpham($anh,$id,$gia,$trangthai,$mota,$id_loai,$tensanpham)
{
    $sql = "UPDATE sanpham SET anh = $anh,gia = $gia, id_loai = $id_loai,mota = '$mota',ten_sp = '$tensanpham',trangthai = '$trangthai' WHERE id=$id;";
    return _query($sql);
}
function themvaogiohang($id, $count)
{
    global $conn;
    $user = $_COOKIE['user'];
    $get_id = "SELECT id FROM user WHERE user.ten = ?";
    $haha = _query_prepared($get_id, [$user], $conn);
    $iduser = mysqli_fetch_assoc($haha)['id'];

    $sql = "SELECT * FROM cart WHERE id_user = ?";
    $user_form_cart = _query_prepared($sql, [$iduser], $conn);

    foreach ($user_form_cart as $row) {
        if ($row["id_user"] == $iduser && $row["id_sp"] == $id) {
            $current_count = $row["soluong"] + $count;
            $sql_update = "UPDATE cart SET soluong = ? WHERE id_user = ? AND id_sp = ?";
            return _query_prepared($sql_update, [$current_count, $iduser, $id], $conn);
        }
    }

    $sql_insert = "INSERT INTO cart(id_sp, soluong, id_Size, id_user) VALUES (?, ?, '1', ?)";
    return _query_prepared($sql_insert, [$id, $count, $iduser], $conn);
}

function _query_prepared($sql, $params, $conn)
{
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt === false) {
        die(mysqli_error($conn));
    }

    if (!empty($params)) {
        mysqli_stmt_bind_param($stmt, str_repeat('s', count($params)), ...$params);
    }

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);

    return $result;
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



function updateSp($tensp, $gia, $loai,$mota,$anh,$idsp){
    $sql = "UPDATE sanpham SET ten='$tensp', moTa='$mota', gia='$gia', loai='$loai', hinh='$anh' WHERE id='$idsp'";
    return _query($sql);
}
function xoaSp($idsp){
    $sql = "DELETE FROM sanpham WHERE id='$idsp'";
    return _query($sql);
}