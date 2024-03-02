<?php
define('DBHOST', 'localhost');
define('DBUSER', 'root');
define('DBPW', '');
define('DBNAME', 'cake'); // cấu hình server hoặc database

$conn = mysqli_connect(DBHOST, DBUSER, DBPW, DBNAME); // kết nối cơ sở dũ liệu 

if (!$conn) {
    echo "Kết nối thất bại";
    die();
};

function _query($sql)
{
    global $conn;
    return mysqli_query($conn, $sql); //chạy câu query {$sql là câu truy vấn vd : select * from sanpahm}
}

function check_login()
{
    if (isset($_COOKIE['user'])) {
        $ten=$_COOKIE['user'];
        $sql="SELECT quyen FROM user WHERE ten='$ten'";//
        return _query($sql);
    } else {
        return false; //s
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
    if ($totalPages<2 ){
        return;
    }else{
    for ($i = 1; $i <= $totalPages; $i++) {
        if (isset($_GET['page']) ? $i == $_GET['page'] : $i == 1) {
            echo "<a class='hien' href='?$link&page=$i'>$i</a> ";
        } else {
            echo "<a href='?$link&page=$i'>$i</a> ";
        }
    }}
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
function laybanhsn($page, $count)
{
    $S = ($page - 1) * $count;
    $sql = "SELECT * FROM sanpham WHERE id_loai='1' LIMIT $count OFFSET $S";
    $result =  _query($sql);
    $rowCount = mysqli_num_rows(_query("SELECT * FROM sanpham WHERE id_loai='2'"));
    return [$result, $rowCount];
}
function layphukien($page, $count)
{
    $S = ($page - 1) * $count;
    $sql = "SELECT * FROM sanpham WHERE id_loai='2' LIMIT $count OFFSET $S";
    $result =  _query($sql);
    $rowCount = mysqli_num_rows(_query("SELECT * FROM sanpham WHERE id_loai='2'"));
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
    $sql = "SELECT anh,gia,sanpham.id,mota,ten_sp,id_loai,luot_ban FROM sanpham  WHERE sanpham.id = $id;";
    $query = _query($sql); //chạy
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
function thanhtoan($diachi, $SDT, $tongtien, $info,$hoten)
{
    global $conn;
    $user = $_COOKIE['user'];
    $sql = "INSERT INTO dondathang(diachi, id_kh, SDT, tinhtrang, Tongtien,hoten) 
            VALUES('$diachi', (SELECT id FROM user WHERE ten = '$user'), '$SDT', 'chờ duyệt', '$tongtien','$hoten')";
     $result=_query($sql);
    $insertedId = mysqli_insert_id($conn);
    // return $insertedId;
    $data = json_decode($info, true);
    if(!$result || count($data)<1){
        return 'haha';
    }else{
        
        foreach ($data as $item) {
            $id = $item['id'];
            $count = $item['count'];
            $query = "INSERT INTO `cthd` (`id_hd`, `id_sp`, `soluong`) VALUES (' $insertedId', '$id', '$count')";
            _query($query);
        }
        return 'hoho';
    }
    
    
}

function laysptronggiohang()
{
    $user = $_COOKIE['user'];
    $sql = "SELECT DISTINCT soluong,sanpham.anh,sanpham.id,sanpham.gia,sanpham.ten_sp  FROM cart,sanpham,user WHERE cart.id_sp=sanpham.id and ten='$user' AND user.id = cart.id_user";
    return _query($sql);
}

function xoagiohang($id)
{
    $user = $_COOKIE['user'];
    $sql = "DELETE FROM cart WHERE id_sp = $id AND id_user = (SELECT id FROM user WHERE ten = '$user');";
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

    $sql_insert = "INSERT INTO cart(id_sp, soluong, id_user, id_Size) VALUES (?, ?, ?,'1')";

    echo _query_prepared($sql_insert, [$id, $count, $iduser], $conn);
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
            $ten=$_COOKIE['user'];
            $sql="SELECT quyen FROM user WHERE ten='$ten'";
            $after= _query($sql);
            if(mysqli_fetch_assoc($after)['quyen']==0){
                header('location:./admin.php');
            }else{
                header('location:./index.php');
            }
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

        $insert_query = "INSERT INTO user (ten, email, pass,quyen) VALUES (?, ?, ?,'1')";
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
    $sql = "UPDATE sanpham SET ten_sp='$tensp', mota='$mota', gia='$gia', id_loai='$loai', anh='$anh' WHERE id='$idsp'";
    return _query($sql);
}

function themsp($tensp, $gia, $loai, $mota, $anh) {
    $sql = "INSERT INTO sanpham (ten_sp, mota, gia, id_loai, anh) VALUES ('$tensp', '$mota', '$gia', '$loai', '$anh')";
    return _query($sql);
}



function xoaSp($idsp){
    $sql = "DELETE FROM sanpham WHERE id='$idsp'";
    return _query($sql);
}

function duyetdonhang($id_hd){
    $sql = "UPDATE dondathang SET tinhtrang = 'Duyệt Thành Công' WHERE id = $id_hd; ";
    return _query($sql);
}
function laydonhang(){
    $sql = "SELECT sanpham.ten_sp,dondathang.id,tinhtrang,dondathang.id_kh,sanpham.anh,Ngaydathang,SUM(cthd.soluong) AS tong_so_san_pham,SUM(gia * soluong) AS tong_tien FROM dondathang JOIN cthd ON dondathang.id = cthd.id_hd JOIN sanpham ON cthd.id_sp = sanpham.id GROUP BY dondathang.id;";
    return _query($sql);
}
function laydonhanguser(){
    $ten=$_COOKIE['user'];
    $sql="SELECT id FROM user WHERE ten='$ten'";//
    $id= mysqli_fetch_assoc(_query($sql))['id'];

    $sql2 = "SELECT sanpham.ten_sp,dondathang.id,tinhtrang,dondathang.id_kh,sanpham.anh,Ngaydathang,SUM(cthd.soluong) AS tong_so_san_pham,SUM(gia * soluong) AS tong_tien FROM dondathang JOIN cthd ON dondathang.id = cthd.id_hd JOIN sanpham ON cthd.id_sp = sanpham.id where id_kh = '$id' GROUP BY dondathang.id;";
    return _query($sql2);
}

function xoaHd($id_hd){
    $sql = "DELETE FROM dondathang WHERE id='$id_hd';";
    return _query($sql);
}
function xoacthd($id_hd){
    $sql = "DELETE FROM cthd WHERE id_hd = $id_hd;";
    return _query($sql);
}


