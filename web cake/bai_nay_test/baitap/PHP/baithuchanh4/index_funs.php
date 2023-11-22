<?php
define('DBHOST', 'localhost');
define('DBUSER', 'root');
define('DBPW', '');
define('DBNAME', 'THUCHANH');
$conn = mysqli_connect(DBHOST, DBUSER, DBPW, DBNAME);
if ($conn) {
    mysqli_set_charset($conn, 'utf8');
} else {
    echo "Kết nối thất bại";
    die();
}

function _query($sql)
{
    global $conn;
    return mysqli_query($conn, $sql);
}

function layLoai()
{
    $sql = "SELECT ten FROM loai";
    return _query($sql);
}
function layTintuc($n)
{
    $sql = "SELECT tieude,id FROM tintuc order BY id DESC LIMIT $n";
    return _query($sql);
}
function chiTiet($id)
{
    $sql = "SELECT tieude, noidung FROM tintuc WHERE id = '$id'";
    $query = _query($sql);
    if ($query) {
        return mysqli_fetch_assoc($query);
    } else {
        return false;
    }
}
function laySanpham($n)
{
    $sql = "SELECT tieude,id FROM sanpham order BY id DESC LIMIT $n";
    return _query($sql);
}
function laySanPhamNoiBat($n) {
    $sql = "SELECT sanPham.* 
            FROM sanPham 
            INNER JOIN loai ON sanPham.loai = loai.id 
            WHERE loai.noibat = 1
            LIMIT $n";
    return _query($sql);
}

function laySanPhamMoi($n) {
    $sql = "SELECT sanPham.* 
            FROM sanPham 
            ORDER BY sanPham.id DESC
            LIMIT $n";
    return _query($sql);
}
function laySanPhamNoiBatMoi($n) {
    $sql = "SELECT sanPham.* 
            FROM sanPham 
            INNER JOIN loai ON sanPham.loai = loai.id 
            WHERE loai.noibat = 1
            ORDER BY sanPham.id DESC
            LIMIT $n";
    return _query($sql);
}


function chiTietsp($id)
{
    $sql = "SELECT ten, hinh, moTa FROM sanpham WHERE id = '$id'";
    $query = _query($sql);
    if ($query) {
        return mysqli_fetch_assoc($query);
    } else {
        return false;
    }
}


?>