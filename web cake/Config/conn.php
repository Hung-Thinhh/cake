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
