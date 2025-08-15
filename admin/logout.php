<?php
session_start();
session_unset();
session_destroy();
// Đặt thông báo đăng xuất thành công
session_start();
$_SESSION['logout_success'] = true;
header('Location: ../forum/index.php');
exit;
