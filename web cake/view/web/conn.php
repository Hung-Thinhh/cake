<?php
    define('DBHOST', 'localhost');
    define('DBUSER', 'root');
    define('DBPW', '');
    define('DBNAME', 'cake');
    $conn = mysqli_connect(DBHOST, DBUSER, DBPW, DBNAME);
    if ($conn){
        mysqli_set_charset($conn, 'utf8');
    }
    else{
        echo "Kết nối thất bại";                
        die();
    }

function _query($sql){
    global $conn;
    return mysqli_query($conn, $sql);
}

function lay(){
    $sql = "SELECT * FROM sanpham";
    return _query($sql);
}

?>