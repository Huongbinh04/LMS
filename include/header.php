<?php
if (session_status() === PHP_SESSION_NONE) session_start();
// Tính toán đường dẫn gốc cho các link đăng nhập/đăng ký
$basePath = (basename(getcwd()) === 'forum') ? '../' : '';
?>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="<?= $basePath ?>index.php">HB</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link active" href="<?= $basePath ?>index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $basePath ?>courses.php">Courses</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Instructors</a></li>
        <li class="nav-item"><a class="nav-link" href="#">About</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Blog</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $basePath ?>contact.php">Contact</a></li>
      </ul>
      <ul class="navbar-nav mb-2 mb-lg-0">
        <li class="nav-item"></li>
        <li class="nav-item"><a class="nav-link" href="<?= $basePath ?>auth/login.php"><i class="fa fa-sign-in-alt"></i> Login</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $basePath ?>auth/register.php"><i class="fa fa-user-plus"></i> Register</a></li>
      </ul>
    </div>
  </div>
</nav>
