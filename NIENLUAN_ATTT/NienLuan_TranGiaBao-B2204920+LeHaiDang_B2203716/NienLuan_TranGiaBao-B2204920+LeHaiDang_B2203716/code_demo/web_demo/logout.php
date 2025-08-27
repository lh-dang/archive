<?php
session_start();            // Bắt đầu session để có thể hủy
session_unset();            // Xóa toàn bộ biến session
session_destroy();          // Hủy session

// Xóa cookie session (nếu có)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Chuyển về trang đăng nhập
header("Location: index.php");
exit;
