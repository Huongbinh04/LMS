<?php
// 1. Thông tin kết nối đến MySQL
$host = "localhost";     // Máy chủ CSDL (trong XAMPP là localhost)
$user = "root";          // Tài khoản mặc định
$pass = "";              // Mật khẩu trống nếu chưa đổi
$dbname = "lms";       // Tên cơ sở dữ liệu đã tạo

// 2. Thực hiện kết nối
$conn = mysqli_connect($host, $user, $pass, $dbname);

// 3. Kiểm tra kết nối
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// 4. Thiết lập bảng mã UTF-8 để hiển thị tiếng Việt
mysqli_set_charset($conn, "utf8");
?>