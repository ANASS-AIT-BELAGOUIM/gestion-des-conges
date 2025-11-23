<?php
session_start();

// مسح جميع بيانات الجلسة
// $_SESSION = [];

// مسح الكوكيز ديال الجلسة إلا كانت موجودة
// if (ini_get("session.use_cookies")) {
//     $params = session_get_cookie_params();
//     setcookie(session_name(), '', time() - 42000,
//         $params["path"], $params["domain"],
//         $params["secure"], $params["httponly"]
//     );
// }

// تدمير الجلسة

session_unset();
session_destroy();
// Prevent caching
// header("Cache-Control: no-cache, no-store, must-revalidate");
// header("Pragma: no-cache");
// header("Expires: 0");

// redirect للصفحة ديال login php
header("Location: ../Frontend/login.php");
exit();
?>