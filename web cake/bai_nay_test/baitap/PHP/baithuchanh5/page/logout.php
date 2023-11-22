<?php
session_start();

// Xóa toàn bộ session data
$_SESSION = array();

// Xóa tất cả các cookie liên quan đến session (nếu có)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Cuối cùng, xóa session
session_destroy();

// Chuyển hướng về trang đăng nhập hoặc trang chính
header("Location: login.php"); // Thay thế bằng đường dẫn tới trang đăng nhập của bạn
exit;
?>
